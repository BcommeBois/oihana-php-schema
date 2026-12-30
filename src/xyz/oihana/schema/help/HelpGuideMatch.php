<?php

namespace xyz\oihana\schema\help;

use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\help\HelpGuideMatchTrait;

/**
 * Where a search found its words in a help guide ({@see HelpGuide}) : the step to open the guide at, and a few words around them.
 *
 * It is worked out when the guides are searched, never stored.
 *
 * ### Example
 *
 * Someone searches `prix` : 22 characters come before the word in the extract, and 26 when it ends.
 *
 * ```php
 * use xyz\oihana\schema\help\HelpGuideMatch;
 *
 * $match = new HelpGuideMatch
 * ([
 *     HelpGuideMatch::HEADING => '4. Ajustez un prix, si besoin' ,
 *     HelpGuideMatch::MARKS   => [ [ 22 , 26 ] ] ,
 *     HelpGuideMatch::TEXT    => '… permet d’imposer un prix ou d’offrir l’article …' ,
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
class HelpGuideMatch extends StructuredValue
{
    use HelpGuideMatchTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The heading of the step the words are in, as the guide shows it. Null when they come before the first one.
     *
     * @var string|null
     */
    public ?string $heading ;

    /**
     * Where the words found are in the extract : for each, where it starts and where it ends, the end not included.
     *
     * The places are counted in UTF-16 units, as the strings of JavaScript are. The list is empty when the words are only in the
     * heading.
     *
     * @var array<int, array{int, int}>|null
     */
    public ?array $marks ;

    /**
     * The extract, a plain text : neither Markdown nor HTML.
     *
     * @var string|null
     */
    public ?string $text ;
}
