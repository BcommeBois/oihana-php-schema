<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaCapture} schema entity.
 *
 * Its `additionalType` comes from `Thing`. Aggregated, through
 * {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $capture[ MediaCaptureTrait::MAX_DURATION ] = 60 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
trait MediaCaptureTrait
{
    /**
     * The longest recording, in seconds.
     *
     * Related model property:
     *
     * ```php
     * public ?int $maxDuration ;
     * ```
     */
    const string MAX_DURATION = 'maxDuration' ;
}
