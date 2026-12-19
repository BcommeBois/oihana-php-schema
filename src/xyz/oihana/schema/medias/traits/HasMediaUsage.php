<?php

namespace xyz\oihana\schema\medias\traits;

/**
 * Provides the room a resource holding media takes, as measured : a catalogue, a storage.
 *
 * The four values are read together, never stored : the media and their bytes, out of the trash for the count, the
 * trash included for the bytes, and the trash itself.
 *
 * ```php
 * $catalogue->mediaCount = 7 ;        // what a listing of the catalogue shows
 * $catalogue->trashCount = 3 ;        // what its trash shows
 * $catalogue->usedBytes  = 31457280 ; // the ten files, until the trash is purged
 * $catalogue->trashBytes = 9437184 ;  // what purging the trash would free
 * ```
 *
 * The companion property name constants live in
 * {@see \xyz\oihana\schema\constants\traits\medias\MediaUsageTrait}.
 *
 * @package xyz\oihana\schema\medias\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HasMediaUsage
{
    /**
     * The number of media whose files the resource holds, out of the trash : those a listing shows.
     *
     * @var int|null
     */
    public ?int $mediaCount ;

    /**
     * The bytes the files of the media in the trash take : what purging the trash would free.
     *
     * @var int|null
     */
    public ?int $trashBytes ;

    /**
     * The number of media in the trash.
     *
     * @var int|null
     */
    public ?int $trashCount ;

    /**
     * The bytes the files of the resource take, the trash included : the room they hold until they are purged.
     *
     * @var int|null
     */
    public ?int $usedBytes ;
}
