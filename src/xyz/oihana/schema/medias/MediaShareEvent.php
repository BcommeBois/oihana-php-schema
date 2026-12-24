<?php

namespace xyz\oihana\schema\medias;

use oihana\reflect\attributes\HydrateWith;

use org\schema\Action;
use org\schema\creativeWork\MediaObject as SchemaMediaObject;
use org\schema\Person;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaShareEventTrait;

/**
 * A line of the journal of the shares of a media library : a link was opened, a file was downloaded or deposited, a
 * password was refused.
 *
 * Its kind is its `additionalType`, its moment its `startTime`. It names a visitor by the `link` they came through,
 * someone who has an account by `user`.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaShareEvent;
 *
 * $event = new MediaShareEvent
 * ([
 *     'additionalType'           => 'fileDownloaded' ,
 *     'startTime'                => '2030-01-15T09:30:00Z' ,
 *     MediaShareEvent::CATALOGUE => 'posters' ,
 *     MediaShareEvent::LINK      => '100070' ,
 *     MediaShareEvent::MEDIA     => '100055' ,
 *     MediaShareEvent::BYTES     => 482113 ,
 *     MediaShareEvent::IP        => '203.0.113.7' ,
 * ]);
 * ```
 *
 * @see MediaDeposit
 * @see MediaShareLink
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaShareEvent extends Action
{
    use MediaShareEventTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The folders above what the line is about, and its folder : keys, projected arrays or hydrated folders.
     *
     * @var array<string|array<mixed>|MediaFolder>|null
     */
    #[ HydrateWith( MediaFolder::class ) ]
    public ?array $ancestors ;

    /**
     * The wrong tries a link took before its entry was closed.
     *
     * @var int|null
     */
    public ?int $attempts ;

    /**
     * The size of what was sent or received, in bytes, null when it is not known.
     *
     * @var int|null
     */
    public ?int $bytes ;

    /**
     * The catalogue of what the line is about : a key, a projected array or a hydrated catalogue.
     *
     * @var string|array<mixed>|MediaCatalogue|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public null|string|array|MediaCatalogue $catalogue ;

    /**
     * The deposit the line is about, a file someone sent through a link : a key, a projected array or a hydrated
     * deposit.
     *
     * @var string|array<mixed>|MediaDeposit|null
     */
    #[ HydrateWith( MediaDeposit::class ) ]
    public null|string|array|MediaDeposit $deposit ;

    /**
     * The number of files an archive holds.
     *
     * @var int|null
     */
    public ?int $files ;

    /**
     * The folder the line is about, or the one that holds its media : a key, a projected array or a hydrated folder.
     *
     * @var string|array<mixed>|MediaFolder|null
     */
    #[ HydrateWith( MediaFolder::class ) ]
    public null|string|array|MediaFolder $folder ;

    /**
     * The IP address of the visitor, null once it is erased.
     *
     * @var string|null
     */
    public ?string $ip ;

    /**
     * The share link the line is about : a key, a projected array or a hydrated link.
     *
     * @var string|array<mixed>|MediaShareLink|null
     */
    #[ HydrateWith( MediaShareLink::class ) ]
    public null|string|array|MediaShareLink $link ;

    /**
     * The media the line is about : a key, a projected array or a hydrated media, whatever its class.
     *
     * @var string|array<mixed>|SchemaMediaObject|null
     */
    public null|string|array|SchemaMediaObject $media ;

    /**
     * The date the line is removed.
     *
     * @var string|null
     */
    public ?string $purgeAt ;

    /**
     * Why a file sent through a link stays out of its folder : the `reason` of its deposit, null for any other line.
     *
     * The line keeps it : the deposit is removed after some days.
     *
     * @var string|null
     */
    public ?string $reason ;

    /**
     * The user the line is about, when it is not a visitor.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $user ;
}
