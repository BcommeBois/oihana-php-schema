<?php

namespace xyz\oihana\schema\legal;

use oihana\reflect\attributes\HydrateWith;

use org\schema\actions\InformAction;
use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\legal\LegalReminderTrait;

/**
 * A mail that tells a person which texts wait for their answer.
 *
 * One reminder names every text that waits, so that a person receives a single mail.
 *
 * - **Who, and when** *(inherited)* : `agent`, who asked for it ; `startTime`.
 * - **What became of it** *(inherited)* : `actionStatus`, one of {@see \xyz\oihana\schema\constants\LegalReminderStatus}.
 * - **About what** : `object`, the versions that waited.
 *
 * The person it was sent to is the {@see LegalRecipient} it is read with.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\constants\LegalReminderStatus;
 * use xyz\oihana\schema\legal\LegalReminder;
 *
 * $reminder = new LegalReminder
 * ([
 *     Schema::AGENT         => '4200' ,
 *     Schema::START_TIME    => '2030-03-24T09:30:00Z' ,
 *     Schema::ACTION_STATUS => LegalReminderStatus::SENT ,
 *     LegalReminder::OBJECT => [ 'personal-data-2' , 'security-rules-1' ] ,
 * ]);
 * ```
 *
 * @see LegalDocumentVersion
 * @see LegalRecipient
 *
 * @package xyz\oihana\schema\legal
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalReminder extends InformAction
{
    use LegalReminderTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The versions that waited for the person : their keys, projected arrays or hydrated versions.
     *
     * @var Thing|array<string|array<string, mixed>|LegalDocumentVersion>|string|null
     */
    #[ HydrateWith( LegalDocumentVersion::class ) ]
    public null|Thing|array|string $object ;
}
