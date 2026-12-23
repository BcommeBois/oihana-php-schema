<?php

namespace xyz\oihana\schema\medias;

use org\schema\creativeWork\medias\ImageObject as SchemaImageObject;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaRecordTrait;
use xyz\oihana\schema\medias\traits\HasMediaRecord;

/**
 * An image of a media library.
 *
 * It is the ImageObject of schema.org, with what the library knows of a media ({@see HasMediaRecord}).
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\ImageObject;
 *
 * $media = new ImageObject
 * ([
 *     'name'                 => 'poster.jpg' ,
 *     'encodingFormat'       => 'image/jpeg' ,
 *     'contentSize'          => 482113 ,
 *     'width'                => 1200 ,
 *     'height'               => 800 ,
 *     ImageObject::CATALOGUE => 'posters' ,
 *     ImageObject::NATURE    => 'hosted' ,
 * ]);
 * ```
 *
 * @see MediaObject
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class ImageObject extends SchemaImageObject
{
    use HasMediaRecord   ,
        MediaRecordTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
