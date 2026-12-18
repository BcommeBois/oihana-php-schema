<?php

namespace xyz\oihana\schema\medias;

use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaSizeTrait;

/**
 * A named size of the copies of the images of a catalogue : the box a copy is made to fit.
 *
 * Its `name` (from `Thing`) is what a reader asks for (`?size=thumb`). A width alone keeps the proportions ; both
 * sides make a box, filled as `fit` says.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaSize;
 *
 * $size = new MediaSize
 * ([
 *     'name'            => 'thumb' ,
 *     MediaSize::WIDTH  => 160 ,
 *     MediaSize::HEIGHT => 160 ,
 *     MediaSize::FIT    => 'cover' ,
 * ]);
 * ```
 *
 * @see MediaCatalogue
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
class MediaSize extends StructuredValue
{
    use MediaSizeTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * How the image fills the box when both sides are given : `cover` or `contain`.
     *
     * @var string|null
     */
    public ?string $fit ;

    /**
     * The height of the box, in pixels.
     *
     * @var int|null
     */
    public ?int $height ;

    /**
     * The width of the box, in pixels.
     *
     * @var int|null
     */
    public ?int $width ;
}
