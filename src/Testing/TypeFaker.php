<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Testing;

use BackedEnum;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use ReflectionProperty;
use ReflectionUnionType;
use RuntimeException;
use SergiX44\Hydrator\Annotation\ArrayType;
use SergiX44\Hydrator\Annotation\UnionResolver;
use SergiX44\Hydrator\Hydrator;
use SergiX44\Nutgram\Nutgram;
use Throwable;
use function SergiX44\Nutgram\Support\getSafeReflectionTypeName;

class TypeFaker
{
    private Hydrator $hydrator;
    private array $resolveStack = [];

    public function __construct(Nutgram $bot)
    {
        $this->hydrator = new Hydrator($bot->getContainer());
    }

    /**
     * @template T of class-string|string
     * @param T $type
     * @return T|object|scalar|array|null
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws ReflectionException
     */
    public function fakeInstanceOf(string $type, array $partial = []): mixed
    {
        try {
            if (class_exists($type) || interface_exists($type)) {
                $data = $this->fakeDataFor($type, $partial);
                return $this->hydrator->hydrate($type, $data);
            }

            return self::randomScalarOf($type);
        } finally {
            $this->resolveStack = [];
        }
    }

    /**
     *
     * @param class-string $class
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws ReflectionException
     */
    private function fakeDataFor(
        string $class,
        array $additional = [],
    ): array {
        $this->resolveStack[] = $class;
        try {
            $reflectionClass = $this->getReflectionClass($class, $additional);

            $data = [];
            $dummyInstance = $reflectionClass->newInstanceWithoutConstructor();
            foreach ($reflectionClass->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
                $userDefined = $additional[$property->name] ?? [];

                // if specified by the user
                if (!is_array($userDefined)) {
                    $data[$property->name] = $additional[$property->name];
                    continue;
                }

                $isNullable = $property->getType()?->allowsNull() ?? false;

                if ($isNullable && !isset($additional[$property->name])) {
                    $data[$property->name] = null;
                    continue;
                }

                // if is not nullable, but the property is already initialized, take the value
                if (!$isNullable && $property->isInitialized($dummyInstance)) {
                    $value = $property->getValue($dummyInstance);
                    $data[$property->name] = $value instanceof BackedEnum ? $value->value : $value;
                    continue;
                }

                if ($property->getType() instanceof ReflectionUnionType) {
                    $typeName = $this->resolveUnionType($property, $userDefined, $additional);
                } else {
                    $typeName = getSafeReflectionTypeName($property->getType());
                }

                // if is a class, try to resolve it
                if ($this->shouldInstantiate($typeName, $isNullable, !empty($userDefined))) {
                    $reflectionClass = $this->getReflectionClass($typeName, $additional[$property->name] ?? []);
                    $data[$property->name] = $this->fakeDataFor(
                        $reflectionClass->getName(),
                        $additional[$property->name] ?? [],
                    );
                    continue;
                }

                $attributes = $property->getAttributes(ArrayType::class);
                /** @var ArrayType|null $arrayType */
                $arrayType = array_shift($attributes)?->newInstance();
                if ($typeName === 'array' && $arrayType !== null && $this->shouldInstantiate(
                    $arrayType->class,
                    $isNullable,
                    !empty($userDefined)
                )) {
                    $data[$property->name] = $this->fakeArray($arrayType, $userDefined);
                    continue;
                }

                // if is an enum, set the first case
                if (is_subclass_of($typeName, BackedEnum::class)) {
                    $cases = $typeName::cases();
                    $data[$property->name] = array_shift($cases)?->value;
                    continue;
                }

                $data[$property->name] = self::randomScalarOf($typeName);
            }

            return $data;
        } finally {
            array_pop($this->resolveStack);
        }
    }


    protected function shouldInstantiate(string $class, bool $isNullable, bool $defined = false): bool
    {
        if (!class_exists($class) && !interface_exists($class)) {
            return false;
        }

        if (enum_exists($class)) {
            return false;
        }

        if (interface_exists($class) && $this->hydrator->getConcreteResolverFor($class) === null) {
            return false;
        }

        if (!in_array($class, $this->resolveStack, true) || !$isNullable || $defined) {
            return true;
        }

        return false;
    }


