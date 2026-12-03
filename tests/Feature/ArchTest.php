<?php

use SergiX44\Hydrator\Annotation\ConcreteResolver;
use SergiX44\Hydrator\Annotation\OverrideConstructor;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Common\Response;
use SergiX44\Nutgram\Telegram\Types\Inline\InlineQueryResult;
use SergiX44\Nutgram\Telegram\Types\Input\InputMedia;
use SergiX44\Nutgram\Telegram\Types\Input\InputMessageContent;
use SergiX44\Nutgram\Telegram\Types\Input\InputPaidMedia;
use SergiX44\Nutgram\Telegram\Types\Input\InputProfilePhoto;
use SergiX44\Nutgram\Telegram\Types\Input\InputStoryContent;
use SergiX44\Nutgram\Telegram\Types\Internal\BaseType;
use SergiX44\Nutgram\Telegram\Types\Passport\PassportElementError;
use SergiX44\Nutgram\Telegram\Types\Story\StoryAreaType;
use SergiX44\Nutgram\Testing\TypeFaker;
use SergiX44\Nutgram\Tests\TelegramTypeContext;

function getTelegramEndpoints(): array
{
    $directory = __DIR__.'/../../src/Telegram/Endpoints/';
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)
    );

    $methods = [];
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $classPath = realpath($file->getPathname());
            $classPath = str_replace(
                search: [realpath(__DIR__.'/../../src/'), '/', '.php'],
                replace: ['SergiX44\Nutgram', '\\', ''],
                subject: $classPath
            );

            /** @var class-string<object> $classPath */
            $methods = array_merge($methods, new ReflectionClass($classPath)->getMethods());
        }
    }

    return $methods;
}

arch('check that the code is using strict types')
    ->expect('SergiX44\Nutgram')
    ->toUseStrictTypes();

arch('check that Telegram types extends BaseType')
    ->expect('SergiX44\Nutgram\Telegram\Types')
    ->classes()
    ->toExtend(BaseType::class)
    ->ignoring('SergiX44\Nutgram\Telegram\Types\Internal');

arch('check that Type Resolvers extends ConcreteResolver')
    ->expect('SergiX44\Nutgram\Telegram\Types\Internal\Resolvers')
    ->toExtend(ConcreteResolver::class);

