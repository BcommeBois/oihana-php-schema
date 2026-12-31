<?php

namespace xyz\oihana\schema\legal;

use oihana\reflect\attributes\HydrateWith;

use org\schema\creativeWork\DigitalDocument;
use org\schema\Person;

use xyz\oihana\schema\auth\Role;
use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\legal\LegalDocumentTrait;
use xyz\oihana\schema\traits\HasColor;
use xyz\oihana\schema\traits\HasIcon;

/**
 * A text people read or accept : the information on their personal data, terms of use, a security rule.
 *
 * It is what stays the same from one version to the next. What the text says is in its versions ({@see LegalDocumentVersion}).
 *
 * - **Its identity** : `name`, a short name that never changes, which a page asks for ; `alternateName`, its title, and
 *   `description`, each a text or one by language ; `additionalType`, its kind, one of
 *   {@see \xyz\oihana\schema\constants\LegalDocumentType}.
 * - **Its display** : `color` ({@see HasColor}) and `icon`, an image of a media library ({@see HasIcon}). They belong to the
 *   text, not to its versions : changing them changes nothing of what people read.
 * - **What it asks, and of whom** : `agreementType` ; everybody, or the holders of its `roles` and its `users` alone. `restricted` tells
 *   which.
 * - **Its versions** : `currentVersion`, the one in force ; `upcomingVersion`, published for a later date ; `draft`, being
 *   written. The others are read from the versions themselves, whose `isPartOf` is this text.
 * - **What it is for the person who reads** : `agreement`, their last answer ; `pending`, whether it waits for one ; `blocking`,
 *   whether nothing else can be done before.
 * - **Its end** : `retiredAt` and `retiredBy`. Its `creativeWorkStatus` is then
 *   {@see \xyz\oihana\schema\enumerations\LegalDocumentStatus::RETIRED}.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\constants\LegalAgreementType;
 * use xyz\oihana\schema\constants\LegalDocumentType;
 * use xyz\oihana\schema\legal\LegalDocument;
 *
 * $document = new LegalDocument
 * ([
 *     Schema::NAME                  => 'personal-data' ,
 *     Schema::ALTERNATE_NAME        => [ 'en' => 'Your data' , 'fr' => 'Vos données' ] ,
 *     Schema::ADDITIONAL_TYPE       => LegalDocumentType::PRIVACY ,
 *     LegalDocument::AGREEMENT_TYPE => LegalAgreementType::READ ,
 * ]);
 * ```
 *
 * @see LegalAgreement
 * @see LegalDocumentVersion
 *
 * @package xyz\oihana\schema\legal
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalDocument extends DigitalDocument
{
    use HasColor           ,
        HasIcon            ,
        LegalDocumentTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The last answer of the person who reads to this text, when they gave one that still counts : a key, a projected array or a
     * hydrated answer. Computed when the text is read for somebody, never stored.
     *
     * @var string|array<string, mixed>|LegalAgreement|null
     */
    #[ HydrateWith( LegalAgreement::class ) ]
    public null|string|array|LegalAgreement $agreement ;

    /**
     * What the text asks of its readers, one of {@see \xyz\oihana\schema\constants\LegalAgreementType} : to say they have
     * read it, or to accept it.
     *
     * @var string|null
     */
    public ?string $agreementType ;

    /**
     * Whether the application must not be used before the person answers. Computed when the text is read for somebody, never
     * stored.
     *
     * @var bool|null
     */
    public ?bool $blocking ;

    /**
     * The version in force : a key, a projected array or a hydrated version. Null when none is : the text was never published,
     * its only version was cancelled, or it has ended.
     *
     * @var string|array<string, mixed>|LegalDocumentVersion|null
     */
    #[ HydrateWith( LegalDocumentVersion::class ) ]
    public null|string|array|LegalDocumentVersion $currentVersion ;

    /**
     * The version being written, never shown to the readers : a key, a projected array or a hydrated version. Null when there is
     * none.
     *
     * @var string|array<string, mixed>|LegalDocumentVersion|null
     */
    #[ HydrateWith( LegalDocumentVersion::class ) ]
    public null|string|array|LegalDocumentVersion $draft ;

    /**
     * Whether the text waits for an answer of the person who reads. Computed when the text is read for somebody, never stored.
     *
     * @var bool|null
     */
    public ?bool $pending ;

    /**
     * Whether the text is kept for the people it names : the holders of its `$roles`, and its `$users`.
     *
     * It stays so when the last of them is gone. The text is for nobody then, until somebody chooses again : without it, two empty
     * lists would put before everybody a text that was for a few.
     *
     * A text written before this property existed has none : its roles alone tell who it is for.
     *
     * @var bool|null
     */
    public ?bool $restricted ;

    /**
     * When the text was withdrawn : it asks nothing of anybody any more. Null while it is used.
     *
     * @var string|null
     */
    public ?string $retiredAt ;

    /**
     * Who withdrew the text : a key, a projected array or a person. Null while it is used.
     *
     * @var string|array<string, mixed>|Person|null
     */
    public null|string|array|Person $retiredBy ;

    /**
     * The roles the text is for : keys, projected arrays or hydrated roles. Null or empty, it is for no role in particular.
     *
     * @var array<string|array<string, mixed>|Role>|null
     */
    #[ HydrateWith( Role::class ) ]
    public ?array $roles ;

    /**
     * The version published for a later date : a key, a projected array or a hydrated version. Null when there is none.
     *
     * @var string|array<string, mixed>|LegalDocumentVersion|null
     */
    #[ HydrateWith( LegalDocumentVersion::class ) ]
    public null|string|array|LegalDocumentVersion $upcomingVersion ;

    /**
     * The accounts the text is for, beside the holders of its roles : keys, projected arrays or hydrated users. Null or empty, none is
     * named.
     *
     * @var array<string|array<string, mixed>|User>|null
     */
    #[ HydrateWith( User::class ) ]
    public ?array $users ;
}
