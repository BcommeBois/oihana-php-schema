<?php

namespace xyz\oihana\schema\thesaurus;

use xyz\oihana\schema\constants\traits\thesaurus\HelpSubjectTermTrait;

/**
 * A subject the help guides are sorted under ({@see \xyz\oihana\schema\help\HelpGuide::$about}).
 *
 * It is a {@see ThesaurusTerm} with a place : the subjects are the titles of a help page, and its author chooses their order. An
 * alphabetical one would change with the language.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\thesaurus\HelpSubjectTerm;
 *
 * $subject = new HelpSubjectTerm
 * ([
 *     Schema::NAME              => 'selling' ,
 *     Schema::ALTERNATE_NAME    => [ 'en' => 'Selling' , 'fr' => 'Vendre' ] ,
 *     HelpSubjectTerm::COLOR    => '#22C55E' ,
 *     HelpSubjectTerm::POSITION => 1 ,
 * ]);
 * ```
 *
 * @see ThesaurusTerm
 *
 * @package  xyz\oihana\schema\thesaurus
 * @category Thesaurus
 * @author   Marc Alcaraz (ekameleon)
 * @since    1.6.0
 */
class HelpSubjectTerm extends ThesaurusTerm
{
    use HelpSubjectTermTrait ;

    /**
     * The place of the subject among the others, the lowest first. Null when nobody chose one.
     *
     * @var int|null
     */
    public ?int $position ;
}
