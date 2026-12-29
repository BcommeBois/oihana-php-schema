<?php

namespace xyz\oihana\schema\constants;

use oihana\reflect\traits\ConstantsTrait;

/**
 * What became of the mail of a reminder.
 *
 * It is the `actionStatus` of a {@see \xyz\oihana\schema\legal\LegalReminder}.
 *
 * @package xyz\oihana\schema\constants
 * @category Legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class LegalReminderStatus
{
    use ConstantsTrait ;

    /**
     * The mail did not leave : the person was not reminded.
     */
    public const string FAILED = 'failed' ;

    /**
     * The mail is about to leave.
     */
    public const string PENDING = 'pending' ;

    /**
     * The mail left. It does not tell that it was read.
     */
    public const string SENT = 'sent' ;
}
