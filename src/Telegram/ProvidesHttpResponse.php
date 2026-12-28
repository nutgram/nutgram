<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Telegram;

use SergiX44\Nutgram\RunningMode\RespondsToWebhook;
use SergiX44\Nutgram\RunningMode\RunningMode;

trait ProvidesHttpResponse
{
    protected bool $enableAsResponse = false;

    /**
     * Sends the next request as the response to the current webhook update, instead of calling the Bot API:
     * `$bot->asResponse()->sendMessage('Hello')`.
     *
     * Telegram gives no result back for it, so the request returns null and its errors are not reported.
     * It is sent as a normal request when it has a file to upload, when Telegram does not accept the method there
     * (`get*`, `setWebhook`, `deleteWebhook`, `close` and `logOut`), or when the running mode cannot respond.
     *
     * The next request can also be one made while building the arguments: make those requests first.
     */
    public function asResponse(): self
    {
        $this->enableAsResponse = true;
        return $this;
    }

    /**
     * Hands the request to the running mode as the response to the current update,
     * when asResponse() was called before it and the running mode can still respond.
     * @param array<array-key, mixed> $parameters
     */
    protected function respondAsWebhook(string $method, array $parameters): bool
    {
        if (!$this->enableAsResponse) {
            return false;
        }

        $this->enableAsResponse = false;

        // Telegram ignores these methods in a webhook response
        if (str_starts_with($method, 'get') || in_array($method, ['setWebhook', 'deleteWebhook', 'close', 'logOut'], true)) {
            return false;
        }

        $runningMode = $this->container->get(RunningMode::class);
        if (!$runningMode instanceof RespondsToWebhook || !$runningMode->canRespond()) {
            return false;
        }

        $this->logRequest($method, $parameters, ['as_response' => true]);

        $runningMode->respond($method, $parameters);

        return true;
    }
}
