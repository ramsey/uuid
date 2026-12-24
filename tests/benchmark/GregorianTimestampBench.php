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

use Ramsey\Uuid\Rfc4122\FieldsInterface;
use Ramsey\Uuid\Uuid;

final class GregorianTimestampBench
{
    public function benchVersion1Timestamp(): void
    {
        /** @var FieldsInterface $fields */
        $fields = Uuid::fromString('89abcdef-4567-1023-8000-000000000000')->getFields();
        $fields->getTimestamp();
    }

    public function benchVersion6Timestamp(): void
    {
        /** @var FieldsInterface $fields */
        $fields = Uuid::fromString('02345678-9abc-6def-8000-000000000000')->getFields();
        $fields->getTimestamp();
    }
}
