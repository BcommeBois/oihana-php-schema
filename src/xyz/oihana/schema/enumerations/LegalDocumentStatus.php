<?php

namespace xyz\oihana\schema\enumerations;

use org\schema\enumerations\StatusEnumeration;

/**
 * The state of a text people read or accept, and of its versions : the `creativeWorkStatus` of a
 * {@see \xyz\oihana\schema\legal\LegalDocument} and of a {@see \xyz\oihana\schema\legal\LegalDocumentVersion}.
 *
 * | Constant  | Description                           | Value                                                   |
 * |-----------|---------------------------------------|---------------------------------------------------------|
 * | CANCELLED | Published by mistake, then cancelled. | https://schema.oihana.xyz/LegalDocumentStatus#Cancelled |
 * | DRAFT     | Being written.                        | https://schema.oihana.xyz/LegalDocumentStatus#Draft     |
 * | PUBLISHED | In force, or waiting for its date.    | https://schema.oihana.xyz/LegalDocumentStatus#Published |
 * | REPLACED  | A later version is in force.          | https://schema.oihana.xyz/LegalDocumentStatus#Replaced  |
 * | RETIRED   | The text itself is no longer used.    | https://schema.oihana.xyz/LegalDocumentStatus#Retired   |
 *
 * @author  Marc Alcaraz (ekameleon)
 * @package xyz\oihana\schema\enumerations
 * @since   1.6.0
 */
class LegalDocumentStatus extends StatusEnumeration
{
    /**
     * Published by mistake, then cancelled. It counts no more, and the version before is in force again.
     */
    public const string CANCELLED = 'https://schema.oihana.xyz/LegalDocumentStatus#Cancelled' ;

    /**
     * Being written. Its readers do not see it, and it may still be changed or removed.
     */
    public const string DRAFT = 'https://schema.oihana.xyz/LegalDocumentStatus#Draft' ;

    /**
     * Published : in force, or waiting for the date it comes into force. It is never changed again.
     */
    public const string PUBLISHED = 'https://schema.oihana.xyz/LegalDocumentStatus#Published' ;

    /**
     * A later version is in force. It stays readable, in the history.
     */
    public const string REPLACED = 'https://schema.oihana.xyz/LegalDocumentStatus#Replaced' ;

    /**
     * The text itself is no longer used : it asks nothing of anybody any more. It is the state of a text, never of a version.
     */
    public const string RETIRED = 'https://schema.oihana.xyz/LegalDocumentStatus#Retired' ;
}