    protected function wrap(mixed $what, int $layer = 0): array
    {
        if ($layer > 1) {
            return [$this->wrap($what, --$layer)];
        }

        return [$what];
    }

    public static function randomScalarOf(string $type): string|int|bool|array|null|float
    {
        return match ($type) {
            'int' => self::randomInt(),
            'string' => self::randomString(),
            'bool' => self::randomInt(0, 1) === 1,
            'float' => self::randomFloat(),
            'array' => [], // fallback
            default => null
        };
    }

    public static function randomString(int $length = 8): string
    {
        static $x = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        return substr(str_shuffle(str_repeat(
            $x,
            (int)ceil($length / strlen($x))
        )), 1, $length);
    }

    public static function randomInt(int $min = 0, ?int $max = null): int
    {
        return mt_rand($min, $max ?? mt_getrandmax());
    }

    public static function randomFloat(): float
    {
        return abs(1.0 - ((float)self::randomInt() / (float)self::randomInt()));
    }

    /**
     * @throws ReflectionException
     */
    private function getReflectionClass(string $class, array $context = []): ReflectionClass
    {
        $reflectionClass = new ReflectionClass($class);

        if (!$reflectionClass->isAbstract() && !$reflectionClass->isInterface()) {
            return $reflectionClass;
        }

        $concreteResolver = $this->hydrator->getConcreteResolverFor($reflectionClass->getName());
        if ($concreteResolver !== null) {
            try {
                return new ReflectionClass($concreteResolver->concreteFor($context, $context));
            } catch (Throwable) {
                $concretes = $concreteResolver->getConcretes();
                if (!empty($concretes)) {
                    return new ReflectionClass(array_shift($concretes));
                }
            }
        }

        throw new RuntimeException('Unable to resolve abstract class '.$class);
    }

    /**
     * @param array<mixed>         $userDefined the property's user-defined value, or [] when none is given
     * @param array<string, mixed> $additional  the user-defined data of the object the property belongs to
     */
    private function resolveUnionType(ReflectionProperty $property, array $userDefined, array $additional): string
    {
        /** @var ReflectionUnionType $propertyType */
        $propertyType = $property->getType();
        $propertyTypes = $propertyType->getTypes();

        $attributes = $property->getAttributes(UnionResolver::class, ReflectionAttribute::IS_INSTANCEOF);
        /** @var ?UnionResolver $unionResolver */
        $unionResolver = array_shift($attributes)?->newInstance();

        if ($unionResolver === null) {
            return $propertyTypes[0]->getName();
        }

        try {
            $resolvedType = $unionResolver->resolveValue(
                propertyName: $property->name,
                propertyTypes: array_filter($propertyTypes, fn (
                    \ReflectionNamedType|\ReflectionIntersectionType $type
                ): bool => $type instanceof ReflectionNamedType),
                value: $userDefined,
                data: $additional,
            );

            $resolvedName = getSafeReflectionTypeName($resolvedType);

            if ($resolvedName === null) {
                throw new RuntimeException('Unable to resolve union type');
            }

            return $resolvedName;
        } catch (Throwable) {
            return $propertyTypes[0]->getName();
        }
    }

    /**
     * @param array<string, mixed> $userDefined
     */
    private function fakeArray(ArrayType $arrayType, array $userDefined = [], int $depth = 1): array
    {
        // End automatically generated recursive arrays, while preserving explicit nested data.
        if (empty($userDefined) && in_array($arrayType->class, $this->resolveStack, true)) {
            return [];
        }

        $wrapped = [];
        foreach ($userDefined as $layer) {
            if ($depth < $arrayType->depth) {
                $wrapped[] = $this->fakeArray($arrayType, $layer, $depth + 1);
            } else {
                $wrapped[] = $this->fakeDataFor($arrayType->class, $layer);
            }
        }

        if (empty($wrapped)) {
            $wrapped = $this->wrap(
                $this->fakeDataFor($arrayType->class, $userDefined),
                $arrayType->depth
            );
        }

        return $wrapped;
    }
}
