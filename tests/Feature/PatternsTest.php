<?php

declare(strict_types=1);

use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Tests\Fixtures\DummyEnum;
use SergiX44\Nutgram\Tests\Fixtures\TestEnum;

it('calls the command handler with valid regex', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onCommand('register (\w+) (.*)', function (Nutgram $bot, $role, $name) {
        $bot->setGlobalData('passed', true);
        expect($role)->toBe('HR');
        expect($name)->toBe('John Doe');
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('command_with_parameters');

it('calls the command handler with adjacent parameters', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onCommand('register {role} {name}', function (Nutgram $bot, $role, $name) {
        $bot->setGlobalData('passed', true);
        expect($role)->toBe('HR');
        expect($name)->toBe('John Doe');
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('command_with_parameters');

it('calls the message handler with full text', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want 12 portions of pizza', function (Nutgram $bot) {
        $bot->setGlobalData('passed', true);
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('food');

it('calls the message handler with partial - first', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I {verb} {what}', function (Nutgram $bot, $verb, $what) {
        $bot->setGlobalData('passed', true);
        expect($verb)->toBe('want');
        expect($what)->toBe('12 portions of pizza');
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('food');

it('calls the message handler with partial - middle', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want {n} portions of pizza', function (Nutgram $bot, $n) {
        $bot->setGlobalData('passed', true);
        expect($n)->toBe('12');
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('food');

it('calls the message handler with partial - middle together', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want {n} {what} of pizza', function (Nutgram $bot, $n, $what) {
        $bot->setGlobalData('passed', true);
        expect($n)->toBe('12');
        expect($what)->toBe('portions');
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('food');

it('calls the message handler with partial - last', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want 12 portions {prep} {dish}', function (Nutgram $bot, $prep, $dish) {
        $bot->setGlobalData('passed', true);
        expect($prep)->toBe('of');
        expect($dish)->toBe('pizza');
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('food');

it('calls the message handler with regex groups', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want ([0-9]+) portions of (pizza|cake)', function (Nutgram $bot, $amount, $dish) {
        $bot->sendMessage("You will get {$amount} portions of {$dish}!");

        expect($amount)->toBe('12');
        expect($dish)->toBe('pizza');
    });

    $bot->run();
})->with('food');

it('calls the message handler with parameters', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want {amount} portions of {dish}', function (Nutgram $bot, $amount, $dish) {
        $bot->sendMessage("You will get {$amount} portions of {$dish}!");

        expect($amount)->toBe('12');
        expect($dish)->toBe('pizza');
    });

    $bot->run();
})->with('food');

it('calls the message handler with regex quantifiers #1', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want ([0-9]{2}) portions of ([a-z]{5})', function (Nutgram $bot, $amount, $dish) {
        $bot->sendMessage("You will get {$amount} portions of {$dish}!");

        expect($amount)->toBe('12');
        expect($dish)->toBe('pizza');
    });

    $bot->run();
})->with('food');

it('calls the message handler with regex quantifiers #2', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want ([0-9]{1,}) portions of ([a-z]{1,})', function (Nutgram $bot, $amount, $dish) {
        $bot->sendMessage("You will get {$amount} portions of {$dish}!");

        expect($amount)->toBe('12');
        expect($dish)->toBe('pizza');
    });

    $bot->run();
})->with('food');

it('calls the message handler with regex quantifiers #3', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want ([0-9]{1,2}) portions of ([a-z]{1,5})', function (Nutgram $bot, $amount, $dish) {
        $bot->sendMessage("You will get {$amount} portions of {$dish}!");

        expect($amount)->toBe('12');
        expect($dish)->toBe('pizza');
    });

    $bot->run();
})->with('food');

it('calls the message handler with regex groups + number', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('I want {number} portions of (pizza|cake)', function (Nutgram $bot, $amount, $dish) {
        $bot->sendMessage("You will get {$amount} portions of {$dish}!");

        expect($amount)->toBe('12');
        expect($dish)->toBe('pizza');
    });

    $bot->run();
})->with('food');

it('calls the message handler with regex all characters', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('.*', function ($bot) {
        $bot->setGlobalData('passed', true);
    });

    $bot->run();

    expect($bot->getGlobalData('passed', false))->toBeTrue();
})->with('food');

it('calls handler with different pattern cases', function ($pattern, $input, $pass) {
    $bot = Nutgram::fake();

    $bot->onText($pattern, function (Nutgram $bot) {
        $bot->sendMessage('called');
    });

    $bot->hearText($input)->reply();

    expect($bot)
        ->when($pass, fn ($bot) => $bot->assertCalled('sendMessage'))
        ->unless($pass, fn ($bot) => $bot->assertNoReply());
})->with('patterns_sensitive');

it('calls handler with insensitive patterns', function ($pattern, $input, $pass) {
    $bot = Nutgram::fake();

    $bot->onText($pattern, function (Nutgram $bot) {
        $bot->sendMessage('called');
    })->insensitive();

    $bot->hearText($input)->reply();

    expect($bot)
        ->when($pass, fn ($bot) => $bot->assertCalled('sendMessage'))
        ->unless($pass, fn ($bot) => $bot->assertNoReply());
})->with('patterns_insensitive');

