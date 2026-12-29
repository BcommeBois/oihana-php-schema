<?php

namespace xyz\oihana\schema\constants\traits;

use xyz\oihana\schema\constants\traits\auth\ApplicationTrait;
use xyz\oihana\schema\constants\traits\auth\InvitationTrait;
use xyz\oihana\schema\constants\traits\auth\KeyfileTrait;
use xyz\oihana\schema\constants\traits\auth\KnownDeviceTrait;
use xyz\oihana\schema\constants\traits\auth\OAuthClientTrait;
use xyz\oihana\schema\constants\traits\auth\PasswordResetTrait;
use xyz\oihana\schema\constants\traits\auth\PendingRevocationTrait;
use xyz\oihana\schema\constants\traits\auth\PermissionTrait;
use xyz\oihana\schema\constants\traits\auth\PolicyTrait;
use xyz\oihana\schema\constants\traits\auth\RoleTrait;
use xyz\oihana\schema\constants\traits\auth\ServiceTrait;
use xyz\oihana\schema\constants\traits\auth\SessionTrait;
use xyz\oihana\schema\constants\traits\auth\UserTrait;
use xyz\oihana\schema\constants\traits\auth\WebApplicationTrait;
use xyz\oihana\schema\constants\traits\auth\WebAPITrait;

/**
 * The enumeration of all auth properties.
 *
 * @package xyz\oihana\schema\constants\traits
 * @author  Marc Alcaraz
 * @since   1.0.0
 */
trait AuthTrait
{
    use ApplicationTrait ,
        KeyfileTrait ,
        KnownDeviceTrait ,
        InvitationTrait ,
        OAuthClientTrait ,
        PasswordResetTrait ,
        PendingRevocationTrait ,
        PermissionTrait ,
        PolicyTrait ,
        RoleTrait ,
        ServiceTrait ,
        SessionTrait ,
        UserTrait ,
        WebAPITrait ,
        WebApplicationTrait ;
}