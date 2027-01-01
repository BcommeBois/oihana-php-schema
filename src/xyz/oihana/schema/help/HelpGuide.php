<?php

namespace xyz\oihana\schema\help;

use oihana\reflect\attributes\HydrateAs;
use oihana\reflect\attributes\HydrateWith;
use oihana\reflect\enums\PhpType;

use org\schema\creativeWork\DigitalDocument;
use org\schema\creativeWork\MediaObject;
use org\schema\DefinedTerm;
use org\schema\Person;

use xyz\oihana\schema\auth\Role;
use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\business\UserProfile;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\help\HelpGuideTrait;
use xyz\oihana\schema\thesaurus\HelpSubjectTerm;
use xyz\oihana\schema\traits\HasColor;
use xyz\oihana\schema\traits\HasIcon;

/**
 * A help guide of an application : a short text that shows how to do something.
 *
 * It holds what its readers see, and beside it what is being written. Publishing replaces the first by the second at once : nobody
 * reads a guide half changed.
 *
 * - **Its identity** : `name`, a short name that never changes, which a page asks for.
 * - **What it says, online** : `alternateName`, its title ; `description`, one sentence ; `text`, its content ; `keywords`, other
 *   words people may search it with. Each is told by language, and `inLanguage` tells which ones. `datePublished` and
 *   `publishedBy` tell when it was published, and by whom.
 * - **What is being written** : `draft`, with the same fields ({@see HelpGuideRevision}).
 * - **Where it is shown** : `about`, its subject ; `position`, its place in it ; `places`, the pages of the application it is about ;
 *   `color` ({@see HasColor}) and `icon` ({@see HasIcon}). They belong to the guide, not to what it says : changing them needs no
 *   publication.
 * - **Who reads it** : everybody, or those of its `profiles`, the holders of its `roles` and its `users` alone. `restricted` tells which.
 *   They belong to the guide too.
 * - **What it shows** : `medias`, the images its content names, with the addresses where a reader finds them ; `buttons`, the buttons of
 *   the application it names.
 * - **Where a search found its words** : `match` ({@see HelpGuideMatch}), told in the results of a search only.
 * - **Its state** : `status` and `pending` ; `outdated`, the languages to read again ; `modified` and `modifiedBy` tell who changed it
 *   last.
 *
 * The draft, the state, the buttons, the last change and who reads it are for those who write the guides : a reader is told nothing of
 * them.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\enumerations\HelpGuideStatus;
 * use xyz\oihana\schema\help\HelpGuide;
 *
 * $guide = new HelpGuide
 * ([
 *     Schema::NAME           => 'from-basket-to-quote' ,
 *     Schema::ALTERNATE_NAME => [ 'en' => 'From the basket to the quote' , 'fr' => 'Du panier au devis' ] ,
 *     Schema::TEXT           => [ 'en' => '## Open the basket' , 'fr' => '## Ouvrez le panier' ] ,
 *     Schema::POSITION       => 1 ,
 *     HelpGuide::ABOUT       => 'selling' ,
 *     HelpGuide::PLACES      => [ 'basket' , 'quotes' ] ,
 *     HelpGuide::STATUS      => HelpGuideStatus::PUBLISHED ,
 * ]);
 * ```
 *
 * @see HelpGuideMatch
 * @see HelpGuideRevision
 * @see HelpSubjectTerm
 *
 * @package xyz\oihana\schema\help
 * @category Help
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class HelpGuide extends DigitalDocument
{
    use HasColor       ,
        HasIcon        ,
        HelpGuideTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The subject of the guide : its key, a projected array or a hydrated term.
     *
     * @var string|array<string, mixed>|HelpSubjectTerm|object|null
     */
    #[ HydrateWith( HelpSubjectTerm::class ) ]
    public string|object|array|null $about ;

    /**
     * The buttons of the application that what is online shows, in all its languages, as the application names them. Null or empty, it
     * shows none.
     *
     * A button may have left the application since : comparing this list with its own, the application finds the guides to correct.
     *
     * @var list<string>|null
     */
    public ?array $buttons ;

    /**
     * What is being written, never shown to the readers : a projected array or a hydrated revision. Null when nothing is.
     *
     * @var string|array<string, mixed>|HelpGuideRevision|null
     */
    #[ HydrateWith( HelpGuideRevision::class ) ]
    public null|string|array|HelpGuideRevision $draft ;

    /**
     * Other words people may search the guide with, a list for each language.
     *
     * `keywords` comes from Schema.org, where it may be one {@see DefinedTerm} : read back from a base, a table by language would
     * be taken for one, and the words would be lost. Here it stays as it is.
     *
     * @var string|DefinedTerm|array<string, list<string>>|null
     */
    #[ HydrateAs( PhpType::ARRAY ) ]
    public null|string|DefinedTerm|array $keywords ;

    /**
     * Where a search found its words in the content : a projected array or a hydrated match. Null when they are elsewhere, in the
     * title, the sentence or the keywords.
     *
     * It is worked out when the guides are searched, never stored.
     *
     * @var array<string, mixed>|HelpGuideMatch|null
     */
    #[ HydrateWith( HelpGuideMatch::class ) ]
    public null|array|HelpGuideMatch $match ;

    /**
     * The media the content shows, images above all : for each, a projected array or a hydrated media, whatever its class.
     *
     * The content names a media by its key, and this list gives the address where the reader of the guide finds it. A media that
     * is gone is missing here : the page shows its description instead.
     *
     * It is worked out when the guide is read, never stored.
     *
     * @var array<int, array<string, mixed>|MediaObject>|null
     */
    public ?array $medias ;

    /**
     * Who changed the guide last, whatever changed : a key, a projected array or a person. The date is `modified`.
     *
     * @var string|array<string, mixed>|Person|null
     */
    public null|string|array|Person $modifiedBy ;

    /**
     * The languages in which what is online is behind the first one : it was corrected there, and they were not. Null or empty, none is.
     *
     * @var list<string>|null
     */
    public ?array $outdated ;

    /**
     * Whether the guide is online with changes that wait to be published.
     *
     * @var bool|null
     */
    public ?bool $pending ;

    /**
     * The pages of the application the guide is about, as the application names them. Null or empty, it is about none in
     * particular.
     *
     * @var array<string>|null
     */
    public ?array $places ;

    /**
     * The profiles of accounts that read the guide : keys, projected arrays or hydrated profiles. Null or empty, no profile does.
     *
     * An account is of a profile when it holds its role and is linked to a person of the type it expects.
     *
     * @var array<string|array<string, mixed>|UserProfile>|null
     */
    #[ HydrateWith( UserProfile::class ) ]
    public ?array $profiles ;

    /**
     * Who published what the guide says now : a key, a projected array or a person. The date is `datePublished`.
     *
     * @var string|array<string, mixed>|Person|null
     */
    public null|string|array|Person $publishedBy ;

    /**
     * Whether the guide is kept for the readers it names : those of its `$profiles`, the holders of its `$roles`, and its `$users`.
     *
     * It stays so when the last of them is gone. Nobody reads the guide then, until somebody chooses its readers again : without it,
     * empty lists would open to everybody a guide that was kept for a few.
     *
     * @var bool|null
     */
    public ?bool $restricted ;

    /**
     * The roles whose holders read the guide : keys, projected arrays or hydrated roles. Null or empty, no role does.
     *
     * @var array<string|array<string, mixed>|Role>|null
     */
    #[ HydrateWith( Role::class ) ]
    public ?array $roles ;

    /**
     * The state of the guide, one of {@see \xyz\oihana\schema\enumerations\HelpGuideStatus}.
     *
     * @var string|null
     */
    public ?string $status ;

    /**
     * The accounts that read the guide, beside its profiles and its roles : keys, projected arrays or hydrated users. Null or empty, none
     * is named.
     *
     * @var array<string|array<string, mixed>|User>|null
     */
    #[ HydrateWith( User::class ) ]
    public ?array $users ;
}
