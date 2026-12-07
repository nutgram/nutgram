<?php

use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ChatType;
use SergiX44\Nutgram\Telegram\Types\Chat\Chat;
use SergiX44\Nutgram\Telegram\Types\User\User;
use SergiX44\Nutgram\Testing\TestClock;

it('applies throttle to a handler with nested groups',
    function (?int $handler, ?int $inner, ?int $outer, int $expectedCalls) {
        $bot = Nutgram::fake();
        $bot->setCommonUser(User::make(id: 123456789, is_bot: false, first_name: 'Tony'));
        $bot->setCommonChat(Chat::make(id: 123456789, type: ChatType::PRIVATE));

        // NOTE: the handler closure must not capture mutable state (e.g. a counter by reference):
        // the handler hash (used as default rate limit key) includes the serialized closure.
        $outerGroup = $bot->group(function (Nutgram $bot) use ($handler, $inner) {

            $innerGroup = $bot->group(function (Nutgram $bot) use ($handler) {

                $command = $bot->onCommand('start', function (Nutgram $bot) {
                    $bot->sendMessage('handler called');
                });

                if ($handler !== null) {
                    $command->throttle($handler);
                }

            });

            if ($inner !== null) {
                $innerGroup->throttle($inner);
            }

        });

        if ($outer !== null) {
            $outerGroup->throttle($outer);
        }

        TestClock::freeze();

        $calls = 0;
        for ($i = 0; $i < 5; $i++) {
            $bot->hearText('/start')->reply();

            foreach ($bot->getRequestHistory() as $reqRes) {
                [$request] = array_values($reqRes);
                if (str_contains((string)$request->getBody(), 'handler called')) {
                    $calls++;
                }
            }
        }

        expect($calls)->toBe($expectedCalls);

    })->with([
//  HANDLER | INNER | OUTER | calls (out of 5)
    [1, 2, 3, 1],
    [1, 2, null, 1],
    [1, null, 3, 1],
    [1, null, null, 1],
    [null, 2, 3, 2],
    [null, 2, null, 2],
    [null, null, 3, 3],
    [null, null, null, 5],
]);

it('applies throttle to a handler with nested groups (test value)', function () {
    $bot = Nutgram::fake();

    $bot->onText('root', function (Nutgram $bot) {
        expect($bot->currentHandler()?->getRateLimit()?->getMaxAttempts())->toBe(10);
    })->throttle(10);

    $bot->group(function (Nutgram $bot) {

        $bot->onText('level10', function (Nutgram $bot) {
            expect($bot->currentHandler()?->getRateLimit()?->getMaxAttempts())->toBe(9);
        });

        $bot->onText('level11', function (Nutgram $bot) {
            expect($bot->currentHandler()?->getRateLimit()?->getMaxAttempts())->toBe(1);
        })->throttle(1);

        $bot->group(function (Nutgram $bot) {

            $bot->onText('level20', function (Nutgram $bot) {
                expect($bot->currentHandler()?->getRateLimit()?->getMaxAttempts())->toBe(8);
            });

            $bot->onText('level21', function (Nutgram $bot) {
                expect($bot->currentHandler()?->getRateLimit()?->getMaxAttempts())->toBe(2);
            })->throttle(2);

        })->throttle(8);

        $bot->group(function (Nutgram $bot) {

            $bot->onText('level30', function (Nutgram $bot) {
                expect($bot->currentHandler()?->getRateLimit()?->getMaxAttempts())->toBe(9);
            });

        });

    })->throttle(9);

    $bot->hearText('root')->reply();
    $bot->hearText('level10')->reply();
    $bot->hearText('level11')->reply();
    $bot->hearText('level20')->reply();
    $bot->hearText('level21')->reply();
    $bot->hearText('level30')->reply();
});