it('calls handler with insensitive patterns via group', function ($pattern, $input, $pass) {
    $bot = Nutgram::fake();

    $bot->group(function (Nutgram $bot) use ($pattern) {
        $bot->onText($pattern, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
    })->insensitive();

    $bot->hearText($input)->reply();

    expect($bot)
        ->when($pass, fn ($bot) => $bot->assertCalled('sendMessage'))
        ->unless($pass, fn ($bot) => $bot->assertNoReply());
})->with('patterns_insensitive');


it('calls handler with optional regex group', function (string $hear, ?string $expected) {
    $bot = Nutgram::fake();

    $bot->onCommand('start ?(.*)?', function (Nutgram $bot, ?string $param) use ($expected) {
        expect($param)->toBe($expected);
    });

    $bot->hearText($hear)->reply();
})->with([
    'without-param' => ['/start', null],
    'with-param' => ['/start foo', 'foo'],
]);

it('does not call similar pattern', function (string $hear) {
    $bot = Nutgram::fake();

    $bot->onText('ping', fn (Nutgram $bot) => $bot->sendMessage('ping'));
    $bot->onText('pin', fn (Nutgram $bot) => $bot->sendMessage('pin'));

    $bot->hearText($hear)
        ->reply()
        ->assertReplyText($hear)
        ->assertCalled('sendMessage');
})->with(['ping', 'pin']);

it('calls handler with optional named parameter', function (string $hear, string $constraint, bool $expected) {
    $bot = Nutgram::fake();

    $called = false;
    $bot->onCommand('start {value}', function (Nutgram $bot, string $param) use (&$called) {
        $called = true;
    })->where('value', $constraint);

    $bot->hearText($hear)->reply();
    expect($called)->toBe($expected);
})->with([
    'word-ok' => ['/start hello', '[a-z]+', true],
    'word-ko' => ['/start 123', '[a-z]+', false],
    'numeric-ok' => ['/start 123', '\d+', true],
    'numeric-ko' => ['/start hello', '\d+', false],
    'letter-number-ok' => ['/start a1', '[a-z]\d', true],
    'letter-number-ko' => ['/start hello', '[a-z]\d', false],
]);

it('calls handler with optional named parameters', function (string $hear, bool $expected) {
    $bot = Nutgram::fake();

    $called = false;
    $bot->onCommand('start {name} {age}', function (Nutgram $bot) use (&$called) {
        $called = true;
    })->where(['name' => '[a-z]+', 'age' => '\d+']);

    $bot->hearText($hear)->reply();
    expect($called)->toBe($expected);
})->with([
    'valid' => ['/start luke 4316', true],
    'invalid' => ['/start 4316 luke', false],
]);

it('calls handler on callback query data', function () {
    $bot = Nutgram::fake();

    $bot->onCallbackQueryData('{id1}-{yn}-{id2}', function (Nutgram $bot, $id1, $yn, $id2) {
        $bot->sendMessage('called');
    });

    $bot
        ->hearCallbackQueryData('2098495358-y-1707982893')
        ->reply()
        ->assertReplyText('called');
});

it('passes regex group values equal to named parameter values', function (string $pattern, string $hear, array $expected) {
    $bot = Nutgram::fake();

    $received = null;
    $bot->onText($pattern, function (Nutgram $bot, ...$params) use (&$received) {
        $received = $params;
    });

    $bot->hearText($hear)->reply();

    expect($received)->toBe($expected);
})->with([
    'named first' => ['{name} (foo|bar)', 'foo foo', ['foo', 'foo']],
    'regex group first' => ['(foo|bar) {name}', 'foo foo', ['foo', 'foo']],
    'different values' => ['{name} (foo|bar)', 'foo bar', ['foo', 'bar']],
    'unmatched groups' => ['q(?<a>x)?(y)?(?<b>z)?', 'q', [null, null, null]],
]);

it('uses valid named parameters', function ($hearParameter, $expected) {
    $bot = Nutgram::fake();

    $bot->onCommand(sprintf("start {%s}", $hearParameter), function (Nutgram $bot, $value) {
        $bot->sendMessage('called');
    });

    $bot->hearText("/start 123")->reply();

    if ($expected) {
        $bot->assertCalled('sendMessage');
    } else {
        $bot->assertNoReply();
    }
})->with([
    ['name', true],
    ['name1', true],
    ['na_me1', true],
    ['n1255', true],
    ['n', true],
    ['1name', false],
    ['_1name', false],
    ['123e', false],
    ['1', false],
    ['1,', false],
    ['1,1', false],
]);

it('uses where constraint via group method', function () {
    $bot = Nutgram::fake();

    $bot->group(function (Nutgram $bot) {
        $bot->onCommand('start {age}', function (Nutgram $bot, $age) {
            $bot->sendMessage("You're $age");
        });

        $bot->onCommand('hello {age}', function (Nutgram $bot, $age) {
            $bot->sendMessage("You're $age");
        });
    })->where('age', '\d+');

    $bot->hearText('/start 18')
        ->reply()
        ->assertReplyText('You\'re 18');

    $bot->hearText('/hello 18')
        ->reply()
        ->assertReplyText('You\'re 18');
});

it('uses whereIn constraints', function ($hearValue, $expected) {
    $bot = Nutgram::fake();

    $bot->onCommand('start {value}', function (Nutgram $bot, $value) {
        $bot->sendMessage('called');
    })->whereIn('value', ['y', 'n']);

    $bot->hearText("/start $hearValue")->reply();

    if ($expected) {
        $bot->assertCalled('sendMessage');
    } else {
        $bot->assertNoReply();
    }
})->with([
    ['y', true],
    ['n', true],
    ['yn', false],
]);

it('uses whereIn with backed enum', function ($hearValue, $expected) {
    $bot = Nutgram::fake();

    $bot->onCommand('start {value}', function (Nutgram $bot, $value) {
        $bot->sendMessage('called');
    })->whereIn('value', DummyEnum::cases());

    $bot->hearText("/start $hearValue")->reply();

    if ($expected) {
        $bot->assertCalled('sendMessage');
    } else {
        $bot->assertNoReply();
    }
})->with([
    ['foo', true],
    ['bar', true],
    ['baz', false],
]);
it('uses whereAlpha constraint', function ($hearValue, $expected) {
    $bot = Nutgram::fake();

    $bot->onCommand('start {value}', function (Nutgram $bot, $value) {
        $bot->sendMessage('called');
    })->whereAlpha('value');

    $bot->hearText("/start $hearValue")->reply();

    if ($expected) {
        $bot->assertCalled('sendMessage');
    } else {
        $bot->assertNoReply();
    }
})->with([
    ['y', true],
    ['n', true],
    ['yn', true],
    ['123', false],
]);

it('uses whereNumber constraint', function ($hearValue, $expected) {
    $bot = Nutgram::fake();

    $bot->onCommand('start {value}', function (Nutgram $bot, $value) {
        $bot->sendMessage('called');
    })->whereNumber('value');

    $bot->hearText("/start $hearValue")->reply();

    if ($expected) {
        $bot->assertCalled('sendMessage');
    } else {
        $bot->assertNoReply();
    }
})->with([
    ['abc', false],
    ['123a', false],
    ['123', true],
    ['1', true],
]);

it('uses whereAlphaNumeric constraint', function ($hearValue, $expected) {
    $bot = Nutgram::fake();

    $bot->onCommand('start {value}', function (Nutgram $bot, $value) {
        $bot->sendMessage('called');
    })->whereAlphaNumeric('value');

    $bot->hearText("/start $hearValue")->reply();

    if ($expected) {
        $bot->assertCalled('sendMessage');
    } else {
        $bot->assertNoReply();
    }
})->with([
    ['abc', true],
    ['123a', true],
    ['123', true],
    ['1', true],
    ['abc13', true],
    ['abc123!', false],
]);

describe('pattern matching with BackedEnum', function () {
    test('onCommand handler', function () {
        $bot = Nutgram::fake();
        $bot->onCommand(TestEnum::Test, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->hearText('/test')->reply()->assertReplyText('called');
    });

    test('onText handler', function () {
        $bot = Nutgram::fake();
        $bot->onText(TestEnum::Test, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->hearText('test')->reply()->assertReplyText('called');
    });

    test('onSuccessfulPaymentPayload handler', function ($update) {
        $bot = Nutgram::fake($update);
        $bot->onSuccessfulPaymentPayload(TestEnum::Data, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->reply()->assertReplyText('called');
    })->with('successful_payment');

    test('onRefundedPaymentPayload handler', function ($update) {
        $bot = Nutgram::fake($update);
        $bot->onRefundedPaymentPayload(TestEnum::Data, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->reply()->assertReplyText('called');
    })->with('refunded_payment');

    test('onInlineQueryText handler', function ($update) {
        $bot = Nutgram::fake($update);
        $bot->onInlineQueryText(TestEnum::Test, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->reply()->assertReplyText('called');
    })->with('inline_query');

    test('onChosenInlineResultQuery handler', function ($update) {
        $bot = Nutgram::fake($update);
        $bot->onChosenInlineResultQuery(TestEnum::Test, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->reply()->assertReplyText('called');
    })->with('chosen_inline_result');

    test('onCallbackQueryData handler', function ($update) {
        $bot = Nutgram::fake($update);
        $bot->onCallbackQueryData(TestEnum::Data, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->reply()->assertReplyText('called');
    })->with('callback_query');

    test('onPreCheckoutQueryPayload handler', function ($update) {
        $bot = Nutgram::fake($update);
        $bot->onPreCheckoutQueryPayload(TestEnum::Data, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->reply()->assertReplyText('called');
    })->with('pre_checkout_query');

    test('onPaidMediaPurchasedPayload handler', function ($update) {
        $bot = Nutgram::fake($update);
        $bot->onPaidMediaPurchasedPayload(TestEnum::Pay, function (Nutgram $bot) {
            $bot->sendMessage('called');
        });
        $bot->reply()->assertReplyText('called');
    })->with('paid_media_purchased');
});
