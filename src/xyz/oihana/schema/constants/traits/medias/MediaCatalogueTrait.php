<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaCatalogue} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * The measures of its room (`mediaCount`, `trashCount`, `trashBytes`, `usedBytes`) come from {@see MediaUsageTrait}.
 *
 * ```php
 * $catalogue[ MediaCatalogueTrait::TRASH_DAYS ] = 30 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
trait MediaCatalogueTrait
{
    use MediaUsageTrait ;

    /**
     * Whether a file sent to the catalogue is published at once.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $autoPublish ;
     * ```
     */
    const string AUTO_PUBLISH = 'autoPublish' ;

    /**
     * What the caller may do with the resource, as a map of flags.
     *
     * Related model property:
     *
     * ```php
     * public ?array $can ;
     * ```
     */
    const string CAN = 'can' ;

    /**
     * What an application offers to make on the spot in the catalogue : a voice, a film, a photo.
     *
     * Related model property:
     *
     * ```php
     * public ?array $captures ;
     * ```
     */
    const string CAPTURES = 'captures' ;

    /**
     * The images the catalogue keeps in another type than the one received.
     *
     * Related model property:
     *
     * ```php
     * public ?array $conversions ;
     * ```
     */
    const string CONVERSIONS = 'conversions' ;

    /**
     * When the copies of the images are made : `demand` (by the first reader) or `upload` (after the sending).
     *
     * Related model property:
     *
     * ```php
     * public ?string $copies ;
     * ```
     */
    const string COPIES = 'copies' ;

    /**
     * What a file the catalogue already holds does : `allow`, `refuse` or `reuse`.
     *
     * Related model property:
     *
     * ```php
     * public ?string $duplicates ;
     * ```
     */
    const string DUPLICATES = 'duplicates' ;

    /**
     * The sites whose media the catalogue takes without their file (`youtube`, `vimeo`…).
     *
     * Related model property:
     *
     * ```php
     * public ?array $embeds ;
     * ```
     */
    const string EMBEDS = 'embeds' ;

    /**
     * The formats of the copies, in the order the catalogue prefers them.
     *
     * Related model property:
     *
     * ```php
     * public ?array $formats ;
     * ```
     */
    const string FORMATS = 'formats' ;

    /**
     * An icon, an image of the library.
     *
     * Related model property:
     *
     * ```php
     * public null|array|ImageObject $icon ;
     * ```
     */
    const string ICON = 'icon' ;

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
     * The largest image, in pixels (width × height).
     *
     * Related model property:
     *
     * ```php
     * public ?int $maxPixels ;
     * ```
     */
    const string MAX_PIXELS = 'maxPixels' ;

    /**
     * The bytes all the files of the catalogue may take, its trash included.
     *
     * Related model property:
     *
     * ```php
     * public ?int $maxTotalBytes ;
     * ```
     */
    const string MAX_TOTAL_BYTES = 'maxTotalBytes' ;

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
     * The display order of the catalogue.
     *
     * Related model property:
     *
     * ```php
     * public ?int $order ;
     * ```
     */
    const string ORDER = 'order' ;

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
     * Whether a media of the catalogue may be read without a token once published.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $public ;
     * ```
     */
    const string PUBLIC = 'public' ;

    /**
     * The quality of the copies, from 1 to 100.
     *
     * Related model property:
     *
     * ```php
     * public ?int $quality ;
     * ```
     */
    const string QUALITY = 'quality' ;

    /**
     * What of the catalogue may reach someone without an account.
     *
     * Related model property:
     *
     * ```php
     * public ?array $security ;
     * ```
     */
    const string SECURITY = 'security' ;

    /**
     * The named sizes of the copies of the images.
     *
     * Related model property:
     *
     * ```php
     * public ?array $sizes ;
     * ```
     */
    const string SIZES = 'sizes' ;

    /**
     * The storage that keeps the files the catalogue receives.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaStorage $storage ;
     * ```
     */
    const string STORAGE = 'storage' ;

    /**
     * The days a media thrown away stays in the trash before it is purged.
     *
     * Related model property:
     *
     * ```php
     * public ?int $trashDays ;
     * ```
     */
    const string TRASH_DAYS = 'trashDays' ;

    /**
     * The number of media of the catalogue it no longer takes, out of the trash : their type of file, or their site.
     *
     * Related model property:
     *
     * ```php
     * public ?int $unadmittedCount ;
     * ```
     */
    const string UNADMITTED_COUNT = 'unadmittedCount' ;

    /**
     * The write surface of the resource : per HTTP verb, then per field, what a write honors.
     *
     * Related model property:
     *
     * ```php
     * public ?array $writes ;
     * ```
     */
    const string WRITES = 'writes' ;
}
