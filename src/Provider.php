<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;
use InvalidArgumentException;

use function str_contains;

/**
 * Registers the annotated class as the implementation that super-kernel/di creates for the container entry
 * `className`, or as a class created by DI when `className` names the class itself.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Provider
{
    /**
     * @param class-string $className
     *
     * @throws InvalidArgumentException When the class name is empty or contains a NUL byte
     */
    public function __construct(public string $className)
    {
        if ('' === $className || str_contains($className, "\0")) {
            throw new InvalidArgumentException('Provider className must be non-empty and contain no NUL bytes.');
        }
    }
}
