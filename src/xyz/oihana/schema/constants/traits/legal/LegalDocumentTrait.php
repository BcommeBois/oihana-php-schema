<?php

namespace xyz\oihana\schema\constants\traits\legal;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\legal\LegalDocument} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\LegalTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $document[ LegalDocument::AGREEMENT_TYPE ] = LegalAgreementType::READ ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait LegalDocumentTrait
{
    /**
     * The last answer of the person who reads to this text, when they gave one that still counts : a key, a projected array or a
     * hydrated answer. Computed when the text is read for somebody, never stored.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|LegalAgreement $agreement ;
     * ```
     */
    const string AGREEMENT = 'agreement' ;

    /**
     * What the text asks of its readers, one of {@see \xyz\oihana\schema\constants\LegalAgreementType} : to say they have
     * read it, or to accept it.
     *
     * Related model property:
     *
     * ```php
     * public ?string $agreementType ;
     * ```
     */
    const string AGREEMENT_TYPE = 'agreementType' ;

    /**
     * Whether the application must not be used before the person answers. Computed when the text is read for somebody, never
     * stored.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $blocking ;
     * ```
     */
    const string BLOCKING = 'blocking' ;

    /**
     * The color a user interface shows the text with, a `#RRGGBB` string.
     *
     * Related model property:
     *
     * ```php
     * public ?string $color ;
     * ```
     */
    const string COLOR = 'color' ;

    /**
     * The version in force : a key, a projected array or a hydrated version. Null when none is : the text was never published,
     * its only version was cancelled, or it has ended.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|LegalDocumentVersion $currentVersion ;
     * ```
     */
    const string CURRENT_VERSION = 'currentVersion' ;

    /**
     * The version being written, never shown to the readers : a key, a projected array or a hydrated version. Null when there is
     * none.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|LegalDocumentVersion $draft ;
     * ```
     */
    const string DRAFT = 'draft' ;

    /**
     * The icon a user interface shows the text with, an image of a media library.
     *
     * Related model property:
     *
     * ```php
     * public null|array|ImageObject $icon ;
     * ```
     */
    const string ICON = 'icon' ;

    /**
     * Whether the text waits for an answer of the person who reads. Computed when the text is read for somebody, never stored.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $pending ;
     * ```
     */
    const string PENDING = 'pending' ;

    /**
     * Whether the text is kept for the people it names. It stays so when the last of them is gone : it is for nobody then.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $restricted ;
     * ```
     */
    const string RESTRICTED = 'restricted' ;

    /**
     * When the text was withdrawn : it asks nothing of anybody any more. Null while it is used.
     *
     * Related model property:
     *
     * ```php
     * public ?string $retiredAt ;
     * ```
     */
    const string RETIRED_AT = 'retiredAt' ;

    /**
     * Who withdrew the text : a key, a projected array or a person. Null while it is used.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $retiredBy ;
     * ```
     */
    const string RETIRED_BY = 'retiredBy' ;

    /**
     * The roles the text is for : keys, projected arrays or hydrated roles.
     *
     * Related model property:
     *
     * ```php
     * public ?array $roles ;
     * ```
     */
    const string ROLES = 'roles' ;

    /**
     * The version published for a later date : a key, a projected array or a hydrated version. Null when there is none.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|LegalDocumentVersion $upcomingVersion ;
     * ```
     */
    const string UPCOMING_VERSION = 'upcomingVersion' ;

    /**
     * The accounts the text is for, beside its roles : keys, projected arrays or hydrated users.
     *
     * Related model property:
     *
     * ```php
     * public ?array $users ;
     * ```
     */
    const string USERS = 'users' ;
}
