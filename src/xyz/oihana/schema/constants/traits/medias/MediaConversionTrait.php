<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaConversion} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $conversion[ MediaConversionTrait::FROM ] = 'image/png' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaConversionTrait
{
    /**
     * The type of the file received.
     *
     * Related model property:
     *
     * ```php
     * public ?string $from ;
     * ```
     */
    const string FROM = 'from' ;

    /**
     * Whether the file kept has every point of the image received.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $lossless ;
     * ```
     */
    const string LOSSLESS = 'lossless' ;

    /**
     * The quality of the file kept, from 1 to 100.
     *
     * Related model property:
     *
     * ```php
     * public ?int $quality ;
     * ```
     */
    const string QUALITY = 'quality' ;

    /**
     * The type of the file kept.
     *
     * Related model property:
     *
     * ```php
     * public ?string $to ;
     * ```
     */
    const string TO = 'to' ;
}
