<?php

use SergiX44\Nutgram\Handlers\Type\InternalCommand;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScope;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScopeAllChatAdministrators;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScopeAllGroupChats;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScopeAllPrivateChats;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScopeChat;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScopeChatAdministrators;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScopeChatMember;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommandScopeDefault;

/**
 * Build scopes from class names (scopes without parameters) or scope instances.
 * @param array<class-string|BotCommandScope> $scopes
 * @return BotCommandScope[]
 */
function makeScopes(array $scopes): array
{
    return array_map(fn (string|BotCommandScope $scope) => is_string($scope) ? new $scope : $scope, $scopes);
}

/**
 * @param array<class-string|BotCommandScope>|null $scopes
 */
function applyScopes(object $target, ?array $scopes): void
{
    if ($scopes === null) {
        return;
    }

    $target->scope(makeScopes($scopes));
}

/**
 * Scopes are compared by class name and properties (e.g. chat_id), ignoring order.
 * Duplicates are kept, so they can be detected.
 */
function scopeNames(array $scopes): array
{
    $names = array_map(fn (object $scope) => $scope::class.json_encode(get_object_vars($scope)), $scopes);
    sort($names);

    return $names;
}

it('applies scopes to a handler with nested groups',
    function (?array $handler, ?array $inner, ?array $outer, array $expected) {
        $bot = Nutgram::fake();
        $called = false;

        $outerGroup = $bot->group(function (Nutgram $bot) use (&$called, $expected, $handler, $inner) {

            $innerGroup = $bot->group(function (Nutgram $bot) use (&$called, $expected, $handler) {

                $command = $bot->onCommand('start', function (Nutgram $bot) use (&$called, $expected) {
                    $called = true;
                    $actual = scopeNames($bot->currentHandler()->scopes());

                    expect($actual)
                        ->toBe(array_values(array_unique($actual)), 'Duplicated scopes found: '.implode(', ', $actual))
                        ->toBe(scopeNames(makeScopes($expected)));
                });

                applyScopes($command, $handler);

            });

            applyScopes($innerGroup, $inner);

        });

        applyScopes($outerGroup, $outer);

        $bot->hearText('/start')->reply();

        expect($called)->toBeTrue();

    })->with([
//  HANDLER | INNER | OUTER | scopes
    'none: default scope' => [null, null, null, [BotCommandScopeDefault::class]],

    // only one level
    'only handler' => [[BotCommandScopeAllPrivateChats::class], null, null, [BotCommandScopeAllPrivateChats::class]],
    'only inner' => [null, [BotCommandScopeAllGroupChats::class], null, [BotCommandScopeAllGroupChats::class]],
    'only outer' => [
        null,
        null,
        [BotCommandScopeAllChatAdministrators::class],
        [BotCommandScopeAllChatAdministrators::class],
    ],

    // two levels: merged
    'handler + inner' => [
        [BotCommandScopeAllPrivateChats::class],
        [BotCommandScopeAllGroupChats::class],
        null,
        [BotCommandScopeAllPrivateChats::class, BotCommandScopeAllGroupChats::class],
    ],
    'handler + outer' => [
        [BotCommandScopeAllPrivateChats::class],
        null,
        [BotCommandScopeAllChatAdministrators::class],
        [BotCommandScopeAllPrivateChats::class, BotCommandScopeAllChatAdministrators::class],
    ],
    'inner + outer' => [
        null,
        [BotCommandScopeAllGroupChats::class],
        [BotCommandScopeAllChatAdministrators::class],
        [BotCommandScopeAllGroupChats::class, BotCommandScopeAllChatAdministrators::class],
    ],

    // all levels: merged
    'all levels' => [
        [BotCommandScopeAllPrivateChats::class],
        [BotCommandScopeAllGroupChats::class],
        [BotCommandScopeAllChatAdministrators::class],
        [
            BotCommandScopeAllPrivateChats::class,
            BotCommandScopeAllGroupChats::class,
            BotCommandScopeAllChatAdministrators::class,
        ],
    ],
    'multiple scopes per level' => [
        [BotCommandScopeAllPrivateChats::class, BotCommandScopeDefault::class],
        [BotCommandScopeAllGroupChats::class],
        [BotCommandScopeAllChatAdministrators::class],
        [
            BotCommandScopeAllPrivateChats::class,
            BotCommandScopeDefault::class,
            BotCommandScopeAllGroupChats::class,
            BotCommandScopeAllChatAdministrators::class,
        ],
    ],
    'same scope on every level' => [
        [BotCommandScopeAllPrivateChats::class],
        [BotCommandScopeAllPrivateChats::class],
        [BotCommandScopeAllPrivateChats::class],
        [BotCommandScopeAllPrivateChats::class],
    ],

    // scopes with constructor parameters
    'chat: same chat_id on every level' => [
        [new BotCommandScopeChat(1)],
        [new BotCommandScopeChat(1)],
        [new BotCommandScopeChat(1)],
        [new BotCommandScopeChat(1)],
    ],
    'chat: different chat_id on every level' => [
        [new BotCommandScopeChat(1)],
        [new BotCommandScopeChat(2)],
        [new BotCommandScopeChat(3)],
        [new BotCommandScopeChat(1), new BotCommandScopeChat(2), new BotCommandScopeChat(3)],
    ],
    'chat: same and different chat_id' => [
        [new BotCommandScopeChat(1), new BotCommandScopeChat(2)],
        [new BotCommandScopeChat(2)],
        [new BotCommandScopeChat(1), new BotCommandScopeChat(3)],
        [new BotCommandScopeChat(1), new BotCommandScopeChat(2), new BotCommandScopeChat(3)],
    ],
    'chat: duplicates in the same level' => [
        [new BotCommandScopeChat(1), new BotCommandScopeChat(1)],
        null,
        null,
        [new BotCommandScopeChat(1)],
    ],
    'chat: int and string chat_id are different' => [
        [new BotCommandScopeChat(1)],
        [new BotCommandScopeChat('@channel')],
        null,
        [new BotCommandScopeChat(1), new BotCommandScopeChat('@channel')],
    ],
    'chat administrators: same chat_id' => [
        [new BotCommandScopeChatAdministrators(1)],
        null,
        [new BotCommandScopeChatAdministrators(1)],
        [new BotCommandScopeChatAdministrators(1)],
    ],
    'chat vs chat administrators: same chat_id, different scope' => [
        [new BotCommandScopeChat(1)],
        [new BotCommandScopeChatAdministrators(1)],
        null,
        [new BotCommandScopeChat(1), new BotCommandScopeChatAdministrators(1)],
    ],
    'chat member: same chat_id and user_id' => [
        [new BotCommandScopeChatMember(1, 10)],
        [new BotCommandScopeChatMember(1, 10)],
        [new BotCommandScopeChatMember(1, 10)],
        [new BotCommandScopeChatMember(1, 10)],
    ],
    'chat member: same chat_id, different user_id' => [
        [new BotCommandScopeChatMember(1, 10)],
        [new BotCommandScopeChatMember(1, 20)],
        null,
        [new BotCommandScopeChatMember(1, 10), new BotCommandScopeChatMember(1, 20)],
    ],
    'chat member: different chat_id, same user_id' => [
        [new BotCommandScopeChatMember(1, 10)],
        null,
        [new BotCommandScopeChatMember(2, 10)],
        [new BotCommandScopeChatMember(1, 10), new BotCommandScopeChatMember(2, 10)],
    ],
    'mixed: with and without parameters' => [
        [BotCommandScopeAllPrivateChats::class, new BotCommandScopeChat(1)],
        [new BotCommandScopeChat(1), new BotCommandScopeChatMember(1, 10)],
        [BotCommandScopeAllPrivateChats::class, new BotCommandScopeChatMember(1, 10)],
        [BotCommandScopeAllPrivateChats::class, new BotCommandScopeChat(1), new BotCommandScopeChatMember(1, 10)],
    ],
]);

