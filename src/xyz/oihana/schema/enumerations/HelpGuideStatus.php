<?php

namespace xyz\oihana\schema\enumerations;

use org\schema\enumerations\StatusEnumeration;

/**
 * The state of a help guide : the `status` of a {@see \xyz\oihana\schema\help\HelpGuide}.
 *
 * | Constant    | Description                          | Value                                                 |
 * |-------------|--------------------------------------|-------------------------------------------------------|
 * | DRAFT       | Never published.                     | https://schema.oihana.xyz/HelpGuideStatus#Draft       |
 * | PUBLISHED   | Online.                              | https://schema.oihana.xyz/HelpGuideStatus#Published   |
 * | UNPUBLISHED | Published before, now taken offline. | https://schema.oihana.xyz/HelpGuideStatus#Unpublished |
 *
 * Changes that wait to be published are not a state : an online guide stays online meanwhile. They are told by
 * {@see \xyz\oihana\schema\help\HelpGuide::$pending}.
 *
 * @author  Marc Alcaraz (ekameleon)
 * @package xyz\oihana\schema\enumerations
 * @since   1.6.0
 */
class HelpGuideStatus extends StatusEnumeration
{
    /**
     * Never published : its readers do not know it exists.
     */
    public const string DRAFT = 'https://schema.oihana.xyz/HelpGuideStatus#Draft' ;

    /**
     * Online : its readers see it.
     */
    public const string PUBLISHED = 'https://schema.oihana.xyz/HelpGuideStatus#Published' ;

    /**
     * Published before, now taken offline. What it said is kept, and it may be put online again.
     */
    public const string UNPUBLISHED = 'https://schema.oihana.xyz/HelpGuideStatus#Unpublished' ;
}
