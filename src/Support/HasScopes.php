<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Support;

use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScope;

trait HasScopes
{
    /** @var BotCommandScope[] */
    protected array $scopes = [];

    /**
     * @param BotCommandScope|BotCommandScope[] $scope
     */
    public function scope(BotCommandScope|array $scope): self
    {
        if (!is_array($scope)) {
            $scope = [$scope];
        }

        foreach ($scope as $item) {
            if (!$this->hasScope($item)) {
                $this->scopes[] = $item;
            }
        }

        return $this;
    }

    /**
     * Two scopes are the same if they have the same class and properties (e.g. chat_id).
     */
    protected function hasScope(BotCommandScope $scope): bool
    {
        $hash = self::scopeHash($scope);

        foreach ($this->scopes as $existing) {
            if (self::scopeHash($existing) === $hash) {
                return true;
            }
        }

        return false;
    }

    protected static function scopeHash(BotCommandScope $scope): string
    {
        return $scope::class.serialize(get_object_vars($scope));
    }

    /**
     * @return BotCommandScope[]
     */
    public function getScopes(): array
    {
        return $this->scopes;
    }
}
