<?php

namespace xyz\oihana\schema\constants\traits\help;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\help\HelpGuideRevision} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\HelpTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $revision[ HelpGuideRevision::PUBLISHED_BY ] = '4242' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\help
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HelpGuideRevisionTrait
{
    /**
     * Other words people may search the guide with, a list for each language.
     *
     * Related model property:
     *
     * ```php
     * public null|string|DefinedTerm|array $keywords ;
     * ```
     */
    const string KEYWORDS = 'keywords' ;

    /**
     * The media its content shows, each with its key and its addresses.
     *
     * Related model property:
     *
     * ```php
     * public ?array $medias ;
     * ```
     */
    const string MEDIAS = 'medias' ;

    /**
     * Who published it : a key, a projected array or a person. Null on a draft. The date is `datePublished`.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $publishedBy ;
     * ```
     */
    const string PUBLISHED_BY = 'publishedBy' ;
}
