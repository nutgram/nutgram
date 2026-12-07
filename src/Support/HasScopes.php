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

        $this->scopes = array_merge($this->scopes, $scope);
        return $this;
    }

    /**
     * @return BotCommandScope[]
     */
    public function getScopes(): array
    {
        return $this->scopes;
    }
}
