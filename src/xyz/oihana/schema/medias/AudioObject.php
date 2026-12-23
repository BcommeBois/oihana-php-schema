<?php

namespace xyz\oihana\schema\medias;

use org\schema\creativeWork\medias\AudioObject as SchemaAudioObject;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaRecordTrait;
use xyz\oihana\schema\medias\traits\HasMediaRecord;

/**
 * A sound of a media library.
 *
 * It is the AudioObject of schema.org, with what the library knows of a media ({@see HasMediaRecord}).
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\AudioObject;
 *
 * $media = new AudioObject
 * ([
 *     'name'                 => 'interview.mp3' ,
 *     'encodingFormat'       => 'audio/mpeg' ,
 *     'contentSize'          => 5242880 ,
 *     'duration'             => 192.4 ,
 *     AudioObject::CATALOGUE => 'posters' ,
 *     AudioObject::NATURE    => 'hosted' ,
 *     AudioObject::PEAKS     => [ 0.06 , 0.11 , 0.42 , 1 , 0.38 ] ,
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
class AudioObject extends SchemaAudioObject
{
    use HasMediaRecord   ,
        MediaRecordTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
