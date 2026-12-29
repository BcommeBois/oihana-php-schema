<?php

namespace xyz\oihana\schema\constants\traits\auth;

/**
 * The enumeration of the properties of a KnownDevice.
 *
 * Its dates are those of every Thing : `created`, the first use, and `modified`, the last one.
 *
 * @package xyz\oihana\schema\constants\traits\auth
 * @author  Marc Alcaraz
 * @since   1.6.0
 */
trait KnownDeviceTrait
{
    /**
     * The name of the browser, without its version.
     */
    public const string BROWSER = 'browser' ;

    /**
     * The type of the device : `desktop`, `mobile`, `tablet`, `bot` or `unknown`.
     */
    public const string DEVICE_TYPE = 'deviceType' ;

    /**
     * When the device is forgotten, unless it is used again.
     */
    public const string EXPIRES_AT = 'expiresAt' ;

    /**
     * The name of the operating system, without its version.
     */
    public const string OS = 'os' ;

    /**
     * The key of the user who used the device.
     */
    public const string USER_ID = 'userId' ;
}
