<?php

use SergiX44\Nutgram\Nutgram;

it('applies unless to a handler with group', function (?bool $handler, ?bool $group, bool $isDisabled) {
    $bot = Nutgram::fake();

    $handlerGroup = $bot->group(function (Nutgram $bot) use ($handler) {
        $command = $bot->onCommand('start', function (Nutgram $bot) {
            $bot->sendMessage('called');
        });

        if ($handler !== null) {
            $command->unless($handler);
        }
    });

    if ($group !== null) {
        $handlerGroup->unless($group);
    }

    $bot->hearText('/start')->reply();

    if ($isDisabled) {
        $bot->assertNoReply();
    } else {
        $bot->assertReplyText('called');
    }
})->with([
//  HANDLER | GROUP | disabled
    [false, false, true],    // ✅
    [false, true, false],
    [false, null, true],    // ✅
    [true, false, true],    // ✅
    [true, true, false],
    [true, null, false],
    [null, false, true],    // ✅
    [null, true, false],
    [null, null, false],
]);

it(
    'applies unless to a handler with nested groups',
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
    }
)->with([
//  HANDLER | INNER | OUTER | disabled
    [false, false, false, true],   // ✅
    [false, false, true, false],
    [false, false, null, true],   // ✅
    [false, true, false, true],   // ✅
    [false, true, true, false],
    [false, true, null, false],
    [false, null, false, true],   // ✅
    [false, null, true, false],
    [false, null, null, true],   // ✅
    [true, false, false, true],   // ✅
    [true, false, true, false],
    [true, false, null, true],   // ✅
    [true, true, false, true],   // ✅
    [true, true, true, false],
    [true, true, null, false],
    [true, null, false, true],   // ✅
    [true, null, true, false],
    [true, null, null, false],
    [null, false, false, true],   // ✅
    [null, false, true, false],
    [null, false, null, true],   // ✅
    [null, true, false, true],   // ✅
    [null, true, true, false],
    [null, true, null, false],
    [null, null, false, true],   // ✅
    [null, null, true, false],
    [null, null, null, false],
]);
