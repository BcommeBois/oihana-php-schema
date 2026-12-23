<?php

namespace xyz\oihana\schema\medias;

use org\schema\creativeWork\MediaObject as SchemaMediaObject;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaRecordTrait;
use xyz\oihana\schema\medias\traits\HasMediaRecord;

/**
 * A media of a media library, of any type of file : the class of a media no other class describes, and of one read in
 * part, without its type.
 *
 * Its file and its texts come from schema.org (`name`, `encodingFormat`, `contentSize`, `contentUrl`, `sha256`…) ; what
 * the library knows of it from {@see HasMediaRecord}. A media of a known type has its own class, chosen by its
 * `additionalType` :
 *
 * - {@see ImageObject}, {@see VideoObject}, {@see AudioObject}, each after the class of schema.org of the same name ;
 * - {@see DocumentObject}, and {@see PdfObject} for a PDF ;
 * - {@see ArchiveObject}.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaObject;
 *
 * $media = new MediaObject
 * ([
 *     'name'                 => 'model.step' ,
 *     'encodingFormat'       => 'model/step' ,
 *     'contentSize'          => 482113 ,
 *     MediaObject::CATALOGUE => 'posters' ,
 *     MediaObject::NATURE    => 'hosted' ,
 * ]);
 * ```
 *
 * @see HasMediaRecord
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaObject extends SchemaMediaObject
{
    use HasMediaRecord   ,
        MediaRecordTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
