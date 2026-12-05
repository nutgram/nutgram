<?php

namespace SergiX44\Nutgram\Support;

use Closure;

/**
 * Forwards the next method call to a handler, allowing fluent
 * higher-order syntax such as $object->not->method().
 *
 * @template-covariant TTarget of object
 * @mixin TTarget
 */
final readonly class HigherOrderProxy
{
    /**
     * @param Closure(string, array): TTarget $handler receives the method name and its arguments
     */
    public function __construct(private Closure $handler)
    {
    }

    public function __call(string $method, array $arguments): mixed
    {
        return ($this->handler)($method, $arguments);
    }
}
