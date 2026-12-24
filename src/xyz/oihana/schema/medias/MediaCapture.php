<?php

namespace xyz\oihana\schema\medias;

use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaCaptureTrait;

/**
 * A way to make a media on the spot that an application offers in a catalogue : a voice, a film, a photo.
 *
 * Its `additionalType` (from `Thing`) says which one. It says what to show, never what is taken : the types of file and
 * their weight stay those of the catalogue.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\medias\MediaCapture;
 *
 * $capture = new MediaCapture
 * ([
 *     Schema::ADDITIONAL_TYPE    => 'video' ,
 *     MediaCapture::MAX_DURATION => 60 ,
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
class MediaCapture extends StructuredValue
{
    use MediaCaptureTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The longest recording, in seconds ; nothing for a photo.
     *
     * @var int|null
     */
    public ?int $maxDuration ;
}
