<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Handlers;

use Illuminate\Support\Traits\Macroable;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use SergiX44\Container\Container;
use SergiX44\Nutgram\Middleware\Link;
use SergiX44\Nutgram\Middleware\MiddlewareChain;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Support\Constraints;
use SergiX44\Nutgram\Support\Disable;
use SergiX44\Nutgram\Support\InteractsWithRateLimit;
use SergiX44\Nutgram\Support\Taggable;
use function Opis\Closure\serialize;

class Handler extends MiddlewareChain
{
    use Taggable;
    use Macroable;
    use Disable;
    use Constraints;
    use InteractsWithRateLimit;

    /**
     * Regex to capture named parameters.
     *
     * Valid:
     * - {name}
     * - {name1}
     * - {firstName}
     * - {first_name}
     * - {n123}
     * - {n}
     *
     * Invalid:
     * - {1} (reserved for quantifiers)
     * - {1,} (reserved for quantifiers)
     * - {1,2} (reserved for quantifiers)
     * - {1name} (must start with a letter)
     * - {_1name} (must start with a letter)
     */
    protected const PARAM_NAME_REGEX = '/{([a-zA-Z][_a-zA-Z\d]*)}/';

    protected ?string $pattern;

    protected array $parameters = [];

    /**
     * @var callable $callable
     */
    protected $callable;

    protected bool $skipGlobalMiddlewares = false;

    /**
     * @var list<callable>
     */
    protected array $skippedGlobalMiddlewares = [];

    protected bool $stopConversation = false;

    /**
     * Handler constructor.
     * @param callable|class-string|array $callable
     */
    public function __construct($callable, ?string $pattern = null)
    {
        $this->pattern = $pattern;
        $this->callable = $callable;
        $this->head = new Link($this);
    }

    public function matching(string $value, Container $container): bool
    {
        if ($this->pattern === null) {
            return false;
        }

        // sanitize pattern
        $pattern = str_replace('/', '\/', $this->pattern);

        // replace named parameters with regex
        $replaceRule = function ($matches): string {
            $parameterName = $matches[1];
            $constraint = $this->constraints[$parameterName] ?? '.*';
            return sprintf("(?<%s>%s?)", $parameterName, $constraint);
        };
        $regex = sprintf(
            '/^%s$/%s',
            preg_replace_callback(self::PARAM_NAME_REGEX, $replaceRule, $pattern) ?? '',
            $this->getPatternFlags(),
        );

        // match + return only named parameters
        $regexMatched = (bool)preg_match($regex, $value, $matches, PREG_UNMATCHED_AS_NULL);
        if ($regexMatched) {
            array_shift($matches);

            // named groups appear twice: first by name, then by index (skip the index duplicate)
            $params = [];
            $skipNext = false;
            foreach ($matches as $k => $v) {
                if (is_int($k) && $skipNext) {
                    $skipNext = false;
                    continue;
                }
                $skipNext = is_string($k);

                $v = $v === '' ? null : $v;

                if (is_string($k) && $container->has("param.$k")) {
                    $v = $container->make("param.$k", [$v]);
                }

                $params[] = $v;
            }

            $this->setParameters(...$params);
        }

        return $regexMatched;
    }

    /**
     * @param array $parameters
     */
    public function setParameters(...$parameters): Handler
    {
        $this->parameters = $parameters;
        return $this;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    /**
     * @param list<mixed> $parameters
     */
    public function addParameters(array $parameters): Handler
    {
        $this->parameters = [...$this->parameters, ...$parameters];
        return $this;
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(Nutgram $bot): mixed
    {
        try {
            return $bot->invoke($this->callable, ['bot' => $bot, ...$this->parameters]);
        } finally {
            $this->parameters = [];
        }
    }

    /**
     * Skip global middlewares.
     * If you want to skip a specific global middleware, use the "$middlewares" parameter.
     */
    public function skipGlobalMiddlewares(array $middlewares = []): Handler
    {
        $this->skipGlobalMiddlewares = true;
        $this->skippedGlobalMiddlewares = $middlewares;
        return $this;
    }

    /**
     * Returns true if the handler is skipping global middlewares.
     */
    public function isSkippingGlobalMiddlewares(): bool
    {
        return $this->skipGlobalMiddlewares;
    }

    /**
     * Returns the skipped global middlewares.
     */
    public function getSkippedGlobalMiddlewares(): array
    {
        return $this->skippedGlobalMiddlewares;
    }

    public function getPattern(): ?string
    {
        return $this->pattern;
    }

    protected function getPatternFlags(): string
    {
        return $this->isInsensitive() ? 'mui' : 'mu';
    }

    public function getHash(): string
    {
        $data = [
            'pattern' => $this->pattern,
            'callable' => serialize($this->callable),
            'disabled' => $this->isDisabled(),
            'constraints' => $this->constraints,
            'tags' => $this->tags,
            'insensitive' => $this->isInsensitive(),
            'parameters' => $this->parameters,
            'skippedGlobalMiddlewares' => $this->skippedGlobalMiddlewares,
        ];

        return (string)crc32(serialize($data));
    }

    public function willStopConversations(bool $stop = true): Handler
    {
        $this->stopConversation = $stop;
        return $this;
    }

    public function shouldStopConversation(): bool
    {
        return $this->stopConversation;
    }
}
