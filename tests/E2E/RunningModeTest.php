<?php

declare(strict_types=1);

use Psr\Log\AbstractLogger;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\RunningMode\Fake;
use SergiX44\Nutgram\RunningMode\Polling;
use SergiX44\Nutgram\RunningMode\RespondsToWebhook;
use SergiX44\Nutgram\RunningMode\SingleUpdate;
use SergiX44\Nutgram\RunningMode\Webhook;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Input\InputMediaPhoto;
use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;
use SergiX44\Nutgram\Telegram\Types\Message\Message;

it('works with webhook mode', function () {
    $bot = Nutgram::fake();

    $mock = mock(Webhook::class)
        ->shouldAllowMockingProtectedMethods()
        ->shouldReceive('input')
        ->andReturn(file_get_contents(__DIR__.'/../Fixtures/Updates/message.json'))
        ->getMock()
        ->makePartial();

    $bot->setRunningMode($mock);

    $bot->onText('Ciao', function (Nutgram $bot) {
        expect($bot)->toBeInstanceOf(Nutgram::class);
    });

    $bot->run();
});

it('works with webhook mode with safe mode and wrong secret', function () {
    $this->expectNotToPerformAssertions();

    $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] = 'foo';

    $bot = Nutgram::fake();

    $mock = mock(Webhook::class, ['bar', null])
        ->shouldAllowMockingProtectedMethods()
        ->shouldReceive('input')
        ->andReturn(file_get_contents(__DIR__.'/../Fixtures/Updates/message.json'))
        ->getMock()
        ->makePartial();

    $mock->setSafeMode(true);

    $bot->setRunningMode($mock);

    $bot->onText('Ciao', function (Nutgram $bot) {
        expect($bot)->toBeInstanceOf(Nutgram::class);
    });

    $bot->run();
});

it('works with webhook mode with safe mode and right secret', function () {
    $bot = Nutgram::fake();

    $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] = 'foo';

    $mock = mock(Webhook::class, ['foo', null])
        ->shouldAllowMockingProtectedMethods()
        ->shouldReceive('input')
        ->andReturn(file_get_contents(__DIR__.'/../Fixtures/Updates/message.json'))
        ->getMock()
        ->makePartial();

    $mock->setSafeMode(true);
    expect($mock->isSafeMode())->toBeTrue();

    $bot->setRunningMode($mock);

    $bot->onText('Ciao', function (Nutgram $bot) {
        expect($bot)->toBeInstanceOf(Nutgram::class);
    });

    $bot->run();
});

it('works with webhook and empty stdin', function () {
    $this->expectNotToPerformAssertions();

    $bot = Nutgram::fake();

    $bot->setRunningMode(Webhook::class);

    $bot->onText('Ciao', function (Nutgram $bot) {
        expect($bot)->toBeInstanceOf(Nutgram::class);
    });

    $bot->run();
});

it('works with webhook mode with exceptions', function () {
    $bot = Nutgram::fake();

    $mock = mock(Webhook::class)
        ->shouldAllowMockingProtectedMethods()
        ->shouldReceive('input')
        ->andReturn(file_get_contents(__DIR__.'/../Fixtures/Updates/message.json'))
        ->getMock()
        ->makePartial();

    $bot->setRunningMode($mock);

    $bot->onText('Ciao', function (Nutgram $bot) {
        $bot->set('called', true);
        throw new \RuntimeException('Stop!');
    });

    try {
        $bot->run();
    } catch (\Throwable $th) {
        // ssshhhh
    }


    expect($bot->get('called'))->toBeTrue();
});

it('works with polling mode', function ($update) {
    $update->update_id = 100;

    $bot = Nutgram::fake()
        ->willReceive([$update])
        ->willReceive([$update]);

    Polling::$FOREVER = true;
    $bot->setRunningMode(Polling::class);

    $called = false;
    $bot->onMessage(function (Nutgram $bot) use (&$called) {
        Polling::$FOREVER = false;
        $called = true;
    });

    $bot->run();

    expect($called)->toBeTrue();
})->with('message');

it('works with polling mode with exception', function ($update) {
    $update->update_id = 100;

    $bot = Nutgram::fake()
        ->willReceive([$update])
        ->willReceive([$update]);

    Polling::$FOREVER = true;
    Polling::$STDERR = fopen('php://memory', 'rb+');

    $bot->setRunningMode(Polling::class);

    $called = false;
    $bot->onMessage(function (Nutgram $bot) use (&$called) {
        Polling::$FOREVER = false;
        $called = true;
        throw new RuntimeException('stop!');
    });

    $bot->run();

    rewind(Polling::$STDERR);
    expect($called)->toBeTrue()
        ->and(stream_get_contents(Polling::$STDERR))->toContain('stop!');
})->with('message');

