<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\RunningMode;

use SergiX44\Nutgram\Nutgram;

class SingleUpdate extends Polling
{
    public function processUpdates(Nutgram $bot): void
    {
        $this->listenForSignals();

        $updates = $this->waitForUpdates($bot, -1, 1);

        $this->fire($bot, $updates);

        if (empty($updates)) {
            return;
        }

        $this->waitForUpdates($bot, end($updates)?->update_id + 1, 1);
    }
}
