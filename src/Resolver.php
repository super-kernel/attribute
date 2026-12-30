<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;

/**
 * Registers a resolver of super-kernel/di, which turns a definition into a value.
 *
 * The resolver with the higher `priority` is asked first.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Resolver
{
    public function __construct(public int $priority = 0)
    {
    }
}
