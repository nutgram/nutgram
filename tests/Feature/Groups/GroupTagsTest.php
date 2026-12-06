<?php

use SergiX44\Nutgram\Nutgram;

it('applies tags to a handler without groups', function () {
    $bot = Nutgram::fake();

    $bot->onText('level1', function (Nutgram $bot) {
        $tags = $bot->currentHandler()->getTags();
        expect($tags)->toEqual(['tag1.0' => 'level1.0']);
    })->tag('tag1.0', 'level1.0');

    $bot->hearText('level1')->reply();
});

it('merges group tags with handler tags', function () {
    $bot = Nutgram::fake();

    $bot->group(function (Nutgram $bot) {
        $bot->onText('level2', function (Nutgram $bot) {
            $tags = $bot->currentHandler()->getTags();
            expect($tags)->toEqual([
                'tag2.0' => 'level2.0',
                'tag2.1' => 'level2.1',
            ]);
        })->tag('tag2.0', 'level2.0');
    })->tag('tag2.1', 'level2.1');

    $bot->hearText('level2')->reply();
});

it('merges tags from nested groups', function () {
    $bot = Nutgram::fake();

    $bot->group(function (Nutgram $bot) {
        $bot->group(function (Nutgram $bot) {
            $bot->onText('level3', function (Nutgram $bot) {
                $tags = $bot->currentHandler()->getTags();
                expect($tags)->toEqual([
                    'tag3.0' => 'level3.0',
                    'tag3.1' => 'level3.1',
                    'tag3.2' => 'level3.2',
                ]);
            })->tag('tag3.0', 'level3.0');
        })->tag('tag3.2', 'level3.2');
    })->tag('tag3.1', 'level3.1');

    $bot->hearText('level3')->reply();
});

it('overrides same tag with nested groups', function () {
    $bot = Nutgram::fake();

    $bot->group(function (Nutgram $bot) {
        $bot->group(function (Nutgram $bot) {
            $bot->onText('override', function (Nutgram $bot) {
                expect($bot->currentHandler()->getTags())->toEqual(['foo' => 'foo1']);
            })->tag('foo', 'foo1');
        })->tag('foo', 'foo2');
    })->tag('foo', 'foo3');

    $bot->hearText('override')->reply();
});
