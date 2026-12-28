<?php

namespace xyz\oihana\schema\medias;

use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaConversionTrait;

/**
 * What a catalogue does with an image of a type : it keeps it in another one, a PNG as a WebP.
 *
 * The file received is not kept. An application offers the type `from` with those of the catalogue, when it lets choose
 * a file to send.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaConversion;
 *
 * $logo = new MediaConversion
 * ([
 *     MediaConversion::FROM     => 'image/png' ,
 *     MediaConversion::TO       => 'image/webp' ,
 *     MediaConversion::LOSSLESS => true ,
 * ]);
 *
 * $photo = new MediaConversion
 * ([
 *     MediaConversion::FROM    => 'image/jpeg' ,
 *     MediaConversion::TO      => 'image/webp' ,
 *     MediaConversion::QUALITY => 90 ,
 * ]);
 * ```
 *
 * @see MediaCatalogue
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaConversion extends StructuredValue
{
    use MediaConversionTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The type of the file received (`image/png`).
     *
     * @var string|null
     */
    public ?string $from ;

    /**
     * Whether the file kept has every point of the image received : for a logo or a drawing. A photo weighs far more this way.
     *
     * @var bool|null
     */
    public ?bool $lossless ;

    /**
     * The quality of the file kept, from 1 to 100 ; nothing when it is `lossless`.
     *
     * @var int|null
     */
    public ?int $quality ;

    /**
     * The type of the file kept (`image/webp`).
     *
     * @var string|null
     */
    public ?string $to ;
}
