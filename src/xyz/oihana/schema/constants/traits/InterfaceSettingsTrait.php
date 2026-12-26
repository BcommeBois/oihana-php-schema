<?php

namespace xyz\oihana\schema\constants\traits;

/**
 * Defines the property names of the {@see \xyz\oihana\schema\InterfaceSettings} schema entity.
 *
 * Aggregated into the global {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $settings[ InterfaceSettingsTrait::LOGO_DARK ] = null ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait InterfaceSettingsTrait
{
    /**
     * The logo at the head of the e-mails.
     *
     * Related model property:
     *
     * ```php
     * public null|array|ImageObject $emailLogo ;
     * ```
     */
    const string EMAIL_LOGO = 'emailLogo' ;

    /**
     * The logo of the application.
     *
     * Related model property:
     *
     * ```php
     * public null|array|ImageObject $logo ;
     * ```
     */
    const string LOGO = 'logo' ;

    /**
     * The logo shown on a dark background.
     *
     * Related model property:
     *
     * ```php
     * public null|array|ImageObject $logoDark ;
     * ```
     */
    const string LOGO_DARK = 'logoDark' ;
}
