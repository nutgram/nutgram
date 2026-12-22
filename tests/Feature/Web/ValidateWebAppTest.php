<?php

declare(strict_types=1);

use SergiX44\Nutgram\Exception\InvalidDataException;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Testing\FakeNutgram;
use SergiX44\Nutgram\Telegram\Web\WebAppData;
use SergiX44\Nutgram\Telegram\Web\WebAppUser;

beforeEach(function () {
    $this->input = [
        'user' => json_encode([
            'id' => 987654321,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'username' => 'john_doe',
            'language_code' => 'en',
            'is_premium' => true,
            'allows_write_to_pm' => true,
        ], JSON_THROW_ON_ERROR),
        'chat_instance' => '-123456789',
        'chat_type' => 'private',
        'start_param' => 'foo',
        'auth_date' => '1234567890',
    ];
});

it('validates webapp data', function () {
    $bot = Nutgram::fake();
    $queryString = $bot->generateWebAppData($this->input);
    $data = $bot->validateWebAppData($queryString);
    expect($data)->toBeInstanceOf(WebAppData::class);
    expect($data->user)->toBeInstanceOf(WebAppUser::class);
});

it('fails to validate webapp data', function () {
    $bot = Nutgram::fake();
    $queryString = $bot->generateWebAppData($this->input);
    $queryString = str_replace('start_param=foo', 'start_param=bar', $queryString);
    $bot->validateWebAppData($queryString);
})->throws(InvalidDataException::class);

it('fails to validate webapp data with empty string', function () {
    $bot = Nutgram::fake();
    $bot->validateWebAppData('');
})->throws(InvalidDataException::class);

it('validates webapp data with a start_param of "0"', function () {
    $bot = Nutgram::fake();

    // data-check-string as described in the Telegram docs: every field except "hash", sorted
    $fields = [...$this->input, 'start_param' => '0'];
    ksort($fields);
    $dataCheckString = implode("\n", array_map(
        fn (string $key, string $value): string => "$key=$value",
        array_keys($fields),
        $fields,
    ));
    $secretKey = hash_hmac('sha256', FakeNutgram::TOKEN, 'WebAppData', true);
    $fields['hash'] = hash_hmac('sha256', $dataCheckString, $secretKey);

    $data = $bot->validateWebAppData(http_build_query($fields));

    expect($data)->toBeInstanceOf(WebAppData::class);
    expect($data->start_param)->toBe('0');
});
