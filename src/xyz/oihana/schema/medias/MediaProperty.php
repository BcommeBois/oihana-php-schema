<?php

namespace xyz\oihana\schema\medias;

use oihana\reflect\attributes\HydrateWith;

use org\schema\Intangible;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaPropertyTrait;

/**
 * A property of a type of resource that holds media : the photos of a book, the cover of an album, the documents of
 * a place.
 *
 * Its `name` (from `Thing`) and its `resource` make its key (`books.photos`) ; its `alternateName` and its
 * `description` label it, one text by language ; `active` comes from `Thing` too.
 *
 * - **How many** : `max`, `1` for a single media, more for a list.
 * - **From where** : `catalogues`, the catalogues its media are taken from — keys, projected arrays or hydrated
 *   {@see MediaCatalogue}.
 * - **What it takes** : `mimeTypes`, `maxBytes`, `minWidth`, `minHeight`, `photoData` — never more than its
 *   catalogues allow.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaProperty;
 *
 * $property = new MediaProperty
 * ([
 *     'name'                    => 'photos' ,
 *     'alternateName'           => [ 'en' => 'Photos' , 'fr' => 'Photos' ] ,
 *     MediaProperty::RESOURCE   => 'books' ,
 *     MediaProperty::CATALOGUES => [ 'posters' ] ,
 *     MediaProperty::MAX        => 12 ,
 *     MediaProperty::MIN_WIDTH  => 800 ,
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
class MediaProperty extends Intangible
{
    use MediaPropertyTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The catalogues the media of the property are taken from : keys, projected arrays or hydrated catalogues.
     *
     * @var array<string|array<mixed>|MediaCatalogue>|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public ?array $catalogues ;

    /**
     * The most media the property holds : `1` for a single media, more for a list.
     *
     * @var int|null
     */
    public ?int $max ;

    /**
     * The largest file, in bytes.
     *
     * @var int|null
     */
    public ?int $maxBytes ;

    /**
     * The types of file the property takes.
     *
     * @var array<string>|null
     */
    public ?array $mimeTypes ;

    /**
     * The smallest height of an image, in pixels.
     *
     * @var int|null
     */
    public ?int $minHeight ;

    /**
     * The smallest width of an image, in pixels.
     *
     * @var int|null
     */
    public ?int $minWidth ;

    /**
     * What is kept of the data a photo tells of itself, a rule by data.
     *
     * @var array<string,string>|null
     */
    public ?array $photoData ;

    /**
     * The type of resource the property belongs to.
     *
     * @var string|null
     */
    public ?string $resource ;
}
