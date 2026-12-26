<?php

namespace xyz\oihana\schema\medias;

use oihana\reflect\attributes\HydrateWith;

use org\schema\Intangible;
use org\schema\Person;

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
 * - **What it lets go** : `onRemove`, what becomes of a media when its link is removed ; `required`, whether the property
 *   is never emptied.
 * - **Who may remove it** : `system`, a property the application needs.
 * - **Whether it is shown** : `declared`, a property no resource shows holds media nobody sees.
 * - **What it holds, as measured** : `mediaCount`, `trashCount` ; `unadmittedCount` and `unadmittedReasons`, the media it
 *   no longer takes since its rules changed. They stay where they are.
 * - **What goes wrong** : `issues`.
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
     * Who made the property, null when a service or a command did.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $author ;

    /**
     * The catalogues the media of the property are taken from : keys, projected arrays or hydrated catalogues.
     *
     * @var array<string|array<mixed>|MediaCatalogue>|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public ?array $catalogues ;

    /**
     * Whether the resources of the type show the property : false, its media are kept and no resource shows them. It is
     * computed when the property is read, never stored.
     *
     * @var bool|null
     */
    public ?bool $declared ;

    /**
     * What is wrong with the property itself, a list of reasons (`archivedCatalogues`, `unknownCatalogue`…), empty when
     * all is well. The media it no longer takes are not one of them ({@see self::$unadmittedCount}). It is computed when
     * the property is read, never stored.
     *
     * @var array<string>|null
     */
    public ?array $issues ;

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
     * The number of media the property holds, on all the resources of its type, out of the trash. As measured, never
     * stored : a media two resources hold counts twice.
     *
     * @var int|null
     */
    public ?int $mediaCount ;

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
     * What becomes of a media when the property lets it go — its resource is removed, or the media is taken out or
     * replaced :
     *
     * - `keep`, it stays in the library, by default ;
     * - `trash`, it goes to the trash ;
     * - `purge`, it is erased at once.
     *
     * Only a file sent for the resource ({@see MediaAttachment::$own}), which nothing else uses, may leave the library.
     *
     * @var string|null
     */
    public ?string $onRemove ;

    /**
     * What is kept of the data a photo tells of itself, a rule by data.
     *
     * @var array<string,string>|null
     */
    public ?array $photoData ;

    /**
     * Whether the property always holds a media : its last one is replaced, never taken out. False by default.
     *
     * @var bool|null
     */
    public ?bool $required ;

    /**
     * The type of resource the property belongs to.
     *
     * @var string|null
     */
    public ?string $resource ;

    /**
     * Whether the application needs the property to work : it is neither removed nor made inactive. False by default.
     *
     * @var bool|null
     */
    public ?bool $system ;

    /**
     * The number of media in the trash the property still holds : no resource shows them, and they come back with it when
     * they are restored. As measured, never stored.
     *
     * @var int|null
     */
    public ?int $trashCount ;

    /**
     * The number of media the property holds and no longer takes, since its rules or those of a catalogue changed. They
     * stay linked ; those of the trash are not counted. As measured, never stored.
     *
     * @var int|null
     */
    public ?int $unadmittedCount ;

    /**
     * How many media the property no longer takes, by reason : `[ 'maxBytes' => 2 , 'mimeType' => 1 ]`. A media refused for
     * two reasons counts in both, once in {@see self::$unadmittedCount}. As measured, never stored.
     *
     * @var array<string,int>|null
     */
    public ?array $unadmittedReasons ;
}
