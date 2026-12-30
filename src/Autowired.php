<?php

declare(strict_types=1);

namespace SuperKernel\Attribute;

use Attribute;
use InvalidArgumentException;

use function class_exists;
use function interface_exists;
use function sprintf;

/**
 * Marks a property that super-kernel/di injects after the constructor returns, with the container entry of the given
 * identifier or, without one, of the property's type; the value is a lazy reference when a proxy class is available.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final readonly class Autowired
{
    /**
     * @param class-string|null $identifier
     *
     * @throws InvalidArgumentException When the identifier is not an existing class or interface
     */
    public function __construct(public ?string $identifier = null)
    {
        if (null !== $identifier && !class_exists($identifier) && !interface_exists($identifier)) {
            throw new InvalidArgumentException(sprintf('Injectable identifier %s does not exist.', $identifier));
        }
    }
}
