<?php

namespace xyz\oihana\schema\legal;

use oihana\reflect\attributes\HydrateWith;

use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\constants\traits\legal\LegalRecipientTrait;

/**
 * A person a text is for, and where they are with it.
 *
 * Read by who follows a text, to remind those who did not answer. It is an account, as {@see User} describes it, with what is
 * computed for one text when the list is read : nothing here is stored.
 *
 * - **Who** *(inherited)* : `givenName`, `familyName` ; `activated`, false for a person who never came.
 * - **Their answer** : `pending`, whether the text waits for one ; `agreement`, the last one that still counts.
 * - **Their reminder** : `reminder`, the last one ; `remindable`, whether another may leave now.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\legal\LegalRecipient;
 *
 * $recipient = new LegalRecipient
 * ([
 *     Schema::GIVEN_NAME         => 'Ada' ,
 *     LegalRecipient::ACTIVATED  => true ,
 *     LegalRecipient::PENDING    => true ,
 *     LegalRecipient::REMINDABLE => true ,
 * ]);
 * ```
 *
 * @see LegalAgreement
 * @see LegalReminder
 *
 * @package xyz\oihana\schema\legal
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalRecipient extends User
{
    use LegalRecipientTrait ;

    /**
     * The last answer of the person to the text, when they gave one that still counts : a key, a projected array or a hydrated
     * answer.
     *
     * @var string|array<string, mixed>|LegalAgreement|null
     */
    #[ HydrateWith( LegalAgreement::class ) ]
    public null|string|array|LegalAgreement $agreement ;

    /**
     * Whether the text waits for an answer of the person.
     *
     * @var bool|null
     */
    public ?bool $pending ;

    /**
     * Whether a reminder may be sent to the person now : the text waits for them, they came at least once, and they were not
     * reminded a short time ago.
     *
     * @var bool|null
     */
    public ?bool $remindable ;

    /**
     * The last reminder the person was sent, whatever the text : a key, a projected array or a hydrated reminder.
     *
     * @var string|array<string, mixed>|LegalReminder|null
     */
    #[ HydrateWith( LegalReminder::class ) ]
    public null|string|array|LegalReminder $reminder ;
}
