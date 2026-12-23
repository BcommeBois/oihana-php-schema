<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the property names of the place of a media or a folder in its library, carried by
 * {@see \xyz\oihana\schema\medias\traits\HasMediaPlace}.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $folder[ MediaFolder::CATALOGUE ] = 'posters' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaPlaceTrait
{
    /**
     * The path of the resource : the folders above it, from the root of its catalogue to its parent, empty at the root
     * — keys, projected arrays or hydrated folders.
     *
     * Related model property:
     *
     * ```php
     * public ?array $ancestors ;
     * ```
     */
    const string ANCESTORS = 'ancestors' ;

    /**
     * Whether the path is cut : folders above the resource are hidden from who reads it. Absent when the path is whole.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $ancestorsTruncated ;
     * ```
     */
    const string ANCESTORS_TRUNCATED = 'ancestorsTruncated' ;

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
     * The catalogue of the resource, which holds its rules : a key, a projected array or a hydrated catalogue.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaCatalogue $catalogue ;
     * ```
     */
    const string CATALOGUE = 'catalogue' ;

    /**
     * The nearest closed folder the resource lies in, null when there is none — a closed folder lies in itself : a key,
     * a projected array or a hydrated folder.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaFolder $closedIn ;
     * ```
     */
    const string CLOSED_IN = 'closedIn' ;

    /**
     * The catalogue of the resource, named for a reader who may not read it : its key, its name, its labels and its
     * color. `catalogue` stays its key.
     *
     * Related model property:
     *
     * ```php
     * public null|array|MediaCatalogue $inCatalogue ;
     * ```
     */
    const string IN_CATALOGUE = 'inCatalogue' ;

    /**
     * The rules the catalogue sets on the share links of the resource, told to who may make one.
     *
     * Related model property:
     *
     * ```php
     * public ?array $linkRules ;
     * ```
     */
    const string LINK_RULES = 'linkRules' ;

    /**
     * Whether the other people who manage a closed folder are told by email when a share link to the resource is made,
     * or resumed.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $notifiesManagers ;
     * ```
     */
    const string NOTIFIES_MANAGERS = 'notifiesManagers' ;

    /**
     * The service that made the resource, null when a person made it : a key, a projected array or a hydrated service.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Service $service ;
     * ```
     */
    const string SERVICE = 'service' ;
}
