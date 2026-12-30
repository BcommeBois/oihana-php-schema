<?php

namespace xyz\oihana\schema\constants\traits;

use xyz\oihana\schema\constants\traits\help\HelpGuideRevisionTrait;
use xyz\oihana\schema\constants\traits\help\HelpGuideTrait;

/**
 * The property names of the help guides and of what they say.
 *
 * @package xyz\oihana\schema\constants\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HelpTrait
{
    use HelpGuideRevisionTrait ,
        HelpGuideTrait         ;
}
