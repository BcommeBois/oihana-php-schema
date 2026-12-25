<?php

namespace xyz\oihana\schema\medias\traits;

use oihana\reflect\attributes\HydrateWith;

use org\schema\creativeWork\MediaObject;
use org\schema\Person;
use org\schema\PropertyValue;

use xyz\oihana\schema\medias\MediaStorage;

/**
 * Provides what a media library knows of a media, whatever its type of file : {@see HasMediaPlace}, where its file
 * lives and where it came from, its copies, its trash, its publication.
 *
 * `caption`, `exifData` and `thumbnail` belong to some types of file only in schema.org ; `numberOfPages`, `peaks` and
 * `subtitles` tell something of a PDF, of a sound and of a video only. They are declared here for all of them : a media
 * read in part, without its type, is hydrated as a plain media, and a property its class does not declare is lost.
 *
 * The companion property name constants live in
 * {@see \xyz\oihana\schema\constants\traits\medias\MediaRecordTrait}.
 *
 * @package xyz\oihana\schema\medias\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HasMediaRecord
{
    use HasMediaPlace ;

    /**
     * The caption of the media.
     *
     * @var string|null
     */
    public ?string $caption ;

    /**
     * The files kept with the media, which are not media of their own : a picture that shows a PDF or a video, a text
     * track… A list of maps, each with its `role`, its checksum (`sha256`), its type (`encodingFormat`), its size in
     * bytes (`contentSize`), for an image, its `width` and its `height`, for a text track, its `inLanguage` and its `name`.
     *
     * It says where these files are, not how a reader gets them : a library serves the copies of a picture in
     * `thumbnail`, and the text tracks of a video in `subtitles`.
     *
     * @var array<array<string,mixed>>|null
     */
    public ?array $companions ;

    /**
     * The email address of the person without an account who deposited the file, null for any other media. **It is
     * personal** : an application never serves it to a visitor.
     *
     * @var string|null
     */
    public ?string $depositedBy ;

    /**
     * What a photo tells of itself — its camera, its author, its copyright — : a text, a property and its value, or a
     * list of them.
     *
     * @var string|array<mixed>|PropertyValue|null
     */
    public null|string|array|PropertyValue $exifData ;

    /**
     * Where the file of the media lives : kept by the library (`hosted`), at another address (`remote`), in the player
     * of another site (`embedded`).
     *
     * @var string|null
     */
    public ?string $nature ;

    /**
     * The number of pages of a document, null when it is not known.
     *
     * @var int|null
     *
     * @see https://schema.org/numberOfPages
     */
    public ?int $numberOfPages ;

    /**
     * The waveform of a sound : how loud it is along its length, at equal steps from its start to its end, each value
     * from 0 to 1. Null when it is not known.
     *
     * @var array<int|float>|null
     */
    public ?array $peaks ;

    /**
     * How the media entered the library (`uploaded`, `deposited`, `harvested`, `generated`…).
     *
     * @var string|null
     */
    public ?string $provenance ;

    /**
     * What the publication of the media gives now : read without an account (`public`), published but not read that way
     * (`paused`), or not published (`none`). A library works it out when it serves the media, and stores nothing.
     *
     * @var string|null
     */
    public ?string $publication ;

    /**
     * Who published the media, null while it is not published, or when a service published it. The date is
     * `datePublished`.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $publishedBy ;

    /**
     * The date a media of the trash is purged : the day it went there, plus the days its catalogue keeps it. Null out
     * of the trash.
     *
     * @var string|null
     */
    public ?string $purgeDate ;

    /**
     * The identity of the file at the source it came from : the name of the source, the identifier of the file there,
     * its date, its checksum. For a media played on another site : the site, and the identifier of the media there.
     *
     * @var array<string,mixed>|null
     */
    public ?array $source ;

    /**
     * The storage that keeps the file of a hosted media : a key, a projected array or a hydrated storage.
     *
     * @var string|array<mixed>|MediaStorage|null
     */
    #[ HydrateWith( MediaStorage::class ) ]
    public null|string|array|MediaStorage $storage ;

    /**
     * The subtitles of a video : a list of files, projected or hydrated, each with its language (`inLanguage`), the name
     * a reader is shown (`name`), its type (`encodingFormat`) and its address (`contentUrl`). A library works it out when
     * it serves the media : it keeps these files in `companions`.
     *
     * Each is the MediaObject of schema.org, not the one of the library : it has no place of its own there.
     *
     * @var array<array<mixed>|MediaObject>|null
     */
    #[ HydrateWith( MediaObject::class ) ]
    public ?array $subtitles ;

    /**
     * The copies of the image : its address, an image, or the list of its copies, each with its name, its size and its
     * address.
     *
     * @var string|object|array|null
     */
    public string|object|array|null $thumbnail ;

    /**
     * The date the media went to the trash, null while it is not there.
     *
     * @var string|null
     */
    public ?string $trashed ;

    /**
     * Who put the media in the trash, null when a service or a command did.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $trashedBy ;
}