it('lets SIGINT terminate right away only while waiting for updates', function ($update) {
    $update->update_id = 100;

    $bot = Nutgram::fake()
        ->willReceive([$update])
        ->willReceive([$update]);

    $whileWaiting = [];
    $bot->beforeApiRequest(function (Nutgram $bot, array $request, string $endpoint) use (&$whileWaiting) {
        if ($endpoint === 'getUpdates') {
            $whileWaiting[] = pcntl_signal_get_handler(SIGINT);
        }

        return $request;
    });

    Polling::$FOREVER = true;
    $bot->setRunningMode(Polling::class);

    $whileProcessing = null;
    $bot->onMessage(function () use (&$whileProcessing) {
        Polling::$FOREVER = false;
        $whileProcessing = pcntl_signal_get_handler(SIGINT);
    });

    $bot->run();

    expect($whileWaiting)->toBe([SIG_DFL, SIG_DFL])
        ->and($whileProcessing)->toBeInstanceOf(Closure::class)
        ->and(pcntl_signal_get_handler(SIGINT))->toBe($whileProcessing);
})->with('message')->skip(fn () => !extension_loaded('pcntl'), 'requires the pcntl extension');

function respondingRunningMode(mixed $update): Fake&RespondsToWebhook
{
    return new class($update) extends Fake implements RespondsToWebhook {
        public bool $accepting = true;

        /** @var list<array{string, array<array-key, mixed>}> */
        public array $responses = [];

        public function canRespond(): bool
        {
            return $this->accepting;
        }

        public function respond(string $method, array $parameters): void
        {
            $this->responses[] = [$method, $parameters];
        }
    };
}

it('sends the request as the webhook response when the running mode can respond', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->onText('Ciao', function (Nutgram $bot) {
        expect($bot->asResponse()->sendMessage('Hello', parse_mode: ParseMode::HTML))->toBeNull();
    });

    $bot->reply()->assertNoReply();

    expect($runningMode->responses)->toBe([
        ['sendMessage', ['chat_id' => 456, 'text' => 'Hello', 'parse_mode' => 'HTML']],
    ]);
})->with('message');

it('sends a normal request when the running mode cannot respond', function ($update) {
    $bot = Nutgram::fake($update);

    $bot->onText('Ciao', function (Nutgram $bot) {
        expect($bot->asResponse()->sendMessage('Hello'))->toBeInstanceOf(Message::class);
    });

    $bot->reply()->assertReply('sendMessage', ['chat_id' => 456, 'text' => 'Hello']);
})->with('message');

it('applies asResponse to the next request only', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->onText('Ciao', function (Nutgram $bot) use ($runningMode) {
        $runningMode->accepting = false;
        $bot->asResponse()->sendMessage('Hello');

        $runningMode->accepting = true;
        $bot->sendMessage('World');
    });

    $bot->reply()->assertCalled('sendMessage', 2);

    expect($runningMode->responses)->toBe([]);
})->with('message');

it('does not apply asResponse to requests made by a beforeApiRequest handler', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $nested = false;
    $bot->beforeApiRequest(function (Nutgram $bot, array $request) use (&$nested) {
        if (!$nested) {
            $nested = true;
            $bot->getMe();
        }

        return $request;
    });

    $bot->onText('Ciao', function (Nutgram $bot) {
        $bot->asResponse()->sendMessage('Hello');
    });

    $bot->reply()->assertCalled('getMe');

    expect($runningMode->responses)->toBe([
        ['sendMessage', ['chat_id' => 456, 'text' => 'Hello']],
    ]);
})->with('message');

it('lets a beforeApiRequest handler call asResponse for the current request', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->beforeApiRequest(function (Nutgram $bot, array $request) {
        $bot->asResponse();

        return $request;
    });

    $bot->onText('Ciao', fn (Nutgram $bot) => $bot->sendMessage('Hello'));

    $bot->reply()->assertNoReply();

    expect($runningMode->responses)->toHaveCount(1);
})->with('message');

it('sends a request without files to upload as the webhook response', function ($update, Closure $call, string $method, array $parameters) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->onText('Ciao', fn (Nutgram $bot) => $call($bot->asResponse()));

    $bot->reply()->assertNoReply();

    expect($runningMode->responses)->toEqual([[$method, $parameters]]);
})->with('message')->with([
    'media by file_id' => [
        fn (Nutgram $bot) => $bot->sendPhoto('file-id', parse_mode: ParseMode::HTML, protect_content: true),
        'sendPhoto',
        ['chat_id' => 456, 'photo' => 'file-id', 'parse_mode' => 'HTML', 'protect_content' => true],
    ],
    'media group by file_id' => [
        fn (Nutgram $bot) => $bot->sendMediaGroup([new InputMediaPhoto('file-id'), new InputMediaPhoto('https://example.com/a.jpg')]),
        'sendMediaGroup',
        ['chat_id' => 456, 'media' => '[{"type":"photo","media":"file-id"},{"type":"photo","media":"https:\/\/example.com\/a.jpg"}]'],
    ],
    'edited text' => [
        fn (Nutgram $bot) => $bot->editMessageText('Hello', chat_id: 456, message_id: 1),
        'editMessageText',
        ['chat_id' => 456, 'message_id' => 1, 'text' => 'Hello'],
    ],
    'edited media' => [
        fn (Nutgram $bot) => $bot->editMessageMedia(new InputMediaPhoto('file-id'), chat_id: 456, message_id: 1),
        'editMessageMedia',
        ['chat_id' => 456, 'message_id' => 1, 'media' => '{"type":"photo","media":"file-id"}'],
    ],
    'raw request' => [
        fn (Nutgram $bot) => $bot->sendRequest('sendMessage', ['chat_id' => 456, 'text' => 'Hello']),
        'sendMessage',
        ['chat_id' => 456, 'text' => 'Hello'],
    ],
]);

