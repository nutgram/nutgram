<?php

use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Testing\TestClock;

it('applies withoutThrottle to a handler with group', function (?bool $handler, ?bool $group, bool $isWithoutThrottle) {
    $bot = Nutgram::fake();
    $bot->throttle(1);

    $handlerGroup = $bot->group(function (Nutgram $bot) use ($isWithoutThrottle, $handler) {

        $command = $bot->onCommand('start', function (Nutgram $bot) use ($isWithoutThrottle) {
            expect($bot->currentHandler()->isWithoutRateLimit())->toBe($isWithoutThrottle);
        });

        if ($handler !== null) {
            $command->withoutThrottle($handler);
        }

    });

    if ($group !== null) {
        $handlerGroup->withoutThrottle($group);
    }

    TestClock::freeze();

    $bot->hearText('/start')->reply();

})->with([
//  HANDLER | GROUP | withoutThrottle
    [true, true, true],    // ✅
    [true, false, false],
    [true, null, true],    // ✅
    [false, true, true],    // ✅
    [false, false, false],
    [false, null, false],
    [null, true, true],    // ✅
    [null, false, false],
    [null, null, false],
]);

it('applies withoutThrottle to a handler with nested groups',
    function (?bool $handler, ?bool $inner, ?bool $outer, bool $isWithoutThrottle) {
        $bot = Nutgram::fake();
        $bot->throttle(1);

        $outerGroup = $bot->group(function (Nutgram $bot) use ($isWithoutThrottle, $handler, $inner) {

            $innerGroup = $bot->group(function (Nutgram $bot) use ($isWithoutThrottle, $handler) {

                $command = $bot->onCommand('start', function (Nutgram $bot) use ($isWithoutThrottle) {
                    expect($bot->currentHandler()->isWithoutRateLimit())->toBe($isWithoutThrottle);
                });

                if ($handler !== null) {
                    $command->withoutThrottle($handler);
                }

            });

            if ($inner !== null) {
                $innerGroup->withoutThrottle($inner);
            }

        });

        if ($outer !== null) {
            $outerGroup->withoutThrottle($outer);
        }

        TestClock::freeze();

        $bot->hearText('/start')->reply();

    })->with([
//  HANDLER | INNER | OUTER | withoutThrottle
    [true, true, true, true],   // ✅
    [true, true, false, false],
    [true, true, null, true],   // ✅
    [true, false, true, true],   // ✅
    [true, false, false, false],
    [true, false, null, false],
    [true, null, true, true],   // ✅
    [true, null, false, false],
    [true, null, null, true],   // ✅
    [false, true, true, true],   // ✅
    [false, true, false, false],
    [false, true, null, true],   // ✅
    [false, false, true, true],   // ✅
    [false, false, false, false],
    [false, false, null, false],
    [false, null, true, true],   // ✅
    [false, null, false, false],
    [false, null, null, false],
    [null, true, true, true],   // ✅
    [null, true, false, false],
    [null, true, null, true],   // ✅
    [null, false, true, true],   // ✅
    [null, false, false, false],
    [null, false, null, false],
    [null, null, true, true],   // ✅
    [null, null, false, false],
    [null, null, null, false],
]);
