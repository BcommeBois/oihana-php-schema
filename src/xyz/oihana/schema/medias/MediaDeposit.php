<?php

namespace xyz\oihana\schema\medias;

use oihana\reflect\attributes\HydrateWith;

use org\schema\creativeWork\MediaObject as SchemaMediaObject;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaDepositTrait;

/**
 * A file sent to a folder of a media library by someone without an account, through a {@see MediaShareLink}.
 *
 * **It is not a media of the library yet.** It waits apart until it is examined : let in, it becomes a media, which
 * `media` names ; else it stays out, and `reason` says why.
 *
 * Its file comes from schema.org (`name`, `encodingFormat`, `contentSize`, `sha256`), as for a media. So do the folder it
 * waits for (`isPartOf`), who will own the media (`owner`) and the day it was sent (`created`).
 *
 * It does not extend {@see MediaObject} : nothing may take it for a media one can read.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\medias\MediaDeposit;
 *
 * $deposit = new MediaDeposit
 * ([
 *     Schema::NAME               => 'plan.pdf' ,
 *     Schema::ENCODING_FORMAT    => 'application/pdf' ,
 *     Schema::CONTENT_SIZE       => 482113 ,
 *     Schema::IS_PART_OF         => '100042' ,
 *     MediaDeposit::CATALOGUE    => 'posters' ,
 *     MediaDeposit::LINK         => '100070' ,
 *     MediaDeposit::DEPOSITED_BY => 'visitor@example.org' ,
 *     MediaDeposit::STATUS       => 'pending' ,
 * ]);
 * ```
 *
 * @see MediaShareLink
 * @see MediaShareEvent
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaDeposit extends SchemaMediaObject
{
    use MediaDepositTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * What the caller may do with the deposit, as a map of flags.
     *
     * @var array<string,bool>|null
     */
    public ?array $can ;

    /**
     * The catalogue of the folder the file waits for : a key, a projected array or a hydrated catalogue.
     *
     * @var string|array<mixed>|MediaCatalogue|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public null|string|array|MediaCatalogue $catalogue ;

    /**
     * The email address of the person without an account who sent the file. **It is personal** : an application never
     * serves it to a visitor.
     *
     * @var string|null
     */
    public ?string $depositedBy ;

    /**
     * The date the file was last examined, null while it never was.
     *
     * @var string|null
     */
    public ?string $examined ;

    /**
     * The share link the file came through : a key, a projected array or a hydrated link.
     *
     * @var string|array<mixed>|MediaShareLink|null
     */
    #[ HydrateWith( MediaShareLink::class ) ]
    public null|string|array|MediaShareLink $link ;

    /**
     * The media the file became once it was let in, null before : a key, a projected array or a hydrated media, whatever
     * its class.
     *
     * @var string|array<mixed>|SchemaMediaObject|null
     */
    public null|string|array|SchemaMediaObject $media ;

    /**
     * The date who answers for the link was told of the deposit, null while they were not.
     *
     * @var string|null
     */
    public ?string $notified ;

    /**
     * The date the deposit is removed, with its file when it is still there.
     *
     * @var string|null
     */
    public ?string $purgeDate ;

    /**
     * Why the file is not in the folder yet, or never will be, null when nothing holds it back.
     *
     * @var string|null
     */
    public ?string $reason ;

    /**
     * Where the file stands : it waits, it was let in, it is held back, it was refused.
     *
     * @var string|null
     */
    public ?string $status ;

    /**
     * The name the examiner gives to what it found in the file, null when it found nothing.
     *
     * @var string|null
     */
    public ?string $threat ;
}