it('keeps the multipart changes of a beforeApiRequest handler in the webhook response', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->beforeApiRequest(function (Nutgram $bot, array $request) {
        $request['multipart'][] = ['name' => 'protect_content', 'contents' => true];

        return $request;
    });

    $bot->onText('Ciao', fn (Nutgram $bot) => $bot->asResponse()->sendPhoto('file-id'));

    $bot->reply()->assertNoReply();

    expect($runningMode->responses)->toEqual([
        ['sendPhoto', ['chat_id' => 456, 'photo' => 'file-id', 'protect_content' => true]],
    ]);
})->with('message');

it('does not send a nested upload as the webhook response', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->onText('Ciao', function (Nutgram $bot) {
        $file = InputFile::make(fopen('php://temp', 'rb'), 'photo.jpg');
        $bot->asResponse()->sendMediaGroup([new InputMediaPhoto('file-id'), new InputMediaPhoto($file)]);
    });

    $bot->reply()->assertCalled('sendMediaGroup');

    expect($runningMode->responses)->toBe([]);
})->with('message');

it('does not send chunked media as the webhook response when more messages follow', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->onText('Ciao', fn (Nutgram $bot) => $bot->asResponse()->sendChunkedPhoto('file-id', caption: str_repeat('word ', 300)));

    $bot->reply()
        ->assertCalled('sendPhoto')
        ->assertCalled('sendMessage');

    expect($runningMode->responses)->toBe([]);
})->with('message');

it('sends a normal request for methods that Telegram ignores in a webhook response', function ($update, Closure $call, string $method) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->onText('Ciao', function (Nutgram $bot) use ($call) {
        expect($call($bot->asResponse()))->not->toBeNull();
    });

    $bot->reply()->assertCalled($method);

    expect($runningMode->responses)->toBe([]);
})->with('message')->with([
    'getter' => [fn (Nutgram $bot) => $bot->getMe(), 'getMe'],
    'setWebhook' => [fn (Nutgram $bot) => $bot->setWebhook('https://example.com'), 'setWebhook'],
    'deleteWebhook' => [fn (Nutgram $bot) => $bot->deleteWebhook(), 'deleteWebhook'],
    'close' => [fn (Nutgram $bot) => $bot->close(), 'close'],
    'logOut' => [fn (Nutgram $bot) => $bot->logOut(), 'logOut'],
]);

it('logs the request sent as the webhook response', function ($update) {
    $logger = new class() extends AbstractLogger {
        public array $requests = [];

        public function log($level, string|Stringable $message, array $context = []): void
        {
            if (($context['type'] ?? null) === 'request') {
                $this->requests[] = $context;
            }
        }
    };

    $bot = Nutgram::fake($update, config: new Configuration(logger: $logger));
    $bot->setRunningMode(respondingRunningMode($update));

    $bot->onText('Ciao', fn (Nutgram $bot) => $bot->asResponse()->sendMessage('Hello'));

    $bot->reply();

    expect($logger->requests)->toBe([[
        'endpoint' => 'sendMessage',
        'content' => ['chat_id' => 456, 'text' => 'Hello'],
        'options' => ['as_response' => true],
        'type' => 'request',
    ]]);
})->with('message');

it('does not send a multipart request as the webhook response', function ($update) {
    $bot = Nutgram::fake($update);
    $bot->setRunningMode($runningMode = respondingRunningMode($update));

    $bot->onText('Ciao', function (Nutgram $bot) {
        $bot->asResponse()->sendDocument(InputFile::make(fopen('php://temp', 'rb'), 'document.txt'));
        $bot->sendMessage('Hello');
    });

    $bot->reply()
        ->assertCalled('sendDocument')
        ->assertCalled('sendMessage');

    expect($runningMode->responses)->toBe([]);
})->with('message');

it('echoes the webhook response in webhook mode', function () {
    if (!function_exists('fastcgi_finish_request')) {
        function fastcgi_finish_request()
        {
            return true;
        }
    }

    ob_start();
    (new Webhook())->respond('sendMessage', ['chat_id' => 456, 'text' => 'Hello']);

    expect(ob_get_clean())->toBe('{"method":"sendMessage","chat_id":456,"text":"Hello"}');
});

it('works with single update running mode', function ($update) {
    $update->update_id = 100;

    $bot = Nutgram::fake()
        ->willReceive([$update])
        ->willReceive([$update]);

    $bot->setRunningMode(SingleUpdate::class);

    $called = false;
    $bot->onMessage(function (Nutgram $bot) use (&$called) {
        $called = true;
    });

    $bot->run();

    expect($called)->toBeTrue();
})->with('message');
