<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Tests\Fixtures\Commands;

use SergiX44\Nutgram\Handlers\Type\Command\Command;
use SergiX44\Nutgram\Handlers\Type\Command\Ephemeral;
use SergiX44\Nutgram\Nutgram;

class ManageEphemeralCommand implements Command, Ephemeral
{
    public function __invoke(Nutgram $bot): void
    {
        $bot->sendMessage('manage command');
    }

    public function description(): string|array
    {
        return 'manage command';
    }

    public function ephemeral(): bool
    {
        return true;
    }
}
