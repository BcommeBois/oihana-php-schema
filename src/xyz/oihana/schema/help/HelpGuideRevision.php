<?php

namespace xyz\oihana\schema\help;

use oihana\reflect\attributes\HydrateAs;
use oihana\reflect\enums\PhpType;

use org\schema\creativeWork\DigitalDocument;
use org\schema\creativeWork\MediaObject;
use org\schema\DefinedTerm;
use org\schema\Person;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\help\HelpGuideRevisionTrait;

/**
 * What a help guide ({@see HelpGuide}) says at a given moment : its draft, or something it said before.
 *
 * - **What it says** : `alternateName`, its title ; `description`, one sentence ; `text`, its content ; `keywords`, other words
 *   people may search it with. Each is told by language. `inLanguage` tells the languages it is written in.
 * - **What it shows** : `medias`, the images its content names, with the addresses where who reads it finds them.
 * - **Being written**, it is the `draft` of its guide : `author` wrote it last, and `modified` tells when.
 * - **Published**, it tells when with `datePublished`, and by whom with `publishedBy`.
 *
 * It has neither a number nor a date it comes into force, unlike the version of a text people accept
 * ({@see \xyz\oihana\schema\legal\LegalDocumentVersion}) : a guide is corrected freely, and only the last contents are kept, to go
 * back to one of them. Its guide is `isPartOf`.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\help\HelpGuideRevision;
 *
 * $revision = new HelpGuideRevision
 * ([
 *     Schema::IS_PART_OF              => 'from-basket-to-quote' ,
 *     Schema::ALTERNATE_NAME          => [ 'en' => 'From the basket to the quote' , 'fr' => 'Du panier au devis' ] ,
 *     Schema::TEXT                    => [ 'en' => '## Open the basket' , 'fr' => '## Ouvrez le panier' ] ,
 *     Schema::KEYWORDS                => [ 'en' => [ 'offer' ] , 'fr' => [ 'offre' , 'proposition' ] ] ,
 *     Schema::DATE_PUBLISHED          => '2030-03-16T08:12:00Z' ,
 *     HelpGuideRevision::PUBLISHED_BY => '4242' ,
 * ]);
 * ```
 *
 * @see HelpGuide
 *
 * @package xyz\oihana\schema\help
 * @category Help
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class HelpGuideRevision extends DigitalDocument
{
    use HelpGuideRevisionTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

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
     * The media the content shows, images above all : for each, a projected array or a hydrated media, whatever its class.
     *
     * The content names a media by its key, and this list gives the address where who reads it finds it. A media that
     * is gone is missing here : the page shows its description instead.
     *
     * It is worked out when the content is read, never stored.
     *
     * @var array<int, array<string, mixed>|MediaObject>|null
     */
    public ?array $medias ;

    /**
     * Who published it : a key, a projected array or a person. Null on a draft. The date is `datePublished`.
     *
     * @var string|array<string, mixed>|Person|null
     */
    public null|string|array|Person $publishedBy ;
}
