<?php

namespace xyz\oihana\schema\constants;

use oihana\reflect\traits\ConstantsTrait;

/**
 * How a version of a text is put before its readers, from the lightest to the strictest.
 *
 * It is the `strategy` of a {@see \xyz\oihana\schema\legal\LegalDocumentVersion}.
 *
 * @package xyz\oihana\schema\constants
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalStrategy
{
    use ConstantsTrait ;

    /**
     * Nothing is shown : the text is there for those who look for it.
     */
    public const string AVAILABLE = 'available' ;

    /**
     * A reminder until the `deadline` of the version. After that date, it no longer closes.
     */
    public const string DEADLINE = 'deadline' ;

    /**
     * The text must be read or accepted before anything else.
     */
    public const string IMMEDIATE = 'immediate' ;

    /**
     * A reminder that can be closed, and comes back until the text is read or accepted.
     */
    public const string REMINDER = 'reminder' ;
}
