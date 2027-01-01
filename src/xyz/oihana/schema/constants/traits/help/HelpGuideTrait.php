<?php

namespace xyz\oihana\schema\constants\traits\help;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\help\HelpGuide} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\HelpTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $guide[ HelpGuide::PLACES ] = [ 'basket' , 'quotes' ] ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\help
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HelpGuideTrait
{
    /**
     * The subject of the guide : its key, a projected array or a hydrated term.
     *
     * Related model property:
     *
     * ```php
     * public string|object|array|null $about ;
     * ```
     */
    const string ABOUT = 'about' ;

    /**
     * The buttons of the application that what is online shows, as the application names them.
     *
     * Related model property:
     *
     * ```php
     * public ?array $buttons ;
     * ```
     */
    const string BUTTONS = 'buttons' ;

    /**
     * The color a user interface shows the guide with, a `#RRGGBB` string.
     *
     * Related model property:
     *
     * ```php
     * public ?string $color ;
     * ```
     */
    const string COLOR = 'color' ;

    /**
     * What is being written, never shown to the readers : a projected array or a hydrated revision. Null when nothing is.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|HelpGuideRevision $draft ;
     * ```
     */
    const string DRAFT = 'draft' ;

    /**
     * The icon a user interface shows the guide with, an image of a media library.
     *
     * Related model property:
     *
     * ```php
     * public null|array|ImageObject $icon ;
     * ```
     */
    const string ICON = 'icon' ;

    /**
     * Other words people may search the guide with, a list for each language.
     *
     * Related model property:
     *
     * ```php
     * public null|string|DefinedTerm|array $keywords ;
     * ```
     */
    const string KEYWORDS = 'keywords' ;

    /**
     * Where a search found its words in the content : a projected array or a hydrated match. Null when they are elsewhere.
     *
     * Related model property:
     *
     * ```php
     * public null|array|HelpGuideMatch $match ;
     * ```
     */
    const string MATCH = 'match' ;

    /**
     * The media its content shows, each with its key and its addresses.
     *
     * Related model property:
     *
     * ```php
     * public ?array $medias ;
     * ```
     */
    const string MEDIAS = 'medias' ;

    /**
     * Who changed the guide last : a key, a projected array or a person. The date is `modified`.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $modifiedBy ;
     * ```
     */
    const string MODIFIED_BY = 'modifiedBy' ;

    /**
     * The languages in which what is online is behind the first one.
     *
     * Related model property:
     *
     * ```php
     * public ?array $outdated ;
     * ```
     */
    const string OUTDATED = 'outdated' ;

    /**
     * Whether the guide is online with changes that wait to be published.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $pending ;
     * ```
     */
    const string PENDING = 'pending' ;

    /**
     * The pages of the application the guide is about, as the application names them.
     *
     * Related model property:
     *
     * ```php
     * public ?array $places ;
     * ```
     */
    const string PLACES = 'places' ;

    /**
     * The profiles of accounts that read the guide : keys, projected arrays or hydrated profiles.
     *
     * Related model property:
     *
     * ```php
     * public ?array $profiles ;
     * ```
     */
    const string PROFILES = 'profiles' ;

    /**
     * Who published what the guide says now : a key, a projected array or a person. The date is `datePublished`.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $publishedBy ;
     * ```
     */
    const string PUBLISHED_BY = 'publishedBy' ;

    /**
     * Whether the guide is kept for the readers it names. It stays so when the last of them is gone : nobody reads it then.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $restricted ;
     * ```
     */
    const string RESTRICTED = 'restricted' ;

    /**
     * The roles whose holders read the guide : keys, projected arrays or hydrated roles.
     *
     * Related model property:
     *
     * ```php
     * public ?array $roles ;
     * ```
     */
    const string ROLES = 'roles' ;

    /**
     * The state of the guide, one of {@see \xyz\oihana\schema\enumerations\HelpGuideStatus}.
     *
     * Related model property:
     *
     * ```php
     * public ?string $status ;
     * ```
     */
    const string STATUS = 'status' ;

    /**
     * The accounts that read the guide, beside its profiles and its roles : keys, projected arrays or hydrated users.
     *
     * Related model property:
     *
     * ```php
     * public ?array $users ;
     * ```
     */
    const string USERS = 'users' ;
}
