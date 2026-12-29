<?php

namespace xyz\oihana\schema\auth;

use xyz\oihana\schema\constants\traits\auth\KnownDeviceTrait;

use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;

/**
 * A device a user already signed in from : it tells whether the next session comes from one never seen
 * ({@see Session::$newDevice}).
 *
 * A device is a browser, an operating system and a type of device, without any version : an update of the browser does not make
 * a new device. Two people who use the same browser on the same system are not told apart, and neither is an intruder who does :
 * it is a hint, not a protection.
 *
 * It holds neither the IP address nor the whole `User-Agent`. `created` is the first use, `modified` the last one, and
 * `$expiresAt` the date it is forgotten.
 *
 * ```php
 * use xyz\oihana\schema\auth\KnownDevice;
 * use xyz\oihana\schema\constants\http\DeviceType;
 *
 * $device = new KnownDevice
 * ([
 *     KnownDevice::USER_ID     => '4242' ,
 *     KnownDevice::BROWSER     => 'Firefox' ,
 *     KnownDevice::OS          => 'Windows' ,
 *     KnownDevice::DEVICE_TYPE => DeviceType::DESKTOP ,
 *     KnownDevice::EXPIRES_AT  => '2027-12-29T14:05:00Z' ,
 * ]) ;
 * ```
 *
 * @package xyz\oihana\schema\auth
 * @author  Marc Alcaraz
 * @since   1.6.0
 */
class KnownDevice extends Thing
{
    use KnownDeviceTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The name of the browser, without its version. Null when it was not recognized.
     *
     * @var string|null
     */
    public string|null $browser ;

    /**
     * The type of the device, one of {@see \xyz\oihana\schema\constants\http\DeviceType}.
     *
     * @var string|null
     */
    public string|null $deviceType ;

    /**
     * When the device is forgotten, unless it is used again (ISO 8601).
     *
     * @var string|null
     */
    public string|null $expiresAt ;

    /**
     * The name of the operating system, without its version. Null when it was not recognized.
     *
     * @var string|null
     */
    public string|null $os ;

    /**
     * The key of the user who used the device.
     *
     * @var string|null
     */
    public string|null $userId ;
}
