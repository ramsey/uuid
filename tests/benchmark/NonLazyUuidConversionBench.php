<?php

/**
 * This file is part of the ramsey/uuid library
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @copyright Copyright (c) Ben Ramsey <ben@benramsey.com>
 * @license http://opensource.org/licenses/MIT MIT
 */

declare(strict_types=1);

namespace Ramsey\Uuid\Benchmark;

use Ramsey\Uuid\UuidFactory;
use Ramsey\Uuid\UuidInterface;

final class NonLazyUuidConversionBench
{
    private const UUID_BYTES = [
        "\x1e\x94\x42\x33\x98\x10\x41\x38\x96\x22\x56\xe1\xf9\x0c\x56\xed",
    ];

    private UuidInterface $uuid;
    private UuidFactory $factory;

    public function __construct()
    {
        $this->factory = new UuidFactory();

        $this->uuid = $this->factory->fromBytes(self::UUID_BYTES[0]);
    }

    public function benchDecodeCompactUuid(): void
    {
        $this->factory->fromString('1e94423398104138962256e1f90c56ed')->toString();
    }

    public function benchDecodeCanonicalUuid(): void
    {
        $this->factory->fromString('1e944233-9810-4138-9622-56e1f90c56ed')->toString();
    }

    public function benchStringConversionOfUuid(): void
    {
        $this->uuid->toString();
    }
}
