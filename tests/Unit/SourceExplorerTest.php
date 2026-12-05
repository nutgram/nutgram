<?php

use SergiX44\Nutgram\Support\SourceExplorer;
use SergiX44\Nutgram\Telegram\Types\Internal\BaseType;
use SergiX44\Nutgram\Telegram\Types\Message\Message;

it('explores a subdirectory and returns reflection classes', function () {
    $classes = new SourceExplorer('Telegram/Types')->get();

    expect($classes)
        ->not->toBeEmpty()
        ->each->toBeInstanceOf(ReflectionClass::class);

    $names = array_map(fn (ReflectionClass $class) => $class->getName(), $classes);

    expect($names)
        ->toContain(Message::class)
        ->each->toStartWith('SergiX44\\Nutgram\\Telegram\\Types\\');
});

it('skips files without class-like declarations', function () {
    $names = array_map(
        fn (ReflectionClass $class) => $class->getName(),
        new SourceExplorer('Support')->get()
    );

    expect($names)
        ->toContain(SourceExplorer::class)
        ->not->toContain('SergiX44\\Nutgram\\Support\\Helpers');
});

it('accepts directories with leading or trailing slashes', function () {
    expect(count(new SourceExplorer('/Telegram/Types/')->get()))
        ->toBe(count(new SourceExplorer('Telegram/Types')->get()));
});

it('excludes the given paths, relative to the explored directory', function () {
    $names = array_map(
        fn (ReflectionClass $class) => $class->getName(),
        new SourceExplorer('Telegram/Types')
            ->exclude('Internal')
            ->exclude('Message/Message.php', 'Chat')
            ->get()
    );

    expect($names)
        ->not->toBeEmpty()
        ->not->toContain(Message::class)
        ->each(fn ($name) => $name
            ->not->toStartWith('SergiX44\\Nutgram\\Telegram\\Types\\Internal\\')
            ->not->toStartWith('SergiX44\\Nutgram\\Telegram\\Types\\Chat\\'));
});

it('keeps only abstract classes', function () {
    expect(new SourceExplorer('Telegram/Types')->abstract()->get())
        ->not->toBeEmpty()
        ->each(fn ($class) => $class->isAbstract()->toBeTrue()->isInterface()->toBeFalse());
});

it('keeps only interfaces', function () {
    expect(new SourceExplorer('Telegram/Types')->interface()->get())
        ->not->toBeEmpty()
        ->each(fn ($class) => $class->isInterface()->toBeTrue());
});

it('combines abstract and interface modifiers', function () {
    $abstract = count(new SourceExplorer('Telegram/Types')->abstract()->get());
    $interface = count(new SourceExplorer('Telegram/Types')->interface()->get());

    expect(new SourceExplorer('Telegram/Types')->abstract()->interface()->get())
        ->toHaveCount($abstract + $interface)
        ->each(fn ($class) => expect($class->value->isAbstract() || $class->value->isInterface())->toBeTrue());
});

it('negates the next modifier with not', function () {
    $all = count(new SourceExplorer('Telegram/Types')->get());
    $interfaces = count(new SourceExplorer('Telegram/Types')->interface()->get());

    expect(new SourceExplorer('Telegram/Types')->not->interface()->get())
        ->toHaveCount($all - $interfaces)
        ->each(fn ($class) => $class->isInterface()->toBeFalse());
});

it('negation applies only to the next modifier', function () {
    expect(new SourceExplorer('Telegram/Types')->not->abstract()->interface()->get())
        ->toHaveCount(count(new SourceExplorer('Telegram/Types')->interface()->get()))
        ->each(fn ($class) => $class->isInterface()->toBeTrue());
});

it('excludes classes matching any negated modifier', function () {
    expect(new SourceExplorer('Telegram/Types')->not->abstract()->not->interface()->get())
        ->not->toBeEmpty()
        ->each(fn ($class) => expect($class->value->isAbstract() || $class->value->isInterface())->toBeFalse());
});

it('throws when negating a non-modifier method', function () {
    new SourceExplorer('Telegram/Types')->not->get();
})->throws(BadMethodCallException::class);

it('filters with a custom callback', function () {
    expect(new SourceExplorer('Telegram/Types')->where(fn (
        ReflectionClass $class
    ) => str_starts_with($class->getShortName(), 'Chat'))->get())
        ->not->toBeEmpty()
        ->each(fn ($class) => $class->getShortName()->toStartWith('Chat'));
});

it('negates a custom callback', function () {
    expect(new SourceExplorer('Telegram/Types')->not->where(fn (
        ReflectionClass $class
    ) => $class->isInterface())->get())
        ->toHaveCount(count(new SourceExplorer('Telegram/Types')->not->interface()->get()));
});

it('combines custom callbacks with other modifiers', function () {
    expect(
        new SourceExplorer('Telegram/Types')
            ->interface()
            ->where(fn (ReflectionClass $class) => $class->getShortName() === 'Message')
            ->get()
    )->toHaveCount(
        count(new SourceExplorer('Telegram/Types')->interface()->get()) + 1
    );
});

it('keeps only classes declaring their own constructor', function () {
    expect(new SourceExplorer('Telegram/Types')->withConstructor()->get())
        ->not->toBeEmpty()
        ->each(fn (
            $class
        ) => expect($class->value->getConstructor()?->getDeclaringClass()->getName())->toBe($class->value->getName()));
});

it('negates withConstructor', function () {
    $all = count(new SourceExplorer('Telegram/Types')->get());
    $with = count(new SourceExplorer('Telegram/Types')->withConstructor()->get());

    expect(new SourceExplorer('Telegram/Types')->not->withConstructor()->get())
        ->not->toBeEmpty()
        ->toHaveCount($all - $with);
});

it('keeps only subclasses of a parent class', function () {
    $classes = new SourceExplorer('Telegram/Types')->subclassOf(BaseType::class)->get();

    expect($classes)
        ->not->toBeEmpty()
        ->each(fn ($class) => $class->isSubclassOf(BaseType::class)->toBeTrue());

    expect(array_map(fn (ReflectionClass $class) => $class->getName(), $classes))
        ->not->toContain(BaseType::class);
});

it('keeps only implementations of an interface', function () {
    $classes = new SourceExplorer('Telegram/Types')->subclassOf(JsonSerializable::class)->get();

    expect($classes)
        ->each(fn ($class) => $class->implementsInterface(JsonSerializable::class)->toBeTrue());

    expect(array_map(fn (ReflectionClass $class) => $class->getName(), $classes))
        ->toContain(Message::class);
});

it('negates subclassOf', function () {
    expect(new SourceExplorer('Telegram/Types')->not->subclassOf(BaseType::class)->get())
        ->not->toBeEmpty()
        ->each(fn ($class) => $class->isSubclassOf(BaseType::class)->toBeFalse());
});
