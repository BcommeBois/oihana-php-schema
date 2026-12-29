<?php

namespace xyz\oihana\schema\legal;

use oihana\reflect\attributes\HydrateWith;

use org\schema\Action;
use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\legal\LegalAgreementTrait;

/**
 * What a person answered to a text : they have read a version of it, or they accept it.
 *
 * It is a fact, with its date : it is never changed, and a new version may ask for another one. A choice that can be taken back,
 * such as letting a site measure its audience, is something else.
 *
 * - **Who, and when** *(inherited)* : `agent`, the account of the person ; `startTime` ; `instrument`, the application they used.
 * - **What they answered** *(inherited)* : `additionalType`, one of {@see \xyz\oihana\schema\constants\LegalAgreementType}.
 * - **To what** : `document`, the text ; `object` and `version`, its version ; `inLanguage`, the language it was shown in ;
 *   `sha256`, what shows that the text did not change since.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\constants\LegalAgreementType;
 * use xyz\oihana\schema\legal\LegalAgreement;
 *
 * $agreement = new LegalAgreement
 * ([
 *     Schema::AGENT               => '4242' ,
 *     Schema::ADDITIONAL_TYPE     => LegalAgreementType::READ ,
 *     Schema::START_TIME          => '2030-03-17T08:12:00Z' ,
 *     LegalAgreement::DOCUMENT    => 'personal-data' ,
 *     LegalAgreement::OBJECT      => 'personal-data-2' ,
 *     LegalAgreement::VERSION     => 2 ,
 *     LegalAgreement::IN_LANGUAGE => 'en' ,
 * ]);
 * ```
 *
 * @see LegalDocument
 * @see LegalDocumentVersion
 *
 * @package xyz\oihana\schema\legal
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalAgreement extends Action
{
    use LegalAgreementTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The text that was read or accepted : its short name, a projected array or a hydrated text.
     *
     * @var string|array<string, mixed>|LegalDocument|null
     */
    #[ HydrateWith( LegalDocument::class ) ]
    public null|string|array|LegalDocument $document ;

    /**
     * The language the text was shown in, one of those of the version.
     *
     * @var string|null
     */
    public ?string $inLanguage ;

    /**
     * The version that was read or accepted : its key, a projected array or a hydrated version.
     *
     * @var Thing|array<string, mixed>|string|null
     */
    #[ HydrateWith( LegalDocumentVersion::class ) ]
    public null|Thing|array|string $object ;

    /**
     * The fingerprint of the version, copied when the person answered : it shows which text it was.
     *
     * @var string|null
     */
    public ?string $sha256 ;

    /**
     * The number of the version.
     *
     * @var int|null
     */
    public ?int $version ;
}
