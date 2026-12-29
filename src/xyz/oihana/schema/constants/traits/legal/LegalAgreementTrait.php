<?php

namespace xyz\oihana\schema\constants\traits\legal;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\legal\LegalAgreement} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\LegalTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $agreement[ LegalAgreement::VERSION ] = 2 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait LegalAgreementTrait
{
    /**
     * The text that was read or accepted : its short name, a projected array or a hydrated text.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|LegalDocument $document ;
     * ```
     */
    const string DOCUMENT = 'document' ;

    /**
     * The language the text was shown in, one of those of the version.
     *
     * Related model property:
     *
     * ```php
     * public ?string $inLanguage ;
     * ```
     */
    const string IN_LANGUAGE = 'inLanguage' ;

    /**
     * The version that was read or accepted : its key, a projected array or a hydrated version.
     *
     * Related model property:
     *
     * ```php
     * public null|Thing|array|string $object ;
     * ```
     */
    const string OBJECT = 'object' ;

    /**
     * The fingerprint of the version, copied when the person answered : it shows which text it was.
     *
     * Related model property:
     *
     * ```php
     * public ?string $sha256 ;
     * ```
     */
    const string SHA256 = 'sha256' ;

    /**
     * The number of the version.
     *
     * Related model property:
     *
     * ```php
     * public ?int $version ;
     * ```
     */
    const string VERSION = 'version' ;
}
