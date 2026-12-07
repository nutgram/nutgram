<?php

use SergiX44\Nutgram\Nutgram;

/**
 * Apply a where* constraint to a handler or a group.
 * $spec is null (no constraint) or [method, ...args].
 */
function applyConstraint(object $target, ?array $spec): void
{
    if ($spec === null) {
        return;
    }

    [$method, $args] = [$spec[0], array_slice($spec, 1)];
    $target->{$method}(...$args);
}

it('applies where* constraints to a handler with group', function (?array $handler, ?array $group, array $expected) {
    $bot = Nutgram::fake();
    $called = false;

    $groupObj = $bot->group(function (Nutgram $bot) use (&$called, $expected, $handler) {

        $handlerObj = $bot->onCommand('start', function (Nutgram $bot) use (&$called, $expected) {
            $called = true;
            expect($bot->currentHandler()->getConstraints())->toEqual($expected);
        });

        applyConstraint($handlerObj, $handler);

    });

    applyConstraint($groupObj, $group);

    $bot->hearText('/start')->reply();

    expect($called)->toBeTrue();

})->with([
//  HANDLER | GROUP | constraints
    'none' => [null, null, []],

    // only one level
    'handler where' => [['where', 'id', '[0-9]+'], null, ['id' => '[0-9]+']],
    'handler where array' => [
        ['where', ['id' => '[0-9]+', 'name' => '[a-z]+']],
        null,
        ['id' => '[0-9]+', 'name' => '[a-z]+'],
    ],
    'handler whereIn' => [['whereIn', 'id', ['a', 'b']], null, ['id' => 'a|b']],
    'handler whereAlpha' => [['whereAlpha', 'id'], null, ['id' => '[a-zA-Z]+']],
    'handler whereNumber' => [['whereNumber', 'id'], null, ['id' => '[0-9]+']],
    'handler whereAlphaNumeric' => [['whereAlphaNumeric', 'id'], null, ['id' => '[a-zA-Z0-9]+']],
    'group where' => [null, ['where', 'id', '[0-9]+'], ['id' => '[0-9]+']],
    'group where array' => [
        null,
        ['where', ['id' => '[0-9]+', 'name' => '[a-z]+']],
        ['id' => '[0-9]+', 'name' => '[a-z]+'],
    ],
    'group whereIn' => [null, ['whereIn', 'id', ['a', 'b']], ['id' => 'a|b']],
    'group whereAlpha' => [null, ['whereAlpha', 'id'], ['id' => '[a-zA-Z]+']],
    'group whereNumber' => [null, ['whereNumber', 'id'], ['id' => '[0-9]+']],
    'group whereAlphaNumeric' => [null, ['whereAlphaNumeric', 'id'], ['id' => '[a-zA-Z0-9]+']],

    // same parameter: handler wins
    'same key: handler wins' => [['whereAlpha', 'id'], ['whereNumber', 'id'], ['id' => '[a-zA-Z]+']],
    'same key: handler wins over group whereIn' => [
        ['whereNumber', 'id'],
        ['whereIn', 'id', ['a', 'b']],
        ['id' => '[0-9]+'],
    ],

    // different parameters: merged
    'different keys: merged' => [
        ['whereAlpha', 'name'],
        ['whereNumber', 'id'],
        ['name' => '[a-zA-Z]+', 'id' => '[0-9]+'],
    ],
    'partial overlap: merged, handler wins' => [
        ['where', 'id', '[a-z]+'],
        ['where', ['id' => '[0-9]+', 'name' => '[0-9]+']],
        ['id' => '[a-z]+', 'name' => '[0-9]+'],
    ],
]);