it('ensures all Telegram types have their properties in sync', function () {
    $docTypes = json_decode(
        json: file_get_contents('https://raw.githubusercontent.com/Lukasss93/telegram-bot-api-scraper/refs/heads/master/build/objects.json'),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    $types = getTelegramTypes([TelegramTypeContext::NonAbstract, TelegramTypeContext::NonInterface]);

    $errors = [];
    foreach ($docTypes as $docType) {
        if ($docType['virtual']) {
            continue;
        }

        $type = array_find($types, fn ($type) => $type->getShortName() === $docType['name']);

        if ($type === null) {
            $errors[] = "Type {$docType['name']} not found";
            continue;
        }

        foreach ($docType['fields'] as $docProperty) {
            try {
                $property = $type->getProperty($docProperty['name']);

                $propertyType = $property->getType();

                if ($propertyType === null) {
                    continue;
                }

                if (!$docProperty['required'] && !$propertyType->allowsNull()) {
                    $errors[] = "Property {$docProperty['name']} in type {$docType['name']} is not nullable but the documentation says it is";
                }

                if ($propertyType instanceof ReflectionNamedType) {
                    $propertyTypeName = $propertyType->getName();
                    $propertyTypeName = explode('\\', $propertyTypeName)[count(explode('\\', $propertyTypeName)) - 1];

                    if ($propertyTypeName === 'array') {
                        if (!$docProperty['is_array']) {
                            $errors[] = "Property {$docProperty['name']} in type {$docType['name']} has type array but the documentation says it is not an array";
                        }
                        continue;
                    }

                    if ($propertyTypeName !== $docProperty['type']) {
                        $errors[] = "Property {$docProperty['name']} in type {$docType['name']} has type {$propertyTypeName} but the documentation says it is {$docProperty['type']}";
                    }
                }
            } catch (ReflectionException) {
                $errors[] = "Property {$docProperty['name']} not found in type {$docType['name']}";
            }
        }
    }

    expect($errors)->toBe([]);
});

it('ensures all Telegram endpoints have their parameters in sync', function () {
    $docEndpoints = json_decode(
        json: file_get_contents('https://raw.githubusercontent.com/Lukasss93/telegram-bot-api-scraper/refs/heads/master/build/methods.json'),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    $endpoints = getTelegramEndpoints();

    $errors = [];
    foreach ($docEndpoints as $docEndpoint) {
        $endpoint = array_find($endpoints, fn ($endpoint) => $endpoint->getName() === $docEndpoint['name']);

        if ($endpoint === null) {
            $errors[] = "Endpoint {$docEndpoint['name']} not found";
            continue;
        }
        $parameters = $endpoint->getParameters();

        foreach ($docEndpoint['parameters'] as $docParameter) {
            $parameter = array_find($parameters, fn ($parameter) => $parameter->getName() === $docParameter['name']);

            if ($parameter === null) {
                $errors[] = "Parameter {$docParameter['name']} not found in endpoint {$docEndpoint['name']}";
                continue;
            }

            $parameterType = $parameter->getType();

            if ($parameterType === null) {
                continue;
            }

            if (!$docParameter['required'] && !$parameterType->allowsNull()) {
                $errors[] = "Parameter {$docParameter['name']} in endpoint {$docEndpoint['name']} is not nullable but the documentation says it is";
            }

            if ($parameterType instanceof ReflectionNamedType) {
                $parameterTypeName = $parameterType->getName();
                $parameterTypeName = explode('\\', $parameterTypeName)[count(explode('\\', $parameterTypeName)) - 1];

                if ($parameterTypeName === 'array') {
                    if (!$docParameter['is_array']) {
                        $errors[] = "Parameter {$docParameter['name']} in endpoint {$docEndpoint['name']} has type array but the documentation says it is not an array";
                    }
                    continue;
                }

                if ($parameterTypeName !== $docParameter['type']) {
                    $errors[] = "Parameter {$docParameter['name']} in endpoint {$docEndpoint['name']} has type {$parameterTypeName} but the documentation says it is {$docParameter['type']}";
                }
            }

            $s = 0;
        }
    }

    expect($errors)->toBe([]);
});

test('check that abstract Telegram Input Types have a ConcreteResolver attribute', function () {
    $types = getTelegramTypes([TelegramTypeContext::Abstract, TelegramTypeContext::Interface]);

    $ignore = [
        InlineQueryResult::class,
        InputMedia::class,
        InputMessageContent::class,
        InputPaidMedia::class,
        InputProfilePhoto::class,
        InputStoryContent::class,
        StoryAreaType::class,
        PassportElementError::class,
    ];

    foreach ($types as $type) {
        if (in_array($type->getName(), $ignore)) {
            continue;
        }

        $attributes = $type->getAttributes();
        $attribute = array_shift($attributes);

        expect($attribute?->newInstance())->toBeInstanceOf(
            ConcreteResolver::class,
            sprintf('%s is missing a ConcreteResolver attribute', $type->getName())
        );
    }
});

test('check that Telegram Buildable Types does not have a "make" method', function () {
    $types = getTelegramTypes(TelegramTypeContext::Buildable);

    foreach ($types as $type) {
        try {
            $type->getMethod('make');
            $hasMakeMethod = true;
        } catch (ReflectionException) {
            $hasMakeMethod = false;
        }

        expect($hasMakeMethod)->toBeFalse(sprintf('%s has a make method', $type->getName()));
    }
});

test('check that Telegram Buildable Types does have OverrideConstructor attribute', function () {
    $types = getTelegramTypes(TelegramTypeContext::Buildable);

    foreach ($types as $type) {
        $attributes = $type->getAttributes(OverrideConstructor::class);
        $attribute = array_shift($attributes);

        expect($attribute?->getName())->toBe(
            OverrideConstructor::class,
            sprintf('%s is missing an OverrideConstructor attribute', $type->getName())
        );
    }
});

test('check that Telegram types are json serializable (+ array_filter_null)', function () {
    $typeFaker = Nutgram::fake()->getContainer()->get(TypeFaker::class);

    $allowed = array_map(
        fn (ReflectionClass $class) => $class->getName(),
        getTelegramTypes(TelegramTypeContext::NonAbstract)
    );

    $ignore = [
        Response::class,
    ];

    foreach ($allowed as $type) {
        if (in_array($type, $ignore, true)) {
            continue;
        }

        $result = $typeFaker->fakeInstanceOf($type);

        expect($result)->toBeInstanceOf($type);

        expect(json_encode($result))->toBe(json_encode($result->toArray()));
    }
});
