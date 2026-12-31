<?php

namespace xyz\oihana\schema\help;

use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\help\HelpUnansweredSearchTrait;

/**
 * A search that no help guide ({@see HelpGuide}) answers : it tells which guide to write next, or which word an existing one lacks.
 *
 * There is one for the same words, however many times they are searched. It tells neither who searched nor at what time : these
 * dates are days.
 *
 * ### Example
 *
 * ```php
 * use xyz\oihana\schema\help\HelpUnansweredSearch;
 *
 * $search = new HelpUnansweredSearch
 * ([
 *     HelpUnansweredSearch::SEARCH        => 'refaire facture' ,
 *     HelpUnansweredSearch::COUNT         => 12 ,
 *     HelpUnansweredSearch::LAST_SEARCHED => '2030-01-14' ,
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
class HelpUnansweredSearch extends Thing
{
    use HelpUnansweredSearchTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * How many times these words were searched.
     *
     * @var int|null
     */
    public ?int $count ;

    /**
     * When the search is forgotten, unless it is made again (ISO 8601).
     *
     * @var string|null
     */
    public ?string $expiresAt ;

    /**
     * The day of the last search, without the time (ISO 8601).
     *
     * @var string|null
     */
    public ?string $lastSearched ;

    /**
     * The words searched, without those that say nothing (`how`, `a`), separated by spaces.
     *
     * @var string|null
     */
    public ?string $search ;
}
