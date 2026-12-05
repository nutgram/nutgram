<?php

use SergiX44\Hydrator\Annotation\ConcreteResolver;
use SergiX44\Hydrator\Annotation\OverrideConstructor;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Support\HigherOrderProxy;
use SergiX44\Nutgram\Support\SourceExplorer;
use SergiX44\Nutgram\Telegram\Types\Internal\BaseType;
use SergiX44\Nutgram\Testing\TypeFaker;

arch('check that the code is using strict types')
    ->expect('SergiX44\Nutgram')
    ->toUseStrictTypes()
    ->ignoring([
        // rector's SafeDeclareStrictTypesRector skips them: dynamic calls can't be proven type-safe
        HigherOrderProxy::class,
        SourceExplorer::class,
    ]);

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

    $types = new SourceExplorer('Telegram/Types')
        ->exclude('Internal')
        ->not->abstract()
        ->not->interface()
        ->get();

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
    $docMethods = json_decode(
        json: file_get_contents('https://raw.githubusercontent.com/Lukasss93/telegram-bot-api-scraper/refs/heads/master/build/methods.json'),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    // get all methods in Telegram/Endpoints
    $methods = array_merge(...array_map(
        fn (ReflectionClass $class) => $class->getMethods(),
        new SourceExplorer('Telegram/Endpoints')->get(),
    ));

    $errors = [];
    foreach ($docMethods as $docMethod) {
        $method = array_find($methods, fn ($method) => $method->getName() === $docMethod['name']);

        if ($method === null) {
            $errors[] = "Method {$docMethod['name']} not found";
            continue;
        }
        $parameters = $method->getParameters();

        foreach ($docMethod['parameters'] as $docParameter) {
            $parameter = array_find($parameters, fn ($parameter) => $parameter->getName() === $docParameter['name']);

            if ($parameter === null) {
                $errors[] = "Parameter {$docParameter['name']} not found in method {$docMethod['name']}";
                continue;
            }

            $parameterType = $parameter->getType();

            if ($parameterType === null) {
                continue;
            }

            if (!$docParameter['required'] && !$parameterType->allowsNull()) {
                $errors[] = "Parameter {$docParameter['name']} in method {$docMethod['name']} is not nullable but the documentation says it is";
            }

            if ($parameterType instanceof ReflectionNamedType) {
                $parameterTypeName = $parameterType->getName();
                $parameterTypeName = explode('\\', $parameterTypeName)[count(explode('\\', $parameterTypeName)) - 1];

                if ($parameterTypeName === 'array') {
                    if (!$docParameter['is_array']) {
                        $errors[] = "Parameter {$docParameter['name']} in method {$docMethod['name']} has type array but the documentation says it is not an array";
                    }
                    continue;
                }

                if ($parameterTypeName !== $docParameter['type']) {
                    $errors[] = "Parameter {$docParameter['name']} in method {$docMethod['name']} has type {$parameterTypeName} but the documentation says it is {$docParameter['type']}";
                }
            }
        }
    }

    expect($errors)->toBe([]);
});

it('checks that abstract Telegram Input Types have a ConcreteResolver attribute', function () {
    $types = new SourceExplorer('Telegram/Types')
        ->exclude('Internal')
        ->exclude('RichMessage/InputRichBlock/InputRichBlock.php')
        ->exclude('Input/InputPollOptionMedia.php')
        ->exclude('Input/InputPollMedia.php')
        ->exclude('Input/InputStoryContent.php')
        ->exclude('Input/InputProfilePhoto.php')
        ->exclude('Input/InputPaidMedia.php')
        ->exclude('Input/InputMedia.php')
        ->exclude('Input/InputMessageContent.php')
        ->exclude('Inline/InlineQueryResult.php')
        ->exclude('Passport/PassportElementError.php')
        ->exclude('Message/MaybeInaccessibleMessage.php') // custom logic
        ->abstract()
        ->interface()
        ->get();

    foreach ($types as $type) {
        $attributes = $type->getAttributes();
        $attribute = array_shift($attributes)?->newInstance();

        expect($attribute)->toBeInstanceOf(ConcreteResolver::class);

        $childs = new SourceExplorer('Telegram/Types')
            ->exclude('Internal')
            ->subclassOf($type->getName())
            ->get();
        $childs = array_map(fn (ReflectionClass $child) => $child->getName(), $childs);

        $diff = array_diff($childs, $attribute->getConcretes());

        expect($diff)->toBeEmpty(sprintf(
            '%s do not resolve the following classes: %s',
            $type->getName(),
            implode(', ', $diff)
        ));
    }
});

it('checks that Telegram Buildable Types does not have a "make" method', function () {
    $types = new SourceExplorer('Telegram/Types')
        ->exclude('Internal')
        ->withConstructor()
        ->get();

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

it('checks that Telegram Buildable Types does have OverrideConstructor attribute', function () {
    $types = new SourceExplorer('Telegram/Types')
        ->exclude('Internal')
        ->withConstructor()
        ->get();

    foreach ($types as $type) {
        $attributes = $type->getAttributes(OverrideConstructor::class);
        $attribute = array_shift($attributes);

        expect($attribute?->getName())->toBe(
            OverrideConstructor::class,
            sprintf('%s is missing an OverrideConstructor attribute', $type->getName())
        );
    }
});

it('checks that Telegram types are json serializable (+ array_filter_null)', function () {
    $typeFaker = Nutgram::fake()->getContainer()->get(TypeFaker::class);

    $allowed = new SourceExplorer('Telegram/Types')
        ->exclude('Internal')
        ->exclude('Common/Response.php')
        ->not->abstract()
        ->not->interface()
        ->get();

    foreach ($allowed as $type) {
        $name = $type->getName();

        $result = $typeFaker->fakeInstanceOf($name);

        expect($result)->toBeInstanceOf($name)
            ->and(json_encode($result))->toBe(json_encode($result->toArray()));
    }
});
