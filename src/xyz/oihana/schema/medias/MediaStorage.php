<?php

namespace xyz\oihana\schema\medias;

use oihana\reflect\attributes\HydrateWith;

use org\schema\Intangible;
use org\schema\Person;

use xyz\oihana\schema\auth\traits\HasProtectedResource;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\auth\ProtectedResourceTrait;
use xyz\oihana\schema\constants\traits\medias\MediaStorageTrait;
use xyz\oihana\schema\medias\traits\HasMediaUsage;

/**
 * A storage of a media library : where the files of its catalogues are kept, by a driver.
 *
 * Its identity and its labels come from `Thing` (`name`, `alternateName`, `description`, `active`, `created`,
 * `modified`) ; its protection flags from {@see HasProtectedResource} (`color`, `protected`, `system`).
 *
 * - **Where** : `driver`, `root`, `cache` (the root of the copies). A storage reached through credentials names, in
 *   `secret`, the setting that holds them — never the credentials themselves.
 * - **Its room** : `minFreeBytes`, kept free whatever happens, and `alertFreeBytes`, under which it raises an alert ;
 *   and, as measured, `totalBytes`, `freeBytes` ; `usedBytes`, `mediaCount`, `trashCount`, `trashBytes` from
 *   {@see HasMediaUsage}.
 * - **What a caller does with it** : `writes`, the write surface (per verb, then per field — see
 *   {@see \xyz\oihana\schema\constants\Write}), the same for everyone ; `can`, what this caller may do.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaStorage;
 *
 * $storage = new MediaStorage
 * ([
 *     'name'                         => 'archive' ,
 *     'alternateName'                => [ 'en' => 'Archive disk' , 'fr' => 'Disque des archives' ] ,
 *     MediaStorage::DRIVER           => 'disk' ,
 *     MediaStorage::ROOT             => '/srv/archive/files' ,
 *     MediaStorage::CACHE            => '/srv/archive/copies' ,
 *     MediaStorage::MIN_FREE_BYTES   => 10737418240 ,
 *     MediaStorage::ALERT_FREE_BYTES => 26843545600 ,
 *     MediaStorage::SYSTEM           => true ,
 * ]);
 * ```
 *
 * @see MediaCatalogue
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
class MediaStorage extends Intangible
{
    use HasMediaUsage          ,
        HasProtectedResource   ,
        MediaStorageTrait      ,
        ProtectedResourceTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The free room, in bytes, under which the storage raises an alert.
     *
     * @var int|null
     */
    public ?int $alertFreeBytes ;

    /**
     * Who made the storage, null when a service or a command did.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $author ;

    /**
     * The root of the copies of the images of the storage.
     *
     * @var string|null
     */
    public ?string $cache ;

    /**
     * What the caller may do with the storage, as a map of flags.
     *
     * @var array<string,bool>|null
     */
    public ?array $can ;

    /**
     * The catalogues that keep their files in the storage : keys, projected arrays or hydrated catalogues.
     *
     * @var array<string|array<mixed>|MediaCatalogue>|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public ?array $catalogues ;

    /**
     * The driver that writes and reads the files of the storage (`disk`, …).
     *
     * @var string|null
     */
    public ?string $driver ;

    /**
     * The free room of the storage, in bytes, as measured.
     *
     * @var int|null
     */
    public ?int $freeBytes ;

    /**
     * The free room, in bytes, the storage always keeps : no file enters when it would leave less.
     *
     * @var int|null
     */
    public ?int $minFreeBytes ;

    /**
     * The root of the files of the storage.
     *
     * @var string|null
     */
    public ?string $root ;

    /**
     * The name of the setting that holds the credentials of the storage — never the credentials themselves.
     *
     * @var string|null
     */
    public ?string $secret ;

    /**
     * The whole room of the storage, in bytes, as measured.
     *
     * @var int|null
     */
    public ?int $totalBytes ;

    /**
     * The write surface of the storage : per HTTP verb, then per field, what a write honors. An empty map is a
     * read-only storage.
     *
     * @var array<string,mixed>|null
     */
    public ?array $writes ;
}
