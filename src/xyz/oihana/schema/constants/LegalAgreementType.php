<?php

namespace xyz\oihana\schema\constants;

use oihana\reflect\traits\ConstantsTrait;

/**
 * What a text asks of its readers.
 *
 * It is the `agreementType` of a {@see \xyz\oihana\schema\legal\LegalDocument}.
 *
 * @package xyz\oihana\schema\constants
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalAgreementType
{
    use ConstantsTrait ;

    /**
     * To accept it : a contract, such as terms of use. Without it, there is no access.
     */
    public const string ACCEPT = 'accept' ;

    /**
     * To say they have read it : some information, or a rule. It is a fact, not a consent.
     */
    public const string READ = 'read' ;
}
