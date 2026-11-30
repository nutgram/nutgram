<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use SergiX44\Nutgram\Tests\TelegramTypeContext;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

pest()
    ->extend(TestCase::class)
    ->in('Feature', 'Unit', 'E2E');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function getUpdateType(string $type, bool $associative = false): array|stdClass
{
    return json_decode(
        file_get_contents(__DIR__."/Fixtures/Updates/$type.json"),
        $associative,
        flags: JSON_THROW_ON_ERROR
    );
}

/**
 * @param TelegramTypeContext|TelegramTypeContext[] $context
 * @return ReflectionClass[]
 * @throws ReflectionException
 */
function getTelegramTypes(TelegramTypeContext|array $context = TelegramTypeContext::All): array
{
    $context = is_array($context) ? $context : [$context];

    $directory = __DIR__.'/../src/Telegram/Types/';
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS)
    );

    $classes = [];
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $classes[] = $file->getPathname();
        }
    }

    $types = array_map(function (string $classPath) {
        $classPath = realpath($classPath);
        $classPath = str_replace(realpath(__DIR__.'/../src/'), 'SergiX44\Nutgram', $classPath);
        $classPath = str_replace('/', '\\', $classPath);
        $classPath = str_replace('.php', '', $classPath);

        return new ReflectionClass($classPath);
    }, $classes);

    return array_values(array_filter($types, function (ReflectionClass $class) use ($context) {
        if (str_contains($class->getName(), 'SergiX44\Nutgram\Telegram\Types\Internal')) {
            return false;
        }

        if ($class->isInterface() && !in_array(TelegramTypeContext::Interface, $context, true)) {
            return false;
        }

        foreach ($context as $typeContext) {
            $matches = match ($typeContext) {
                TelegramTypeContext::All => true,
                TelegramTypeContext::NonAbstract => !$class->isAbstract(),
                TelegramTypeContext::NonInterface => !$class->isInterface(),
                TelegramTypeContext::Abstract => $class->isAbstract(),
                TelegramTypeContext::Interface => $class->isInterface(),
                TelegramTypeContext::Buildable => $class->getConstructor()?->getDeclaringClass()->getName() === $class->getName(),
                default => false,
            };

            if (!$matches) {
                return false;
            }
        }

        return true;
    }));
}
