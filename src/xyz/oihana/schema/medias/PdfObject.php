<?php

namespace xyz\oihana\schema\medias;

use xyz\oihana\schema\constants\Oihana;

/**
 * A PDF of a media library : a document that a browser shows.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\PdfObject;
 *
 * $media = new PdfObject
 * ([
 *     'name'                     => 'programme.pdf' ,
 *     'encodingFormat'           => 'application/pdf' ,
 *     'contentSize'              => 482113 ,
 *     PdfObject::CATALOGUE       => 'posters' ,
 *     PdfObject::NATURE          => 'hosted' ,
 *     PdfObject::NUMBER_OF_PAGES => 12 ,
 * ]);
 * ```
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class PdfObject extends DocumentObject
{
    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
