<?php

namespace xyz\oihana\schema\constants;

use oihana\reflect\traits\ConstantsTrait;

/**
 * The kind of a text people read or accept.
 *
 * It is the `additionalType` of a {@see \xyz\oihana\schema\legal\LegalDocument}.
 *
 * @package xyz\oihana\schema\constants
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalDocumentType
{
    use ConstantsTrait ;

    /**
     * What a site or an application leaves in the browser.
     */
    public const string COOKIES = 'cookies' ;

    /**
     * The personal data that are kept, why, and for how long.
     */
    public const string PRIVACY = 'privacy' ;

    /**
     * A security rule to follow.
     */
    public const string SECURITY = 'security' ;

    /**
     * Terms of use or of sale.
     */
    public const string TERMS = 'terms' ;
}
