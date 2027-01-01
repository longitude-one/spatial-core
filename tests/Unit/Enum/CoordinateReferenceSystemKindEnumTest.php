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

use LongitudeOne\SpatialCore\Enum\CoordinateReferenceSystemKindEnum;
use PHPUnit\Framework\TestCase;

/**
 * Describes the coordinate reference systems available to spatial values.
 *
 * @internal
 *
 * @coversNothing
 */
final class CoordinateReferenceSystemKindEnumTest extends TestCase
{
    /**
     * Preserve the public backing values and declaration order.
     */
    public function testBackingValues(): void
    {
        self::assertSame([['GEOCENTRIC', 'GEOCENTRIC'], ['GEOGRAPHIC', 'GEOGRAPHIC'], ['PROJECTED', 'PROJECTED']], array_map(
            static fn (CoordinateReferenceSystemKindEnum $case): array => [$case->name, $case->value],
            CoordinateReferenceSystemKindEnum::cases(),
        ));
    }
}
