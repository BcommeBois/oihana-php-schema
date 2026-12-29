<?php

namespace xyz\oihana\schema\legal;

use org\schema\creativeWork\DigitalDocument;
use org\schema\Person;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\legal\LegalDocumentVersionTrait;

/**
 * A version of a text people read or accept ({@see LegalDocument}).
 *
 * Once published, it is never changed : what somebody read must still be there. A mistake is corrected by the next version,
 * or by cancelling this one.
 *
 * - **What it says** : `headline`, its title, and `text`, its content — each a text, or one by language ; `inLanguage`, the
 *   languages it is written in ; `changeSummary`, what changes since the version before.
 * - **How it is put before its readers** : `strategy`, `deadline`, `fullReadRequired` and `reviewRequired`.
 * - **When it is in force** : `validFrom` and `validThrough`.
 * - **Its state** : `creativeWorkStatus`, one of {@see \xyz\oihana\schema\enumerations\LegalDocumentStatus} ; `version`, its
 *   number, given when it is published ; `cancelledAt`, `cancelledBy` and `cancelledReason`.
 * - **Its proof** : `author`, `datePublished`, `publishedBy` and `sha256`.
 *
 * Its text is `isPartOf`, the key of a {@see LegalDocument}.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\constants\LegalStrategy;
 * use xyz\oihana\schema\enumerations\LegalDocumentStatus;
 * use xyz\oihana\schema\legal\LegalDocumentVersion;
 *
 * $version = new LegalDocumentVersion
 * ([
 *     Schema::IS_PART_OF                    => 'personal-data' ,
 *     Schema::VERSION                       => 2 ,
 *     Schema::CREATIVE_WORK_STATUS          => LegalDocumentStatus::PUBLISHED ,
 *     Schema::HEADLINE                      => [ 'en' => 'Your data' , 'fr' => 'Vos données' ] ,
 *     Schema::TEXT                          => [ 'en' => '## What is kept' , 'fr' => '## Ce qui est gardé' ] ,
 *     LegalDocumentVersion::CHANGE_SUMMARY  => [ 'en' => 'Shorter periods' , 'fr' => 'Des durées plus courtes' ] ,
 *     LegalDocumentVersion::STRATEGY        => LegalStrategy::REMINDER ,
 *     LegalDocumentVersion::REVIEW_REQUIRED => true ,
 *     LegalDocumentVersion::VALID_FROM      => '2030-03-16T00:00:00Z' ,
 * ]);
 * ```
 *
 * @see LegalDocument
 *
 * @package xyz\oihana\schema\legal
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalDocumentVersion extends DigitalDocument
{
    use LegalDocumentVersionTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * When the version was cancelled. Null when it was not.
     *
     * @var string|null
     */
    public ?string $cancelledAt ;

    /**
     * Who cancelled the version : a key, a projected array or a person. Null when it was not cancelled.
     *
     * @var string|array<string, mixed>|Person|null
     */
    public null|string|array|Person $cancelledBy ;

    /**
     * Why the version was cancelled, as the person who did it wrote it. Null when it was not.
     *
     * @var string|null
     */
    public ?string $cancelledReason ;

    /**
     * What changes since the version before, in a few lines : a text, or one by language. Null on the first version.
     *
     * @var string|array<string, string|null>|object|null
     */
    public null|string|array|object $changeSummary ;

    /**
     * The date the text must be read or accepted by, with the strategy {@see \xyz\oihana\schema\constants\LegalStrategy::DEADLINE}.
     * Null with any other.
     *
     * @var string|null
     */
    public ?string $deadline ;

    /**
     * Whether the text must be gone through in full before a person may answer. How it is checked is up to the application : the
     * end of the text reached, every page of a file seen. It does not prove that the text was read.
     *
     * @var bool|null
     */
    public ?bool $fullReadRequired ;

    /**
     * Who published the version : a key, a projected array or a person. Null on a draft. The date is `datePublished`.
     *
     * @var string|array<string, mixed>|Person|null
     */
    public null|string|array|Person $publishedBy ;

    /**
     * Whether those who read the version before must read this one too. False for a corrected mistake or an added translation.
     *
     * @var bool|null
     */
    public ?bool $reviewRequired ;

    /**
     * The fingerprint of what the version says, in hexadecimal : it shows that the text read is the text kept. Null on a draft.
     *
     * @var string|null
     */
    public ?string $sha256 ;

    /**
     * How the text is put before its readers, one of {@see \xyz\oihana\schema\constants\LegalStrategy}.
     *
     * @var string|null
     */
    public ?string $strategy ;

    /**
     * The date the version comes into force. Null on a draft.
     *
     * @var string|null
     */
    public ?string $validFrom ;

    /**
     * The date the version stops being in force : the one the next version starts, the one it was cancelled, or an end known in
     * advance. Null while there is none.
     *
     * @var string|null
     */
    public ?string $validThrough ;
}
