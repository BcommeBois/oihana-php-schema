<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaStorage} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $storage[ MediaStorageTrait::DRIVER ] = 'disk' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
trait MediaStorageTrait
{
    /**
     * The free room, in bytes, under which the storage raises an alert.
     *
     * Related model property:
     *
     * ```php
     * public ?int $alertFreeBytes ;
     * ```
     */
    const string ALERT_FREE_BYTES = 'alertFreeBytes' ;

    /**
     * The root of the copies of the images of the storage.
     *
     * Related model property:
     *
     * ```php
     * public ?string $cache ;
     * ```
     */
    const string CACHE = 'cache' ;

    /**
     * What the caller may do with the resource, as a map of flags.
     *
     * Related model property:
     *
     * ```php
     * public ?array $can ;
     * ```
     */
    const string CAN = 'can' ;

    /**
     * The catalogues that keep their files in the storage.
     *
     * Related model property:
     *
     * ```php
     * public ?array $catalogues ;
     * ```
     */
    const string CATALOGUES = 'catalogues' ;

    /**
     * The kind of storage — the driver that writes and reads its files (`disk`, …).
     *
     * Related model property:
     *
     * ```php
     * public ?string $driver ;
     * ```
     */
    const string DRIVER = 'driver' ;

    /**
     * The free room of the storage, in bytes, as measured.
     *
     * Related model property:
     *
     * ```php
     * public ?int $freeBytes ;
     * ```
     */
    const string FREE_BYTES = 'freeBytes' ;

    /**
     * The number of media whose files the resource holds.
     *
     * Related model property:
     *
     * ```php
     * public ?int $mediaCount ;
     * ```
     */
    const string MEDIA_COUNT = 'mediaCount' ;

    /**
     * The free room, in bytes, the storage always keeps : no file enters when it would leave less.
     *
     * Related model property:
     *
     * ```php
     * public ?int $minFreeBytes ;
     * ```
     */
    const string MIN_FREE_BYTES = 'minFreeBytes' ;

    /**
     * The root of the files of the storage.
     *
     * Related model property:
     *
     * ```php
     * public ?string $root ;
     * ```
     */
    const string ROOT = 'root' ;

    /**
     * The name of the setting that holds the credentials of the storage — never the credentials themselves.
     *
     * Related model property:
     *
     * ```php
     * public ?string $secret ;
     * ```
     */
    const string SECRET = 'secret' ;

    /**
     * The whole room of the storage, in bytes, as measured.
     *
     * Related model property:
     *
     * ```php
     * public ?int $totalBytes ;
     * ```
     */
    const string TOTAL_BYTES = 'totalBytes' ;

    /**
     * The bytes the files of the resource take.
     *
     * Related model property:
     *
     * ```php
     * public ?int $usedBytes ;
     * ```
     */
    const string USED_BYTES = 'usedBytes' ;

    /**
     * The write surface of the resource : per HTTP verb, then per field, what a write honors.
     *
     * Related model property:
     *
     * ```php
     * public ?array $writes ;
     * ```
     */
    const string WRITES = 'writes' ;
}
