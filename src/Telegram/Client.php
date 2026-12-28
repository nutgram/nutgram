<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Telegram;

use BackedEnum;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ResponseException;
use GuzzleHttp\Exception\TransferException;
use Illuminate\Support\Traits\Macroable;
use JsonException;
use JsonSerializable;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Http\Message\ResponseInterface;
use ReflectionProperty;
use RuntimeException;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Support\Progress\ProgressType;
use SergiX44\Nutgram\Support\Progress\WithProgress;
use SergiX44\Nutgram\Telegram\Endpoints\AvailableMethods;
use SergiX44\Nutgram\Telegram\Endpoints\CustomEndpoints;
use SergiX44\Nutgram\Telegram\Endpoints\Games;
use SergiX44\Nutgram\Telegram\Endpoints\InlineMode;
use SergiX44\Nutgram\Telegram\Endpoints\Passport;
use SergiX44\Nutgram\Telegram\Endpoints\Payments;
use SergiX44\Nutgram\Telegram\Endpoints\Stickers;
use SergiX44\Nutgram\Telegram\Endpoints\UpdateMethods;
use SergiX44\Nutgram\Telegram\Endpoints\UpdatesMessages;
use SergiX44\Nutgram\Telegram\Exceptions\TelegramException;
use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;
use SergiX44\Nutgram\Telegram\Types\Internal\UnknownType;
use SergiX44\Nutgram\Telegram\Types\Internal\Uploadables;
use SergiX44\Nutgram\Telegram\Types\Media\File;
use SergiX44\Nutgram\Telegram\Types\Message\Message;
use Throwable;
use function SergiX44\Nutgram\Support\array_filter_null;
use function SergiX44\Nutgram\Support\word_wrap;

/**
 * Trait Client
 * @package SergiX44\Nutgram\Telegram
 * @mixin Nutgram
 */
trait Client
{
    use AvailableMethods,
        UpdatesMessages,
        Stickers,
        InlineMode,
        Payments,
        Passport,
        Games,
        CustomEndpoints,
        Macroable,
        UpdateMethods,
        ProvidesHttpResponse,
        WithProgress;

    /**
     * @throws GuzzleException
     * @throws JsonException
     * @throws TelegramException
     */
    public function sendRequest(string $endpoint, array $parameters = [], array $options = []): mixed
    {
        if (!empty($parameters)) {
            return $this->requestMultipart($endpoint, $parameters, options: $options);
        }

        return $this->requestJson($endpoint, options: $options);
    }

