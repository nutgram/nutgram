<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Telegram\Types\Internal\UnionResolvers;

use Attribute;
use ReflectionType;
use RuntimeException;
use SergiX44\Hydrator\Annotation\UnionResolver;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichText\RichText;

#[Attribute(Attribute::TARGET_PROPERTY)]
class RichTextUnionResolver extends UnionResolver
{
    public function resolveValue(string $propertyName, array $propertyTypes, mixed $value, array $data): ReflectionType
    {
        $valueType = match (true) {
            is_string($value) => 'string',
            is_array($value) && array_is_list($value) => 'array',
            is_array($value), is_object($value) => RichText::class,
            default => 'null',
        };

        foreach ($propertyTypes as $t) {
            if ($t->getName() === $valueType) {
                return $t;
            }
        }

        throw new RuntimeException('Unable to resolve '.$propertyName);
    }
}