it('applies scopes to a handler with nested groups (simple)', function () {
    $bot = Nutgram::fake();

    $bot->group(function (Nutgram $bot) {

        $bot->group(function (Nutgram $bot) {

            $bot->onCommand('step1', function (Nutgram $bot) {
                /** @var InternalCommand $command */
                $command = $bot->currentHandler();
                $scopes = $command->getScopes();

                expect($scopes)
                    ->toHaveCount(4)
                    ->toContainEqual(new BotCommandScopeDefault())
                    ->toContainEqual(new BotCommandScopeAllChatAdministrators())
                    ->toContainEqual(new BotCommandScopeChat(123))
                    ->toContainEqual(new BotCommandScopeChat(321));

            })->scope([
                new BotCommandScopeDefault(),
                new BotCommandScopeChat(123),
            ]);

            $bot->onCommand('step2', function (Nutgram $bot) {
                /** @var InternalCommand $command */
                $command = $bot->currentHandler();
                $scopes = $command->getScopes();

                expect($scopes)
                    ->toHaveCount(2)
                    ->toContainEqual(new BotCommandScopeAllChatAdministrators())
                    ->toContainEqual(new BotCommandScopeChat(321));
            });

        })->scope(new BotCommandScopeAllChatAdministrators());

        $bot->onCommand('step3', function (Nutgram $bot) {
            /** @var InternalCommand $command */
            $command = $bot->currentHandler();
            $scopes = $command->getScopes();

            expect($scopes)
                ->toHaveCount(3)
                ->toContainEqual(new BotCommandScopeDefault())
                ->toContainEqual(new BotCommandScopeChat(123))
                ->toContainEqual(new BotCommandScopeChat(321));

        })->scope([
            new BotCommandScopeDefault(),
            new BotCommandScopeChat(123),
        ]);

        $bot->onCommand('step4', function (Nutgram $bot) {
            /** @var InternalCommand $command */
            $command = $bot->currentHandler();
            $scopes = $command->getScopes();

            expect($scopes)
                ->toHaveCount(1)
                ->toContainEqual(new BotCommandScopeChat(321));

        });

    })->scope(new BotCommandScopeChat(321));

    $bot->hearText('/step1')->reply();
    $bot->hearText('/step2')->reply();
    $bot->hearText('/step3')->reply();
    $bot->hearText('/step4')->reply();
});