    protected function sendAttachments(string $endpoint, array $attachments, array $parameters = [], array $clientOpt = []): ?Message
    {
        if (empty(array_intersect_key($parameters, array_flip($attachments)))) {
            return $this->requestJson($endpoint, $parameters, Message::class, $clientOpt);
        }

        foreach ($parameters as $key => $value) {
            if (in_array($key, $attachments, true) && (is_resource($value) || $value instanceof InputFile)) {
                $parameters[$key] = $value instanceof InputFile ? $value : new InputFile($value);
            }
        }

        return $this->requestMultipart($endpoint, $parameters, Message::class, $clientOpt);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws GuzzleException
     * @throws NotFoundExceptionInterface
     * @throws \Throwable
     */
    public function downloadFile(File $file, string $path, array $clientOpt = []): ?bool
    {
        if (!is_dir(dirname($path)) && !mkdir(
            $concurrentDirectory = dirname($path),
            0775,
            true
        ) && !is_dir($concurrentDirectory)) {
            throw new RuntimeException(sprintf('Error creating directory "%s"', $concurrentDirectory));
        }

        if ($this->config->isLocal) {
            return copy($this->downloadUrl($file), $path);
        }

        $this->setGuzzleHandler($clientOpt, ProgressType::Download);

        $request = ['sink' => $path, ...$clientOpt];
        $endpoint = $this->downloadUrl($file);

        $requestPost = $this->fireHandlersBy(self::BEFORE_API_REQUEST, [$request, $endpoint]);

        try {
            $response = $this->http->get($endpoint, $requestPost ?? $request);
        } catch (TransferException $exception) {
            $this->redactTokenFromException($exception);
            throw $exception;
        }

        return $response->getStatusCode() === 200;
    }

    public function downloadUrl(File $file): string|null
    {
        if ($this->config->isLocal) {
            if (isset($this->config->localPathTransformer)) {
                return $this->invoke($this->config->localPathTransformer, [$file->file_path]);
            }

            return $file->file_path;
        }

        return sprintf(
            '%s/file/bot%s/%s',
            rtrim($this->config->apiUrl, '/'),
            $this->token,
            ltrim($file->file_path, '/'),
        );
    }

    /**
     * Nested values contribute file parts. A named field also carries its serialized value.
     * @return iterable<int, array{name: int|string, contents: mixed, filename?: string}>
     */
    private static function multipartParts(mixed $value, int|string|null $fieldName = null): iterable
    {
        if ($value instanceof InputFile) {
            $filename = $value->getFilename();
            yield ['name' => $fieldName ?? $filename, 'contents' => $value->getStream(), 'filename' => $filename];
            return;
        }

        $items = $value instanceof Uploadables ? $value->uploadables() : $value;
        if (is_array($items)) {
            foreach ($items as $item) {
                yield from self::multipartParts($item);
            }
        }

        if ($fieldName !== null) {
            yield [
                'name' => $fieldName,
                'contents' => match (true) {
                    $value instanceof JsonSerializable, is_array($value) => json_encode($value, JSON_THROW_ON_ERROR),
                    $value instanceof BackedEnum => $value->value,
                    default => $value,
                },
            ];
        }
    }

    /**
     * @param list<array{name: int|string, contents: mixed, filename?: string}> $parts
     */
    private static function hasUploads(array $parts): bool
    {
        return array_any($parts, fn (array $part): bool => isset($part['filename']) || !is_scalar($part['contents']));
    }

    /**
     * Requests made by the handlers must not be sent as the webhook response in place of the current one.
     */
    private function fireBeforeApiRequest(array $request, string $endpoint): mixed
    {
        $asResponse = $this->enableAsResponse;
        $this->enableAsResponse = false;

        $requestPost = $this->fireHandlersBy(self::BEFORE_API_REQUEST, [$request, $endpoint]);

        if ($asResponse) {
            $this->enableAsResponse = true;
        }

        return $requestPost ?? $request;
    }

    /**
     * @throws GuzzleException
     * @throws JsonException
     * @throws TelegramException
     */
    protected function requestMultipart(
        string $endpoint,
        array $multipart = [],
        string $mapTo = UnknownType::class,
        array $options = []
    ): mixed {
        $parameters = [];
        foreach (array_filter_null($multipart) as $name => $contents) {
            foreach (self::multipartParts($contents, $name) as $part) {
                $parameters[] = $part;
            }
        }

        $this->setGuzzleHandler($options, ProgressType::Upload);

        $request = ['multipart' => $parameters, ...$options];

        try {
            $requestData = $this->fireBeforeApiRequest($request, $endpoint);

            if ($this->enableAsResponse
                && !self::hasUploads($requestData['multipart'])
                && $this->respondAsWebhook($endpoint, array_column($requestData['multipart'], 'contents', 'name'))) {
                return null;
            }

            // uploads cannot be sent as a webhook response, and asResponse() must not carry over to the next request
            $this->enableAsResponse = false;

            $this->logRequest(
                endpoint: $endpoint,
                content: $requestData['multipart'],
                options: array_filter($requestData, fn ($x): bool => $x !== 'multipart', ARRAY_FILTER_USE_KEY)
            );

            $response = $this->http->post($endpoint, $requestData);
            $content = $this->mapResponse($response, $mapTo, $endpoint);

            $this->logResponse((string)$response->getBody());

            return $content;
        } catch (TransferException $exception) {
            $this->redactTokenFromException($exception);
            $response = $this->getResponseFromException($exception);
            if ($response === null) {
                throw $exception;
            }
            return $this->mapResponse($response, $mapTo, $endpoint, $exception);
        }
    }

    /**
     * @throws GuzzleException
     * @throws JsonException
     * @throws TelegramException
     */
    protected function requestJson(
        string $endpoint,
        array $json = [],
        string $mapTo = UnknownType::class,
        array $options = []
    ): mixed {
        $json = array_map(fn ($item) => match (true) {
            $item instanceof BackedEnum => $item->value,
            default => $item,
        }, array_filter_null($json));

        $this->setGuzzleHandler($options, ProgressType::Upload);

        $request = ['json' => $json, ...$options];

        try {
            $requestData = $this->fireBeforeApiRequest($request, $endpoint);

            if ($this->respondAsWebhook($endpoint, $requestData['json'])) {
                return null;
            }

            $json = $requestData['json'];
            unset($requestData['json']);

            $this->logRequest($endpoint, $json, $requestData);

            $response = $this->http->post($endpoint, [
                'body' => json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'headers' => ['Content-Type' => 'application/json'],
                ...$requestData,
            ]);
            $content = $this->mapResponse($response, $mapTo, $endpoint);

            $this->logResponse((string)$response->getBody());

            return $content;
        } catch (TransferException $exception) {
            $this->redactTokenFromException($exception);
            $response = $this->getResponseFromException($exception);
            if ($response === null) {
                throw $exception;
            }
            return $this->mapResponse($response, $mapTo, $endpoint, $exception);
        }
    }

    protected function getResponseFromException(Throwable $e): ?ResponseInterface
    {
        // Guzzle 8 uses ResponseException
        if ($e instanceof ResponseException) {
            /** @phpstan-ignore method.notFound */
            return $e->getResponse();
        }

        // Guzzle 7 uses RequestException with hasResponse() true
        if ($e instanceof RequestException && is_callable([$e, 'hasResponse']) && $e->hasResponse()) {
            /** @phpstan-ignore method.notFound */
            return $e->getResponse();
        }

        return null;
    }

    /**
     * @throws JsonException
     * @throws TelegramException
     */
    protected function mapResponse(ResponseInterface $response, string $mapTo, string $endpoint, ?Exception $clientException = null): mixed
    {
        $json = json_decode((string)$response->getBody(), flags: JSON_THROW_ON_ERROR);
        $json = $this->fireHandlersBy(self::AFTER_API_REQUEST, [$json, $endpoint]) ?? $json;

        if (!$json?->ok) {
            $e = new TelegramException(
                message: $json?->description ?? 'Client exception',
                code: $json?->error_code ?? 0,
                previous: $clientException,
                parameters: (array)($json?->parameters ?? []),
            );

            return $this->fireExceptionHandlerBy(self::API_ERROR, $e);
        }

        return match (true) {
            is_scalar($json->result) => $json->result,
            is_array($json->result) => array_map(
                callback: fn ($obj): mixed => $this->hydrator->hydrate($mapTo, $obj),
                array: $json->result,
            ),
            default => $this->hydrator->hydrate($mapTo, $json->result)
        };
    }

    /**
     * Sets the chat_id + message_id or inline_message_id combination based on the current update.
     */
    protected function setChatMessageOrInlineMessageId(array &$params = []): void
    {
        $inlineMessageId = $this->inlineMessageId();
        if ($inlineMessageId !== null && empty($params['chat_id']) && empty($params['message_id'])) {
            $params['inline_message_id'] ??= $inlineMessageId;
            return;
        }

        $params['chat_id'] ??= $this->chatId();
        $params['message_id'] ??= $this->messageId();
    }

    /**
     * Chunk a string into an array of strings.
     */
    protected function chunkText(string $text, int $length): array
    {
        return explode('%#TGMSG#%', word_wrap($text, $length, "%#TGMSG#%", true));
    }

    protected function redactTokenFromException(TransferException $exception): void
    {
        for ($cause = $exception; $cause !== null; $cause = $cause->getPrevious()) {
            if (str_contains($cause->getMessage(), $this->token)) {
                new ReflectionProperty($cause, 'message')->setValue($cause, str_replace($this->token, '*****', $cause->getMessage()));
            }
        }
    }
}
