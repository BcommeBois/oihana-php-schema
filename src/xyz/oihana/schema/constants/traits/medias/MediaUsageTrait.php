<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the property names of the room a resource holding media takes, as measured, carried by
 * {@see \xyz\oihana\schema\medias\traits\HasMediaUsage}.
 *
 * Shared by {@see MediaCatalogueTrait} and {@see MediaStorageTrait}, and aggregated, through them, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $catalogue[ MediaCatalogue::MEDIA_COUNT ] = 7 ;
 * $catalogue[ MediaCatalogue::TRASH_COUNT ] = 3 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaUsageTrait
{
    /**
     * The number of media whose files the resource holds, out of the trash.
     *
     * Related model property:
     *
     * ```php
     * public ?int $mediaCount ;
     * ```
     */
    const string MEDIA_COUNT = 'mediaCount' ;

    /**
     * The bytes the files of the media in the trash of the resource take : what purging its trash would free.
     *
     * Related model property:
     *
     * ```php
     * public ?int $trashBytes ;
     * ```
     */
    const string TRASH_BYTES = 'trashBytes' ;

    /**
     * The number of media in the trash of the resource.
     *
     * Related model property:
     *
     * ```php
     * public ?int $trashCount ;
     * ```
     */
    const string TRASH_COUNT = 'trashCount' ;

    /**
     * The bytes the files of the resource take, the trash included.
     *
     * Related model property:
     *
     * ```php
     * public ?int $usedBytes ;
     * ```
     */
    const string USED_BYTES = 'usedBytes' ;
}
