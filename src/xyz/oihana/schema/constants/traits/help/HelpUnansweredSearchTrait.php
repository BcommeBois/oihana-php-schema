<?php

namespace xyz\oihana\schema\constants\traits\help;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\help\HelpUnansweredSearch} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\HelpTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $search[ HelpUnansweredSearch::COUNT ] = 12 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\help
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HelpUnansweredSearchTrait
{
    /**
     * How many times these words were searched.
     *
     * Related model property:
     *
     * ```php
     * public ?int $count ;
     * ```
     */
    const string COUNT = 'count' ;

    /**
     * When the search is forgotten, unless it is made again.
     *
     * Related model property:
     *
     * ```php
     * public ?string $expiresAt ;
     * ```
     */
    const string EXPIRES_AT = 'expiresAt' ;

    /**
     * The day of the last search, without the time.
     *
     * Related model property:
     *
     * ```php
     * public ?string $lastSearched ;
     * ```
     */
    const string LAST_SEARCHED = 'lastSearched' ;

    /**
     * The words searched.
     *
     * Related model property:
     *
     * ```php
     * public ?string $search ;
     * ```
     */
    const string SEARCH = 'search' ;
}
