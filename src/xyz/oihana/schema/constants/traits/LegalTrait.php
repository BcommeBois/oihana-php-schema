<?php

namespace xyz\oihana\schema\constants\traits;

use xyz\oihana\schema\constants\traits\legal\LegalDocumentTrait;
use xyz\oihana\schema\constants\traits\legal\LegalDocumentVersionTrait;

/**
 * The property names of the texts people read or accept, and of their versions.
 *
 * @package xyz\oihana\schema\constants\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait LegalTrait
{
    use LegalDocumentTrait        ,
        LegalDocumentVersionTrait ;
}
