<?php

namespace xyz\oihana\schema\constants\traits;

use xyz\oihana\schema\constants\traits\help\HelpGuideMatchTrait;
use xyz\oihana\schema\constants\traits\help\HelpGuideRevisionTrait;
use xyz\oihana\schema\constants\traits\help\HelpGuideTrait;
use xyz\oihana\schema\constants\traits\help\HelpUnansweredSearchTrait;

/**
 * The property names of the help guides, of what they say, of where a search found its words and of the searches without an answer.
 *
 * @package xyz\oihana\schema\constants\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HelpTrait
{
    use HelpGuideMatchTrait       ,
        HelpGuideRevisionTrait    ,
        HelpGuideTrait            ,
        HelpUnansweredSearchTrait ;
}
