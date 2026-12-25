<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaProperty} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $property[ MediaPropertyTrait::RESOURCE ] = 'books' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
trait MediaPropertyTrait
{
    /**
     * Who made the property.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $author ;
     * ```
     */
    const string AUTHOR = 'author' ;

    /**
     * The catalogues the media of the property are taken from.
     *
     * Related model property:
     *
     * ```php
     * public ?array $catalogues ;
     * ```
     */
    const string CATALOGUES = 'catalogues' ;

    /**
     * What is wrong with the catalogues of the property, a list of reasons.
     *
     * Related model property:
     *
     * ```php
     * public ?array $issues ;
     * ```
     */
    const string ISSUES = 'issues' ;

    /**
     * The most media the property holds : `1` for a single media, more for a list.
     *
     * Related model property:
     *
     * ```php
     * public ?int $max ;
     * ```
     */
    const string MAX = 'max' ;

    /**
     * The largest file, in bytes.
     *
     * Related model property:
     *
     * ```php
     * public ?int $maxBytes ;
     * ```
     */
    const string MAX_BYTES = 'maxBytes' ;

    /**
     * The types of file the resource takes (`image/webp`, `image/*`, `application/pdf`…).
     *
     * Related model property:
     *
     * ```php
     * public ?array $mimeTypes ;
     * ```
     */
    const string MIME_TYPES = 'mimeTypes' ;

    /**
     * The smallest height of an image, in pixels.
     *
     * Related model property:
     *
     * ```php
     * public ?int $minHeight ;
     * ```
     */
    const string MIN_HEIGHT = 'minHeight' ;

    /**
     * The smallest width of an image, in pixels.
     *
     * Related model property:
     *
     * ```php
     * public ?int $minWidth ;
     * ```
     */
    const string MIN_WIDTH = 'minWidth' ;

    /**
     * What becomes of a media the property lets go : `keep`, `trash` or `purge`.
     *
     * Related model property:
     *
     * ```php
     * public ?string $onRemove ;
     * ```
     */
    const string ON_REMOVE = 'onRemove' ;

    /**
     * What is kept of the data a photo tells of itself, a rule by data.
     *
     * Related model property:
     *
     * ```php
     * public ?array $photoData ;
     * ```
     */
    const string PHOTO_DATA = 'photoData' ;

    /**
     * Whether the property is never emptied, only replaced.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $required ;
     * ```
     */
    const string REQUIRED = 'required' ;

    /**
     * The type of resource the property belongs to.
     *
     * Related model property:
     *
     * ```php
     * public ?string $resource ;
     * ```
     */
    const string RESOURCE = 'resource' ;

    /**
     * Whether the application needs the property to work.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $system ;
     * ```
     */
    const string SYSTEM = 'system' ;
}
