<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;

/**
 * Registers the annotated class as an event listener of super-kernel/event-dispatcher.
 *
 * Listeners with a higher `priority` run first.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Listener
{
    public function __construct(public int $priority = 0)
    {
    }
}