it('applies where* constraints to a handler with nested groups',
    function (?array $handler, ?array $inner, ?array $outer, array $expected) {
        $bot = Nutgram::fake();
        $called = false;

        $outerObj = $bot->group(function (Nutgram $bot) use (&$called, $expected, $handler, $inner) {

            $innerObj = $bot->group(function (Nutgram $bot) use (&$called, $expected, $handler) {

                $handlerObj = $bot->onCommand('start', function (Nutgram $bot) use (&$called, $expected) {
                    $called = true;
                    expect($bot->currentHandler()->getConstraints())->toEqual($expected);
                });

                applyConstraint($handlerObj, $handler);

            });

            applyConstraint($innerObj, $inner);

        });

        applyConstraint($outerObj, $outer);

        $bot->hearText('/start')->reply();

        expect($called)->toBeTrue();

    })->with([
//  HANDLER | INNER | OUTER | constraints
    'none' => [null, null, null, []],

    // only one level
    'only handler' => [['whereAlpha', 'id'], null, null, ['id' => '[a-zA-Z]+']],
    'only inner' => [null, ['whereNumber', 'id'], null, ['id' => '[0-9]+']],
    'only outer' => [null, null, ['whereAlphaNumeric', 'id'], ['id' => '[a-zA-Z0-9]+']],

    // same parameter: handler > inner > outer
    'same key: handler wins over inner' => [['whereAlpha', 'id'], ['whereNumber', 'id'], null, ['id' => '[a-zA-Z]+']],
    'same key: handler wins over outer' => [['whereAlpha', 'id'], null, ['whereNumber', 'id'], ['id' => '[a-zA-Z]+']],
    'same key: inner wins over outer' => [null, ['whereAlpha', 'id'], ['whereNumber', 'id'], ['id' => '[a-zA-Z]+']],
    'same key: handler wins over all' => [
        ['whereAlpha', 'id'],
        ['whereIn', 'id', ['a', 'b']],
        ['whereNumber', 'id'],
        ['id' => '[a-zA-Z]+'],
    ],

    // different parameters: merged
    'different keys: merged' => [
        ['whereAlpha', 'name'],
        ['whereNumber', 'id'],
        ['whereIn', 'type', ['a', 'b']],
        ['name' => '[a-zA-Z]+', 'id' => '[0-9]+', 'type' => 'a|b'],
    ],
    'partial overlap: merged, innermost wins' => [
        ['where', 'id', '[a-z]+'],
        ['where', ['id' => '[A-Z]+', 'name' => '[A-Z]+']],
        ['where', ['id' => '[0-9]+', 'name' => '[0-9]+', 'type' => '[0-9]+']],
        ['id' => '[a-z]+', 'name' => '[A-Z]+', 'type' => '[0-9]+'],
    ],
]);

it('applies where* constraints to a handler with nested groups (EASY)', function () {
    $bot = Nutgram::fake();

    $result = [];

    $bot->group(function (Nutgram $bot) use (&$result) {

        $bot->group(function (Nutgram $bot) use (&$result) {

            $bot->onCommand('test1 {foo}', function (Nutgram $bot) use (&$result) {
                $result['test1'] = $bot->currentHandler()->getConstraints();
            })->where('foo', 'c');

            $bot->onCommand('test2 {foo}', function (Nutgram $bot) use (&$result) {
                $result['test2'] = $bot->currentHandler()->getConstraints();
            });

        })->where('foo', 'b');

        $bot->onCommand('test3 {foo}', function (Nutgram $bot) use (&$result) {
            $result['test3'] = $bot->currentHandler()->getConstraints();
        })->where('foo', 'c');

        $bot->onCommand('test4 {foo}', function (Nutgram $bot) use (&$result) {
            $result['test4'] = $bot->currentHandler()->getConstraints();
        });

    })->where('foo', 'a');

    $bot->hearText('/test1 c')->reply();
    $bot->hearText('/test2 b')->reply();
    $bot->hearText('/test3 c')->reply();
    $bot->hearText('/test4 a')->reply();

    expect($result['test1'] ?? [])->toBe(['foo' => 'c']);
    expect($result['test2'] ?? [])->toBe(['foo' => 'b']);
    expect($result['test3'] ?? [])->toBe(['foo' => 'c']);
    expect($result['test4'] ?? [])->toBe(['foo' => 'a']);
});
