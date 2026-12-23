<?php

namespace xyz\oihana\schema\medias\traits;

use oihana\reflect\attributes\HydrateWith;

use xyz\oihana\schema\auth\Service;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaFolder;

/**
 * Provides the place of a media or a folder in its library — its catalogue, its path, the closed folder it lies in —,
 * the service that made it, and what a caller does with it.
 *
 * Its parent folder is `isPartOf`, from `Thing`.
 *
 * The companion property name constants live in
 * {@see \xyz\oihana\schema\constants\traits\medias\MediaPlaceTrait}.
 *
 * @package xyz\oihana\schema\medias\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HasMediaPlace
{
    /**
     * The path of the resource : the folders above it, from the root of its catalogue to its parent, empty at the root
     * — keys, projected arrays or hydrated folders.
     *
     * @var array<string|array<mixed>|MediaFolder>|null
     */
    #[ HydrateWith( MediaFolder::class ) ]
    public ?array $ancestors ;

    /**
     * Whether the path is cut : folders above the resource are hidden from who reads it. Absent when the path is whole.
     *
     * @var bool|null
     */
    public ?bool $ancestorsTruncated ;

    /**
     * What the caller may do with the resource, as a map of flags.
     *
     * @var array<string,bool>|null
     */
    public ?array $can ;

    /**
     * The catalogue of the resource, which holds its rules : a key, a projected array or a hydrated catalogue.
     *
     * @var string|array<mixed>|MediaCatalogue|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public null|string|array|MediaCatalogue $catalogue ;

    /**
     * The nearest closed folder the resource lies in, null when there is none — a closed folder lies in itself : a key,
     * a projected array or a hydrated folder.
     *
     * @var string|array<mixed>|MediaFolder|null
     */
    #[ HydrateWith( MediaFolder::class ) ]
    public null|string|array|MediaFolder $closedIn ;

    /**
     * The catalogue of the resource, named for a reader who may not read it : its key, its name, its labels and its
     * color. `catalogue` stays its key.
     *
     * @var array<mixed>|MediaCatalogue|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public null|array|MediaCatalogue $inCatalogue ;

    /**
     * The rules the catalogue sets on the share links of the resource, told to who may make one.
     *
     * @var array<string,mixed>|null
     */
    public ?array $linkRules ;

    /**
     * Whether the other people who manage a closed folder are told by email when a share link to the resource is made,
     * or resumed.
     *
     * @var bool|null
     */
    public ?bool $notifiesManagers ;

    /**
     * The service that made the resource, null when a person made it : a key, a projected array or a hydrated service.
     *
     * @var string|array<mixed>|Service|null
     */
    #[ HydrateWith( Service::class ) ]
    public null|string|array|Service $service ;
}
