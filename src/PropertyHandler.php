<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;
use InvalidArgumentException;

use function str_contains;

/**
 * Registers a handler of super-kernel/di for properties marked with the Attribute class `attribute`. Repeat it to
 * handle several Attributes.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final readonly class PropertyHandler
{
    /**
     * @param class-string $attribute
     *
     * @throws InvalidArgumentException When the Attribute class name is empty or contains a NUL byte
     */
    public function __construct(public string $attribute)
    {
        if ('' === $attribute || str_contains($attribute, "\0")) {
            throw new InvalidArgumentException('PropertyHandler attribute must be non-empty and contain no NUL bytes.');
        }
    }
}
