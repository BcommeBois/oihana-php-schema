<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaResourceType} schema entity.
 *
 * Its key (`_key`) and its `alternateName` come from `Thing`. Aggregated, through
 * {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $type[ MediaResourceTypeTrait::PATH ] = '/books' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaResourceTypeTrait
{
    /**
     * The properties the resources of the type show, and whether each holds a list.
     *
     * Related model property:
     *
     * ```php
     * public ?array $fields ;
     * ```
     */
    const string FIELDS = 'fields' ;

    /**
     * The path of the resources of the type in the API.
     *
     * Related model property:
     *
     * ```php
     * public ?string $path ;
     * ```
     */
    const string PATH = 'path' ;
}
