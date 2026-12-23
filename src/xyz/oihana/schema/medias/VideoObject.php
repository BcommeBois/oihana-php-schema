<?php

namespace xyz\oihana\schema\medias;

use org\schema\creativeWork\medias\VideoObject as SchemaVideoObject;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaRecordTrait;
use xyz\oihana\schema\medias\traits\HasMediaRecord;

/**
 * A video of a media library.
 *
 * It is the VideoObject of schema.org, with what the library knows of a media ({@see HasMediaRecord}).
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\VideoObject;
 *
 * $media = new VideoObject
 * ([
 *     'name'                 => 'trailer.mp4' ,
 *     'encodingFormat'       => 'video/mp4' ,
 *     'contentSize'          => 20971520 ,
 *     'duration'             => 'PT1M30S' ,
 *     VideoObject::CATALOGUE => 'posters' ,
 *     VideoObject::NATURE    => 'hosted' ,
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
class VideoObject extends SchemaVideoObject
{
    use HasMediaRecord   ,
        MediaRecordTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
