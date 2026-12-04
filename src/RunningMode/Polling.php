<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\RunningMode;

use RuntimeException;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Common\Update;
use Throwable;

class Polling implements RunningMode
{
    public static bool $FOREVER = true;
    public static mixed $STDERR = null;

    public function __construct()
    {
        if (\PHP_SAPI !== 'cli' && \PHP_SAPI !== 'phpdbg') {
            throw new RuntimeException('This mode can be only invoked via cli.');
        }
    }

    public function processUpdates(Nutgram $bot): void
    {
        $this->listenForSignals();

        $offset = 1;

        print("Listening...\n");
        while (self::$FOREVER) {
            $updates = $this->waitForUpdates($bot, $offset, $bot->getConfig()->pollingLimit);

            if ($offset === 1) {
                /** @var Update|false $last */
                $last = end($updates);
                if ($last) {
                    $offset = $last->update_id;
                }

                continue;
            }

            $offset += count($updates);

            $this->fire($bot, $updates);
        }
    }

    protected function listenForSignals(): void
    {
        if (extension_loaded('pcntl')) {
            pcntl_async_signals(true);

            $killMe = static function (): void {
                exit("\nGoodbye!\n");
            };

            $exitGracefully = static function (): void {
                self::$FOREVER = false;
            };

            pcntl_signal(SIGINT, $killMe);
            pcntl_signal(SIGQUIT, $killMe);
            pcntl_signal(SIGTERM, $exitGracefully);
        }
    }

    /**
     * Telegram holds the request open for up to pollingTimeout seconds, and PHP runs
     * signal handlers only once it returns: while waiting, SIGINT terminates right away.
     *
     * @return Update[]|null
     */
    protected function waitForUpdates(Nutgram $bot, int $offset, int $limit): ?array
    {
        $config = $bot->getConfig();
        $pcntl = extension_loaded('pcntl');

        if ($pcntl) {
            $interruptHandler = pcntl_signal_get_handler(SIGINT);
            pcntl_signal(SIGINT, SIG_DFL);
        }

        try {
            return $bot->getUpdates(
                offset: $offset,
                limit: $limit,
                timeout: $config->pollingTimeout,
                allowed_updates: $config->pollingAllowedUpdates
            );
        } finally {
            if ($pcntl) {
                pcntl_signal(SIGINT, $interruptHandler);
            }
        }
    }

    /**
     * @param Update[] $updates
     */
    protected function fire(Nutgram $bot, array $updates = []): void
    {
        foreach ($updates as $update) {
            try {
                $bot->processUpdate($update);
            } catch (Throwable $e) {
                fwrite(self::$STDERR ?? STDERR, "$e\n");
            } finally {
                $bot->clear();
            }
        }
    }
}
