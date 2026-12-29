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
     * The roles the text is for : keys, projected arrays or hydrated roles. Null or empty, it is for everybody.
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
}
