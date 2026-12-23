<?php

namespace xyz\oihana\schema\medias;

use xyz\oihana\schema\constants\Oihana;

/**
 * A document of a media library : a text, a spreadsheet, a presentation.
 *
 * The `DigitalDocument` of schema.org is not a media : it has neither an address nor a size for its file.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\DocumentObject;
 *
 * $media = new DocumentObject
 * ([
 *     'name'                    => 'programme.docx' ,
 *     'encodingFormat'          => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ,
 *     'contentSize'             => 48211 ,
 *     DocumentObject::CATALOGUE => 'posters' ,
 *     DocumentObject::NATURE    => 'hosted' ,
 * ]);
 * ```
 *
 * @see PdfObject
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class DocumentObject extends MediaObject
{
    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
