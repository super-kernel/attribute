<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;
use InvalidArgumentException;

use function str_contains;

/**
 * Declares a configuration source for super-kernel/config on a class, or a named item on a method of a source.
 *
 * `className` names the contract the source serves, inferred from its most specific interface when omitted;
 * `default` makes a named item the default one.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
final readonly class Configuration
{
    /**
     * @param class-string|null $className
     *
     * @throws InvalidArgumentException When the class name is empty or contains a NUL byte
     */
    public function __construct(public ?string $className = null, public bool $default = false)
    {
        if (null !== $className && ('' === $className || str_contains($className, "\0"))) {
            throw new InvalidArgumentException(
                'Configuration className must be non-empty and contain no NUL bytes when provided.',
            );
        }
    }
}
