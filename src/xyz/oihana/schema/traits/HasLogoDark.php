<?php

namespace xyz\oihana\schema\traits;

use oihana\reflect\attributes\HydrateWith;

use xyz\oihana\schema\medias\ImageObject;

/**
 * Provides an optional logo for a dark background, beside the `logo` of a schema entity : an image of a media library.
 *
 * The `logo` is the main one, and often the only one. The other is there when the first cannot be read on a dark background :
 * a user interface shows `logoDark` in its dark theme, and `logo` when there is none.
 *
 * It is composed by the companies ({@see \xyz\oihana\schema\organizations\Company}, and with it the customer, the provider,
 * the subsidiary and the affiliate) and by the settings of an interface ({@see \xyz\oihana\schema\InterfaceSettings}).
 *
 * The constant of its name, `LOGO_DARK`, lives in {@see \xyz\oihana\schema\constants\traits\organizations\Company} and in
 * {@see \xyz\oihana\schema\constants\traits\InterfaceSettingsTrait} ; both give {@see \xyz\oihana\schema\constants\Oihana::LOGO_DARK}.
 *
 * @package xyz\oihana\schema\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HasLogoDark
{
    /**
     * The logo shown on a dark background : an AQL-projected associative array or a hydrated {@see ImageObject} ; null when
     * the `logo` serves for both.
     *
     * Example:
     * ```php
     * $company->logoDark = new ImageObject([ 'name' => 'logo-dark.svg' , 'encodingFormat' => 'image/svg+xml' ]) ;
     * ```
     *
     * @var array<string, mixed>|ImageObject|null
     */
    #[ HydrateWith( ImageObject::class ) ]
    public null|array|ImageObject $logoDark ;
}
