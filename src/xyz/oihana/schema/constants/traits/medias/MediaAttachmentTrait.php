<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaAttachment} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $attachment[ MediaAttachment::PROPERTY ] = 'photos' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaAttachmentTrait
{
    /**
     * Who linked the media to the resource, null when a source did.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $author ;
     * ```
     */
    const string AUTHOR = 'author' ;

    /**
     * The media linked, as a reader reads it : a key, a projected array or a hydrated media, whatever its class.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|SchemaMediaObject $media ;
     * ```
     */
    const string MEDIA = 'media' ;

    /**
     * Who set the link : a person by hand (`manual`), or the name of a source.
     *
     * Related model property:
     *
     * ```php
     * public ?string $origin ;
     * ```
     */
    const string ORIGIN = 'origin' ;

    /**
     * Whether the file was sent for this resource, rather than chosen among those of the library.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $own ;
     * ```
     */
    const string OWN = 'own' ;

    /**
     * The place of the media in the property, from 0.
     *
     * Related model property:
     *
     * ```php
     * public ?int $position ;
     * ```
     */
    const string POSITION = 'position' ;

    /**
     * The name of the property of the resource the media is linked to (`photos`, `cover`…).
     *
     * Related model property:
     *
     * ```php
     * public ?string $property ;
     * ```
     */
    const string PROPERTY = 'property' ;

    /**
     * Why the property no longer takes the media, a list of reasons.
     *
     * Related model property:
     *
     * ```php
     * public ?array $reasons ;
     * ```
     */
    const string REASONS = 'reasons' ;

    /**
     * The resource the media is linked to, as a reader reads it.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Thing $resource ;
     * ```
     */
    const string RESOURCE = 'resource' ;

    /**
     * The type of the resource, with its label and its path.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaResourceType $resourceType ;
     * ```
     */
    const string RESOURCE_TYPE = 'resourceType' ;
}
