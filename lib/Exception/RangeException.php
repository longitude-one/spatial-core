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

namespace LongitudeOne\SpatialCore\Exception;

use LongitudeOne\SpatialCore\Diagnostic\DiagnosticValueFormatter;
use LongitudeOne\SpatialCore\Enum\AxisEnum;

/**
 * RangeException.
 */
class RangeException extends \RangeException implements ExceptionInterface
{
    public const string DEFAULT_MESSAGE = 'Unknown range exception';
    public const string LATITUDE_MESSAGE = 'Latitude must be between -90 and 90';
    public const int LATITUDE_OUT_OF_RANGE = 90;
    public const string LONGITUDE_MESSAGE = 'Longitude must be between -180 and 180';
    public const int LONGITUDE_OUT_OF_RANGE = 180;
    public const string MINUTES_MESSAGE = 'Minutes must be between 0 and 59';
    public const int MINUTES_OUT_OF_RANGE = 3600;
    public const string SECONDS_MESSAGE = 'Seconds must be between 0 and 59';
    public const int SECONDS_OUT_OF_RANGE = 60;

    /**
     * Creates a range exception for the supplied value and error code.
     *
     * @param string          $value    value that falls outside the permitted range
     * @param int             $code     range error code
     * @param \Throwable|null $previous previous exception, if any
     */
    public function __construct(string $value, int $code, ?\Throwable $previous = null)
    {
        $message = \sprintf('[RangeException] %s, got "%s".', $this->setMessage($code), DiagnosticValueFormatter::format($value));

        parent::__construct($message, $code, $previous);
    }

    /**
     * Creates the range exception associated with a geographic axis.
     *
     * @param AxisEnum        $axis     geographic axis whose range was exceeded
     * @param string          $value    value that falls outside the permitted range
     * @param \Throwable|null $previous previous exception, if any
     */
    public static function forAxis(AxisEnum $axis, string $value, ?\Throwable $previous = null): self
    {
        return new self(
            $value,
            match ($axis) {
                AxisEnum::LATITUDE => self::LATITUDE_OUT_OF_RANGE,
                AxisEnum::LONGITUDE => self::LONGITUDE_OUT_OF_RANGE,
            },
            $previous,
        );
    }

    /**
     * Returns the range error message associated with an error code.
     *
     * @param int $code range error code
     */
    private function setMessage(int $code): string
    {
        return match ($code) {
            self::LATITUDE_OUT_OF_RANGE => self::LATITUDE_MESSAGE,
            self::LONGITUDE_OUT_OF_RANGE => self::LONGITUDE_MESSAGE,
            self::SECONDS_OUT_OF_RANGE => self::SECONDS_MESSAGE,
            self::MINUTES_OUT_OF_RANGE => self::MINUTES_MESSAGE,
            default => self::DEFAULT_MESSAGE,
        };
    }
}
