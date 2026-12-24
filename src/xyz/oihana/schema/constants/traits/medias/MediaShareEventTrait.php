<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaShareEvent} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $event[ MediaShareEvent::BYTES ] = 482113 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaShareEventTrait
{
    /**
     * The folders above what the line is about, and its folder : keys, projected arrays or hydrated folders.
     *
     * Related model property:
     *
     * ```php
     * public ?array $ancestors ;
     * ```
     */
    const string ANCESTORS = 'ancestors' ;

    /**
     * The wrong tries a link took before its entry was closed.
     *
     * Related model property:
     *
     * ```php
     * public ?int $attempts ;
     * ```
     */
    const string ATTEMPTS = 'attempts' ;

    /**
     * The size of what was sent or received, in bytes, null when it is not known.
     *
     * Related model property:
     *
     * ```php
     * public ?int $bytes ;
     * ```
     */
    const string BYTES = 'bytes' ;

    /**
     * The catalogue of what the line is about : a key, a projected array or a hydrated catalogue.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaCatalogue $catalogue ;
     * ```
     */
    const string CATALOGUE = 'catalogue' ;

    /**
     * The deposit the line is about, a file someone sent through a link : a key, a projected array or a hydrated
     * deposit.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaDeposit $deposit ;
     * ```
     */
    const string DEPOSIT = 'deposit' ;

    /**
     * The number of files an archive holds.
     *
     * Related model property:
     *
     * ```php
     * public ?int $files ;
     * ```
     */
    const string FILES = 'files' ;

    /**
     * The folder the line is about, or the one that holds its media : a key, a projected array or a hydrated folder.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaFolder $folder ;
     * ```
     */
    const string FOLDER = 'folder' ;

    /**
     * The IP address of the visitor, null once it is erased.
     *
     * Related model property:
     *
     * ```php
     * public ?string $ip ;
     * ```
     */
    const string IP = 'ip' ;

    /**
     * The share link the line is about : a key, a projected array or a hydrated link.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaShareLink $link ;
     * ```
     */
    const string LINK = 'link' ;

    /**
     * The media the line is about : a key, a projected array or a hydrated media, whatever its class.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|SchemaMediaObject $media ;
     * ```
     */
    const string MEDIA = 'media' ;

    /**
     * The date the line is removed.
     *
     * Related model property:
     *
     * ```php
     * public ?string $purgeAt ;
     * ```
     */
    const string PURGE_AT = 'purgeAt' ;

    /**
     * Why a file sent through a link stays out of its folder : the `reason` of its deposit, null for any other line.
     *
     * Related model property:
     *
     * ```php
     * public ?string $reason ;
     * ```
     */
    const string REASON = 'reason' ;

    /**
     * The user the line is about, when it is not a visitor.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $user ;
     * ```
     */
    const string USER = 'user' ;
}
