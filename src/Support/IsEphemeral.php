<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Support;

trait IsEphemeral
{
    protected ?bool $isEphemeral = null;

    public function ephemeral(?bool $value = true): self
    {
        $this->isEphemeral = $value;
        return $this;
    }

    public function isEphemeral(): bool
    {
        return $this->isEphemeral ?? false;
    }

    public function getEphemeral(): ?bool
    {
        return $this->isEphemeral;
    }
}
