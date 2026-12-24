<?php

declare(strict_types=1);

use SergiX44\Nutgram\Exception\InvalidDataException;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Testing\FakeNutgram;
use SergiX44\Nutgram\Telegram\Web\LoginData;

beforeEach(function () {
    $this->input = [
        'id' => '987654321',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'username' => 'john_doe',
        'auth_date' => '1234567890',
    ];
});

it('validates login data', function () {
    $bot = Nutgram::fake();
    $queryString = $bot->generateLoginData($this->input);
    $data = $bot->validateLoginData($queryString);
    expect($data)->toBeInstanceOf(LoginData::class);
});

it('fails to validate login data', function () {
    $bot = Nutgram::fake();
    $queryString = $bot->generateLoginData($this->input);
    $queryString = str_replace('id=987654321', 'id=123456789', $queryString);
    $bot->validateLoginData($queryString);
})->throws(InvalidDataException::class);

it('validates login data with a field of "0"', function () {
    $bot = Nutgram::fake();

    // data-check-string as described in the Telegram docs: every field except "hash", sorted
    $fields = [...$this->input, 'last_name' => '0'];
    ksort($fields);
    $dataCheckString = implode("\n", array_map(
        fn (string $key, string $value): string => "$key=$value",
        array_keys($fields),
        $fields,
    ));
    $fields['hash'] = hash_hmac('sha256', $dataCheckString, hash('sha256', FakeNutgram::TOKEN, true));

    $data = $bot->validateLoginData(http_build_query($fields));

    expect($data)->toBeInstanceOf(LoginData::class);
    expect($data->last_name)->toBe('0');
});
