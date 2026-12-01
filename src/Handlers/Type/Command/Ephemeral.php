<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Handlers\Type\Command;

interface Ephemeral
{
    /**
     * Here you can specify if the command is ephemeral or not.
     */
    public function ephemeral(): bool;
}
