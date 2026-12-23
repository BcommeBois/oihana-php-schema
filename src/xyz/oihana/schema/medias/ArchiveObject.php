<?php

namespace xyz\oihana\schema\medias;

use xyz\oihana\schema\constants\Oihana;

/**
 * An archive of a media library : a file that holds others (`zip`, `tar`…).
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\ArchiveObject;
 *
 * $media = new ArchiveObject
 * ([
 *     'name'                   => 'posters.zip' ,
 *     'encodingFormat'         => 'application/zip' ,
 *     'contentSize'            => 20971520 ,
 *     ArchiveObject::CATALOGUE => 'posters' ,
 *     ArchiveObject::NATURE    => 'hosted' ,
 * ]);
 * ```
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class ArchiveObject extends MediaObject
{
    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
