<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;

/**
 * Registers a definer of super-kernel/di, which turns a container identifier into a definition.
 *
 * The definer with the higher `priority` is asked first.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Definer
{
    public function __construct(public int $priority = 0)
    {
    }
}
