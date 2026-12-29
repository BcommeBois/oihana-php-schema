<?php

namespace xyz\oihana\schema\constants\traits\legal;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\legal\LegalRecipient} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\LegalTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $recipient[ LegalRecipient::PENDING ] = true ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait LegalRecipientTrait
{
    /**
     * The last answer of the person to the text, when they gave one that still counts.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|LegalAgreement $agreement ;
     * ```
     */
    const string AGREEMENT = 'agreement' ;

    /**
     * Whether the text waits for an answer of the person.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $pending ;
     * ```
     */
    const string PENDING = 'pending' ;

    /**
     * Whether a reminder may be sent to the person now.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $remindable ;
     * ```
     */
    const string REMINDABLE = 'remindable' ;

    /**
     * The last reminder the person was sent, whatever the text.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|LegalReminder $reminder ;
     * ```
     */
    const string REMINDER = 'reminder' ;
}
