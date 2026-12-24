<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the property names a share and a share link have in common, carried by
 * {@see \xyz\oihana\schema\medias\traits\HasMediaShareTerms}.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $share[ MediaShare::EXPIRES ] = '2030-01-31T00:00:00Z' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaShareTermsTrait
{
    /**
     * Who made the share.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $author ;
     * ```
     */
    const string AUTHOR = 'author' ;

    /**
     * The catalogue of what is shared : a key, a projected array or a hydrated catalogue.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaCatalogue $catalogue ;
     * ```
     */
    const string CATALOGUE = 'catalogue' ;

    /**
     * The date the share ends, null for none.
     *
     * Related model property:
     *
     * ```php
     * public ?string $expires ;
     * ```
     */
    const string EXPIRES = 'expires' ;

    /**
     * The date an email about the share was last asked for, before it left.
     *
     * Related model property:
     *
     * ```php
     * public ?string $mailAsked ;
     * ```
     */
    const string MAIL_ASKED = 'mailAsked' ;

    /**
     * What became of the last email asked for (`pending`, `sent`, `failed`), null when none was.
     *
     * Related model property:
     *
     * ```php
     * public ?string $mailStatus ;
     * ```
     */
    const string MAIL_STATUS = 'mailStatus' ;

    /**
     * The date the last email about the share left, null when none did.
     *
     * Related model property:
     *
     * ```php
     * public ?string $notified ;
     * ```
     */
    const string NOTIFIED = 'notified' ;

    /**
     * What is shared, a folder or a media : its key, a projected array or a hydrated resource.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|MediaFolder|SchemaMediaObject $object ;
     * ```
     */
    const string OBJECT = 'object' ;

    /**
     * What the share gives of its object : `view`, `contribute` or `manage` for a user or a role ; `view` or `deposit` for
     * a link. `deposit` sends files to a folder, and sees nothing of it.
     *
     * Related model property:
     *
     * ```php
     * public ?string $role ;
     * ```
     */
    const string ROLE = 'role' ;

    /**
     * Whether the share still holds (`active`, `paused`, `expired`…).
     *
     * Related model property:
     *
     * ```php
     * public ?string $status ;
     * ```
     */
    const string STATUS = 'status' ;
}
