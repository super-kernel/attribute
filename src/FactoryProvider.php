<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;
use InvalidArgumentException;

use function str_contains;

/**
 * Registers the annotated class as the factory of a container entry: super-kernel/di calls its `__invoke()` to create
 * the entry for `className`. Repeat it to create several entries.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final readonly class FactoryProvider
{
    /**
     * @param class-string $className
     *
     * @throws InvalidArgumentException When the class name is empty or contains a NUL byte
     */
    public function __construct(public string $className)
    {
        if ('' === $className || str_contains($className, "\0")) {
            throw new InvalidArgumentException('FactoryProvider className must be non-empty and contain no NUL bytes.');
        }
    }
}
