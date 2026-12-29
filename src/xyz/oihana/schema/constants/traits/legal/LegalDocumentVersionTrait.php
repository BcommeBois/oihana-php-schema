<?php

namespace xyz\oihana\schema\constants\traits\legal;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\legal\LegalDocumentVersion} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\LegalTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $version[ LegalDocumentVersion::REVIEW_REQUIRED ] = false ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait LegalDocumentVersionTrait
{
    /**
     * When the version was cancelled. Null when it was not.
     *
     * Related model property:
     *
     * ```php
     * public ?string $cancelledAt ;
     * ```
     */
    const string CANCELLED_AT = 'cancelledAt' ;

    /**
     * Who cancelled the version : a key, a projected array or a person. Null when it was not cancelled.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $cancelledBy ;
     * ```
     */
    const string CANCELLED_BY = 'cancelledBy' ;

    /**
     * Why the version was cancelled, as the person who did it wrote it. Null when it was not.
     *
     * Related model property:
     *
     * ```php
     * public ?string $cancelledReason ;
     * ```
     */
    const string CANCELLED_REASON = 'cancelledReason' ;

    /**
     * What changes since the version before, in a few lines : a text, or one by language. Null on the first version.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|object $changeSummary ;
     * ```
     */
    const string CHANGE_SUMMARY = 'changeSummary' ;

    /**
     * The date the text must be read or accepted by, with the strategy {@see \xyz\oihana\schema\constants\LegalStrategy::DEADLINE}.
     * Null with any other.
     *
     * Related model property:
     *
     * ```php
     * public ?string $deadline ;
     * ```
     */
    const string DEADLINE = 'deadline' ;

    /**
     * Whether the text must be gone through in full before a person may answer. How it is checked is up to the application : the
     * end of the text reached, every page of a file seen. It does not prove that the text was read.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $fullReadRequired ;
     * ```
     */
    const string FULL_READ_REQUIRED = 'fullReadRequired' ;

    /**
     * Who published the version : a key, a projected array or a person. Null on a draft. The date is `datePublished`.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $publishedBy ;
     * ```
     */
    const string PUBLISHED_BY = 'publishedBy' ;

    /**
     * Whether those who read the version before must read this one too. False for a corrected mistake or an added translation.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $reviewRequired ;
     * ```
     */
    const string REVIEW_REQUIRED = 'reviewRequired' ;

    /**
     * The fingerprint of what the version says, in hexadecimal : it shows that the text read is the text kept. Null on a draft.
     *
     * Related model property:
     *
     * ```php
     * public ?string $sha256 ;
     * ```
     */
    const string SHA256 = 'sha256' ;

    /**
     * How the text is put before its readers, one of {@see \xyz\oihana\schema\constants\LegalStrategy}.
     *
     * Related model property:
     *
     * ```php
     * public ?string $strategy ;
     * ```
     */
    const string STRATEGY = 'strategy' ;

    /**
     * The date the version comes into force. Null on a draft.
     *
     * Related model property:
     *
     * ```php
     * public ?string $validFrom ;
     * ```
     */
    const string VALID_FROM = 'validFrom' ;

    /**
     * The date the version stops being in force : the one the next version starts, the one it was cancelled, or an end known in
     * advance. Null while there is none.
     *
     * Related model property:
     *
     * ```php
     * public ?string $validThrough ;
     * ```
     */
    const string VALID_THROUGH = 'validThrough' ;
}
