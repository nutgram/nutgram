<?php

use SergiX44\Nutgram\Nutgram;

it('applies insensitive to a handler with group', function (?bool $handler, ?bool $group, bool $isInsensitive) {
    $bot = Nutgram::fake();

    $handlerGroup = $bot->group(function (Nutgram $bot) use ($isInsensitive, $handler) {

        $command = $bot->onCommand('start', function (Nutgram $bot) use ($isInsensitive) {
            expect($bot->currentHandler()->isInsensitive())->toBe($isInsensitive);
        });

        if ($handler !== null) {
            $command->insensitive($handler);
        }

    });

    if ($group !== null) {
        $handlerGroup->insensitive($group);
    }

    $bot->hearText('/start')->reply();

})->with([
//  HANDLER | GROUP | insensitive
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

it('applies insensitive to a handler with nested groups',
    function (?bool $handler, ?bool $inner, ?bool $outer, bool $isInsensitive) {
        $bot = Nutgram::fake();

        $outerGroup = $bot->group(function (Nutgram $bot) use ($isInsensitive, $handler, $inner) {

            $innerGroup = $bot->group(function (Nutgram $bot) use ($isInsensitive, $handler) {

                $command = $bot->onCommand('start', function (Nutgram $bot) use ($isInsensitive) {
                    expect($bot->currentHandler()->isInsensitive())->toBe($isInsensitive);
                });

                if ($handler !== null) {
                    $command->insensitive($handler);
                }

            });

            if ($inner !== null) {
                $innerGroup->insensitive($inner);
            }

        });

        if ($outer !== null) {
            $outerGroup->insensitive($outer);
        }

        $bot->hearText('/start')->reply();

    })->with([
//  HANDLER | INNER | OUTER | insensitive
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
