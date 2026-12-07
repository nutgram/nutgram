<?php

use SergiX44\Nutgram\Nutgram;

it('applies unless to a handler with group', function (?bool $handler, ?bool $group, bool $isDisabled) {
    $bot = Nutgram::fake();
    $called = false;

    $handlerGroup = $bot->group(function (Nutgram $bot) use (&$called, $handler) {

        $command = $bot->onCommand('start', function (Nutgram $bot) use (&$called) {
            $called = true;
        });

        if ($handler !== null) {
            $command->unless($handler);
        }

    });

    if ($group !== null) {
        $handlerGroup->unless($group);
    }

    $bot->hearText('/start')->reply();

    expect($called)->toBe(!$isDisabled);

})->with([
//  HANDLER | GROUP | disabled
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

it('applies unless to a handler with nested groups',
    function (?bool $handler, ?bool $inner, ?bool $outer, bool $isDisabled) {
        $bot = Nutgram::fake();
        $called = false;

        $outerGroup = $bot->group(function (Nutgram $bot) use (&$called, $handler, $inner) {

            $innerGroup = $bot->group(function (Nutgram $bot) use (&$called, $handler) {

                $command = $bot->onCommand('start', function (Nutgram $bot) use (&$called) {
                    $called = true;
                });

                if ($handler !== null) {
                    $command->unless($handler);
                }

            });

            if ($inner !== null) {
                $innerGroup->unless($inner);
            }

        });

        if ($outer !== null) {
            $outerGroup->unless($outer);
        }

        $bot->hearText('/start')->reply();

        expect($called)->toBe(!$isDisabled);

    })->with([
//  HANDLER | INNER | OUTER | disabled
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
