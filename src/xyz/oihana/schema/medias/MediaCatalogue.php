<?php

namespace xyz\oihana\schema\medias;

use oihana\reflect\attributes\HydrateWith;

use org\schema\creativeWork\Collection;

use xyz\oihana\schema\auth\traits\HasProtectedResource;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\auth\ProtectedResourceTrait;
use xyz\oihana\schema\constants\traits\medias\MediaCatalogueTrait;
use xyz\oihana\schema\medias\traits\HasMediaUsage;
use xyz\oihana\schema\traits\HasIcon;

/**
 * A catalogue of a media library : a collection of media that share their rules, their storage and their rights.
 *
 * Its identity and its labels come from `Thing` (`name`, the handle ; `alternateName`, the label a reader sees, one by
 * language ; `description`, `active`, `created`, `modified`) ; its protection flags from {@see HasProtectedResource}
 * (`color`, `protected`, `system`).
 *
 * - **What it takes** : `mimeTypes`, `maxBytes`, `maxPixels`, `maxTotalBytes`, `duplicates`, `photoData` ; `conversions`,
 *   the images it keeps in another type (each a {@see MediaConversion}) ; `embeds`, the sites whose media it takes without
 *   their file.
 * - **Where and how long** : `storage` (a key, a projected array or a {@see MediaStorage}), `trashDays`.
 * - **Who reads it** : `public`, whether a media may be read without a token once published ; `autoPublish`, whether it is
 *   published as soon as it is sent ; `security`, what of it may reach someone without an account.
 * - **Its copies** : `sizes` (each a {@see MediaSize}), `formats`, `quality`, `copies` (when they are made).
 * - **Its display** : `order` ; `icon`, an image of the library, from {@see HasIcon} ; `captures`, what an application
 *   offers to make on the spot (each a {@see MediaCapture}).
 * - **Its room, as measured** : `usedBytes`, `mediaCount`, `trashCount`, `trashBytes` from {@see HasMediaUsage} ;
 *   `unadmittedCount`, the media it no longer takes.
 * - **What a caller does with it** : `writes`, the write surface (per verb, then per field — see
 *   {@see \xyz\oihana\schema\constants\Write}), the same for everyone ; `can`, what this caller may do.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaCatalogue;
 *
 * $catalogue = new MediaCatalogue
 * ([
 *     'name'                       => 'posters' ,
 *     'alternateName'              => [ 'en' => 'Posters' , 'fr' => 'Affiches' ] ,
 *     MediaCatalogue::MIME_TYPES   => [ 'image/*' ] ,
 *     MediaCatalogue::MAX_BYTES    => 20971520 ,
 *     MediaCatalogue::STORAGE      => 'archive' ,
 *     MediaCatalogue::PUBLIC       => true ,
 *     MediaCatalogue::TRASH_DAYS   => 30 ,
 *     MediaCatalogue::ORDER        => 2 ,
 *     MediaCatalogue::CAN          => [ 'upload' => true , 'manage' => false ] ,
 * ]);
 * ```
 *
 * @see MediaCapture
 * @see MediaConversion
 * @see MediaSize
 * @see MediaStorage
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
class MediaCatalogue extends Collection
{
    use HasIcon                ,
        HasMediaUsage          ,
        HasProtectedResource   ,
        MediaCatalogueTrait    ,
        ProtectedResourceTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * Whether a file sent to the catalogue is published at once, false by default. It has a meaning on a `public` catalogue
     * only. The media already there are left as they are, and a file sent by someone without an account is not published.
     *
     * @var bool|null
     */
    public ?bool $autoPublish ;

    /**
     * What the caller may do with the catalogue, as a map of flags.
     *
     * @var array<string,bool>|null
     */
    public ?array $can ;

    /**
     * What an application offers to make on the spot in the catalogue — a voice, a film, a photo —, none in an empty
     * list. It says what to show, never what is taken : the types of file the catalogue takes stay those of `mimeTypes`.
     *
     * @var array<MediaCapture|array<mixed>>|null
     */
    #[ HydrateWith( MediaCapture::class ) ]
    public ?array $captures ;

    /**
     * The images the catalogue keeps in another type than the one received — a PNG as a WebP —, one entry by type
     * received, none in an empty list. It receives their type `from` with those of `mimeTypes` ; the file received is not kept.
     *
     * @var array<MediaConversion|array<mixed>>|null
     */
    #[ HydrateWith( MediaConversion::class ) ]
    public ?array $conversions ;

    /**
     * When the copies of the images are made : `demand` (by the first reader) or `upload` (after the sending).
     *
     * @var string|null
     */
    public ?string $copies ;

    /**
     * What a file the catalogue already holds does : `allow`, `refuse` or `reuse`.
     *
     * @var string|null
     */
    public ?string $duplicates ;

    /**
     * The sites whose media the catalogue takes, each by the name an application gives it (`youtube`, `vimeo`…), none in
     * an empty list. Such a media stays where it is, and is played there : its `nature` is `embedded`, its address
     * `embedUrl`. The files the catalogue takes stay those of `mimeTypes`.
     *
     * @var array<string>|null
     */
    public ?array $embeds ;

    /**
     * The formats of the copies, in the order the catalogue prefers them.
     *
     * @var array<string>|null
     */
    public ?array $formats ;

    /**
     * The largest file, in bytes.
     *
     * @var int|null
     */
    public ?int $maxBytes ;

    /**
     * The largest image, in pixels (width × height).
     *
     * @var int|null
     */
    public ?int $maxPixels ;

    /**
     * The bytes all the files of the catalogue may take, its trash included.
     *
     * @var int|null
     */
    public ?int $maxTotalBytes ;

    /**
     * The types of file the catalogue takes (`image/webp`, `image/*`, `application/pdf`…).
     *
     * @var array<string>|null
     */
    public ?array $mimeTypes ;

    /**
     * The display order of the catalogue.
     *
     * @var int|null
     */
    public ?int $order ;

    /**
     * What is kept of the data a photo tells of itself, a rule by data.
     *
     * @var array<string,string>|null
     */
    public ?array $photoData ;

    /**
     * Whether a media of the catalogue may be read without a token once published.
     *
     * @var bool|null
     */
    public ?bool $public ;

    /**
     * The quality of the copies, from 1 to 100.
     *
     * @var int|null
     */
    public ?int $quality ;

    /**
     * What someone without an account may receive from the catalogue, or send to it, and whether its files are examined :
     *
     * - `canDownload`, whether a share link may let download what it opens ; true by default ;
     * - `closedFolders`, whether a folder may be closed ; true by default ;
     * - `deposit`, whether a share link may take files into a folder ; false by default ;
     * - `external`, the ways out it lets, none in an empty list : `link`, a share link opened by whoever holds its address ;
     *   `code`, a share link made for one person, who opens it with a code sent to his email address ; `closed`, such a
     *   personal link to a closed folder, which neither `link` nor `code` lets out ;
     * - `maxExpires`, the most days such a share lasts, null when the catalogue does not shorten it ;
     * - `notifyManagers`, whether the other people who manage a closed folder receive an email when one of them makes a
     *   share link to it, or resumes one ; false by default ;
     * - `passwordRequired`, whether a share link that is not personal must have a password ; false by default ;
     * - `scan`, whether an antivirus examines the files sent by someone who has an account ; true by default.
     *
     * @var array{canDownload?: bool, closedFolders?: bool, deposit?: bool, external?: list<string>, maxExpires?: int|null, notifyManagers?: bool, passwordRequired?: bool, scan?: bool}|null
     */
    public ?array $security ;

    /**
     * The named sizes of the copies of the images.
     *
     * @var array<MediaSize|array<mixed>>|null
     */
    #[ HydrateWith( MediaSize::class ) ]
    public ?array $sizes ;

    /**
     * The storage that keeps the files the catalogue receives : a key, a projected array or a hydrated storage.
     *
     * @var string|array<mixed>|MediaStorage|null
     */
    #[ HydrateWith( MediaStorage::class ) ]
    public null|string|array|MediaStorage $storage ;

    /**
     * The days a media thrown away stays in the trash before it is purged.
     *
     * @var int|null
     */
    public ?int $trashDays ;

    /**
     * The number of media of the catalogue it no longer takes, out of the trash : a type of file or a site removed from
     * its rules leaves them there, to be moved, thrown away, or taken again.
     *
     * @var int|null
     */
    public ?int $unadmittedCount ;

    /**
     * The write surface of the catalogue : per HTTP verb, then per field, what a write honors. An empty map is a
     * read-only catalogue.
     *
     * @var array<string,mixed>|null
     */
    public ?array $writes ;
}
