<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaSize} schema entity.
 *
 * Its `name` comes from `Thing`. Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into
 * the global {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $size[ MediaSizeTrait::WIDTH ] = 640 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
trait MediaSizeTrait
{
    /**
     * How the image fills the box when both sides are given : `cover` (crops to fill it) or `contain` (fits
     * inside it).
     *
     * Related model property:
     *
     * ```php
     * public ?string $fit ;
     * ```
     */
    const string FIT = 'fit' ;

    /**
     * The height of the box, in pixels.
     *
     * Related model property:
     *
     * ```php
     * public ?int $height ;
     * ```
     */
    const string HEIGHT = 'height' ;

    /**
     * The width of the box, in pixels.
     *
     * Related model property:
     *
     * ```php
     * public ?int $width ;
     * ```
     */
    const string WIDTH = 'width' ;
}
