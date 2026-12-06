<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Support;

use SergiX44\Nutgram\Middleware\RateLimit;
use SergiX44\Nutgram\Nutgram;

trait InteractsWithRateLimit
{
    /** @var RateLimit[] */
    protected array $rateLimiters = [];

    protected ?bool $withoutRateLimit = null;

    /**
     * @param null|callable(Nutgram $bot, int $availableIn): void $warningCallback
     */
    public function throttle(
        int $maxAttempts,
        int $decaySeconds = 60,
        ?string $key = null,
        $warningCallback = null
    ): self {
        $this->rateLimiters[] = new RateLimit(
            maxAttempts: $maxAttempts,
            decaySeconds: $decaySeconds,
            key: $key,
            warningCallback: $warningCallback,
        );

        return $this;
    }

    public function getRateLimit(): ?RateLimit
    {
        $firstKey = array_key_first($this->rateLimiters);

        if ($firstKey === null) {
            return null;
        }

        return $this->rateLimiters[$firstKey];
    }

    public function appendRateLimiters(array $rateLimiters): void
    {
        $this->rateLimiters = [...$this->rateLimiters, ...$rateLimiters];
    }

    public function withoutThrottle(?bool $value = true): self
    {
        $this->withoutRateLimit = $value;

        return $this;
    }

    public function isWithoutRateLimit(): bool
    {
        return $this->withoutRateLimit ?? false;
    }

    public function getWithoutRateLimit(): ?bool
    {
        return $this->withoutRateLimit;
    }
}
