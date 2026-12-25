<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the property names of a media of a library, carried by {@see \xyz\oihana\schema\medias\traits\HasMediaRecord}
 * and shared by the classes of every type of file.
 *
 * The names of its place in the library come from {@see MediaPlaceTrait}.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $media[ MediaObject::NATURE ] = 'hosted' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaRecordTrait
{
    use MediaPlaceTrait ;

    /**
     * The caption of the media.
     *
     * Related model property:
     *
     * ```php
     * public ?string $caption ;
     * ```
     */
    const string CAPTION = 'caption' ;

    /**
     * The files kept with the media, which are not media of their own : a picture that shows a PDF or a video, a text
     * track… A list of maps, each with its `role`, its checksum (`sha256`), its type (`encodingFormat`), its size in
     * bytes (`contentSize`), for an image, its `width` and its `height`, for a text track, its `inLanguage` and its `name`.
     *
     * It says where these files are, not how a reader gets them : a library serves the copies of a picture in
     * `thumbnail`, and the text tracks of a video in `subtitles`.
     *
     * Related model property:
     *
     * ```php
     * public ?array $companions ;
     * ```
     */
    const string COMPANIONS = 'companions' ;

    /**
     * The email address of the person without an account who deposited the file, null for any other media. **It is
     * personal** : an application never serves it to a visitor.
     *
     * Related model property:
     *
     * ```php
     * public ?string $depositedBy ;
     * ```
     */
    const string DEPOSITED_BY = 'depositedBy' ;

    /**
     * What a photo tells of itself — its camera, its author, its copyright — : a text, a property and its value, or a
     * list of them.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|PropertyValue $exifData ;
     * ```
     */
    const string EXIF_DATA = 'exifData' ;

    /**
     * Where the file of the media lives : kept by the library (`hosted`), at another address (`remote`), in the player
     * of another site (`embedded`).
     *
     * Related model property:
     *
     * ```php
     * public ?string $nature ;
     * ```
     */
    const string NATURE = 'nature' ;

    /**
     * The number of pages of a document, null when it is not known.
     *
     * Related model property:
     *
     * ```php
     * public ?int $numberOfPages ;
     * ```
     */
    const string NUMBER_OF_PAGES = 'numberOfPages' ;

    /**
     * The waveform of a sound : how loud it is along its length, at equal steps from its start to its end, each value
     * from 0 to 1. Null when it is not known.
     *
     * Related model property:
     *
     * ```php
     * public ?array $peaks ;
     * ```
     */
    const string PEAKS = 'peaks' ;

    /**
     * How the media entered the library (`uploaded`, `deposited`, `harvested`, `generated`…).
     *
     * Related model property:
     *
     * ```php
     * public ?string $provenance ;
     * ```
     */
    const string PROVENANCE = 'provenance' ;

    /**
     * What the publication of the media gives now : read without an account (`public`), published but not read that way
     * (`paused`), or not published (`none`). A library works it out when it serves the media, and stores nothing.
     *
     * Related model property:
     *
     * ```php
     * public ?string $publication ;
     * ```
     */
    const string PUBLICATION = 'publication' ;

    /**
     * Who published the media, null while it is not published, or when a service published it. The date is
     * `datePublished`.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $publishedBy ;
     * ```
     */
    const string PUBLISHED_BY = 'publishedBy' ;

    /**
     * The date a media of the trash is purged : the day it went there, plus the days its catalogue keeps it. Null out
     * of the trash.
     *
     * Related model property:
     *
     * ```php
     * public ?string $purgeDate ;
     * ```
     */
    const string PURGE_DATE = 'purgeDate' ;

    /**
     * The identity of the file at the source it came from : the name of the source, the identifier of the file there,
     * its date, its checksum. For a media played on another site : the site, and the identifier of the media there.
     *
     * Related model property:
     *
     * ```php
     * public ?array $source ;
     * ```
     */
    const string SOURCE = 'source' ;

    /**
     * The storage that keeps the file of a hosted media : a key, a projected array or a hydrated storage.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaStorage $storage ;
     * ```
     */
    const string STORAGE = 'storage' ;

    /**
     * The subtitles of a video : a list of files, projected or hydrated, each with its language (`inLanguage`), the name
     * a reader is shown (`name`), its type (`encodingFormat`) and its address (`contentUrl`). A library works it out when
     * it serves the media : it keeps these files in `companions`.
     *
     * Each is the MediaObject of schema.org, not the one of the library : it has no place of its own there.
     *
     * Related model property:
     *
     * ```php
     * public ?array $subtitles ;
     * ```
     */
    const string SUBTITLES = 'subtitles' ;

    /**
     * The copies of the image : its address, an image, or the list of its copies, each with its name, its size and its
     * address.
     *
     * Related model property:
     *
     * ```php
     * public string|object|array|null $thumbnail ;
     * ```
     */
    const string THUMBNAIL = 'thumbnail' ;

    /**
     * The date the media went to the trash, null while it is not there.
     *
     * Related model property:
     *
     * ```php
     * public ?string $trashed ;
     * ```
     */
    const string TRASHED = 'trashed' ;

    /**
     * Who put the media in the trash, null when a service or a command did.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $trashedBy ;
     * ```
     */
    const string TRASHED_BY = 'trashedBy' ;
}
