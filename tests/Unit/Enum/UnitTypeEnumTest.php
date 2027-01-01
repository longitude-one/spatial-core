<?php

/*
 * This file is part of the LongitudeOne Spatial project.
 *
 * Copyright (c) 2026-2027 Alexandre Tranchant <alexandre.tranchant@gmail.com>
 *
 * See LICENSE for copyright and license information.
 *
 */

declare(strict_types=1);

namespace LongitudeOne\SpatialCore\Tests\Unit\Enum;

use LongitudeOne\SpatialCore\Enum\UnitTypeEnum;
use PHPUnit\Framework\TestCase;

/**
 * Describes the units used by a spatial reference system.
 *
 * @internal
 *
 * @coversNothing
 */
final class UnitTypeEnumTest extends TestCase
{
    /**
     * Preserve the public backing values and declaration order.
     */
    public function testBackingValues(): void
    {
        self::assertSame([['ANGULAR', 'ANGULAR'], ['LINEAR', 'LINEAR']], array_map(
            static fn (UnitTypeEnum $case): array => [$case->name, $case->value],
            UnitTypeEnum::cases(),
        ));
    }
}
