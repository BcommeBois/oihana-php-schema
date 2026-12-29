<?php

namespace xyz\oihana\schema\constants;

use oihana\reflect\traits\ConstantsTrait;

use xyz\oihana\schema\auth\Service;

/**
 * The state of the account that owns a service, the values of {@see Service::$ownerStatus}.
 *
 * It is not {@see UserStatus}, the state an account keeps : an account that was removed keeps none, and only its
 * services may still tell that it is gone.
 *
 * @package xyz\oihana\schema\constants
 * @category Security
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class ServiceOwnerStatus
{
    use ConstantsTrait ;

    /**
     * The account is active : it does not prevent the service from being used.
     */
    public const string ACTIVE = 'active' ;

    /**
     * The account no longer exists.
     */
    public const string DELETED = 'deleted' ;

    /**
     * The account exists, and may not be used at the moment.
     */
    public const string DISABLED = 'disabled' ;
}
