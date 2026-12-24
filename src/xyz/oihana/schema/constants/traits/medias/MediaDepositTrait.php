<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaDeposit} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $deposit[ MediaDeposit::STATUS ] = 'pending' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaDepositTrait
{
    /**
     * What the caller may do with the deposit, as a map of flags.
     *
     * Related model property:
     *
     * ```php
     * public ?array $can ;
     * ```
     */
    const string CAN = 'can' ;

    /**
     * The catalogue of the folder the file waits for : a key, a projected array or a hydrated catalogue.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaCatalogue $catalogue ;
     * ```
     */
    const string CATALOGUE = 'catalogue' ;

    /**
     * The email address of the person without an account who sent the file. **It is personal** : an application never
     * serves it to a visitor.
     *
     * Related model property:
     *
     * ```php
     * public ?string $depositedBy ;
     * ```
     */
    const string DEPOSITED_BY = 'depositedBy' ;

    /**
     * The date the file was last examined, null while it never was.
     *
     * Related model property:
     *
     * ```php
     * public ?string $examined ;
     * ```
     */
    const string EXAMINED = 'examined' ;

    /**
     * The share link the file came through : a key, a projected array or a hydrated link.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaShareLink $link ;
     * ```
     */
    const string LINK = 'link' ;

    /**
     * The media the file became once it was let in, null before : a key, a projected array or a hydrated media, whatever
     * its class.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|SchemaMediaObject $media ;
     * ```
     */
    const string MEDIA = 'media' ;

    /**
     * The date who answers for the link was told of the deposit, null while they were not.
     *
     * Related model property:
     *
     * ```php
     * public ?string $notified ;
     * ```
     */
    const string NOTIFIED = 'notified' ;

    /**
     * The date the deposit is removed, with its file when it is still there.
     *
     * Related model property:
     *
     * ```php
     * public ?string $purgeDate ;
     * ```
     */
    const string PURGE_DATE = 'purgeDate' ;

    /**
     * Why the file is not in the folder yet, or never will be, null when nothing holds it back.
     *
     * Related model property:
     *
     * ```php
     * public ?string $reason ;
     * ```
     */
    const string REASON = 'reason' ;

    /**
     * Where the file stands : it waits, it was let in, it is held back, it was refused.
     *
     * Related model property:
     *
     * ```php
     * public ?string $status ;
     * ```
     */
    const string STATUS = 'status' ;

    /**
     * The name the examiner gives to what it found in the file, null when it found nothing.
     *
     * Related model property:
     *
     * ```php
     * public ?string $threat ;
     * ```
     */
    const string THREAT = 'threat' ;
}
