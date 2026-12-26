<?php

namespace xyz\oihana\schema\medias;

use oihana\reflect\attributes\HydrateWith;

use org\schema\creativeWork\MediaObject as SchemaMediaObject;
use org\schema\Intangible;
use org\schema\Person;
use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaAttachmentTrait;

/**
 * The link between a resource and a media : this photo is the second one of the `photos` of this book.
 *
 * It is an edge, from the resource (`_from`) to the media (`_to`). Its `additionalType` is the type of the
 * **resource**, not of the media.
 *
 * Read from the media, it tells where the media is used : `resource` and `resourceType`. Read from its property, it may
 * tell why the property no longer takes the media : `reasons`. None of the three is stored.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaAttachment;
 *
 * $attachment = new MediaAttachment
 * ([
 *     '_from'                   => 'books/100042' ,
 *     '_to'                     => 'medias/100055' ,
 *     'additionalType'          => 'books' ,
 *     MediaAttachment::PROPERTY => 'photos' ,
 *     MediaAttachment::POSITION => 1 ,
 *     MediaAttachment::ORIGIN   => 'manual' ,
 * ]);
 * ```
 *
 * @see MediaProperty
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaAttachment extends Intangible
{
    use MediaAttachmentTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * Who linked the media to the resource, null when a source did.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $author ;

    /**
     * The media linked, as a reader reads it : a key, a projected array or a hydrated media, whatever its class.
     *
     * @var string|array<mixed>|SchemaMediaObject|null
     */
    public null|string|array|SchemaMediaObject $media ;

    /**
     * Who set the link : a person by hand (`manual`), or the name of a source.
     *
     * @var string|null
     */
    public ?string $origin ;

    /**
     * Whether the file was sent for this resource, true, or chosen among those of the library, false. Only a file sent for
     * its resource may leave the library with it ({@see MediaProperty::$onRemove}).
     *
     * @var bool|null
     */
    public ?bool $own ;

    /**
     * The place of the media in the property, from 0.
     *
     * @var int|null
     */
    public ?int $position ;

    /**
     * The name of the property of the resource the media is linked to (`photos`, `cover`…).
     *
     * @var string|null
     */
    public ?string $property ;

    /**
     * Why the property no longer takes the media, a list of reasons (`maxBytes`, `mimeType`…). It is computed when the link
     * is read, never stored.
     *
     * @var array<string>|null
     */
    public ?array $reasons ;

    /**
     * The resource the media is linked to, as a reader reads it : a key, a projected array or a hydrated thing, whatever
     * its class. The link itself keeps it in `_from`.
     *
     * @var string|array<mixed>|Thing|null
     */
    public null|string|array|Thing $resource ;

    /**
     * The type of the resource, with its label and its path : a key, a projected array or a hydrated type. The link itself
     * keeps its key in `additionalType`.
     *
     * @var string|array<mixed>|MediaResourceType|null
     */
    #[ HydrateWith( MediaResourceType::class ) ]
    public null|string|array|MediaResourceType $resourceType ;
}
