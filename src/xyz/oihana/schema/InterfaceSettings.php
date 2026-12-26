<?php

namespace xyz\oihana\schema;

use oihana\reflect\attributes\HydrateWith;

use org\schema\Intangible;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\InterfaceSettingsTrait;
use xyz\oihana\schema\medias\ImageObject;

/**
 * The settings of the interface of an application : the images it is known by, chosen in its data rather than written in its code.
 *
 * An application has one. The sign-in page shows it before anyone is signed in : it holds only what everybody may read.
 *
 * Each image is the image itself, not its address, as {@see \xyz\oihana\schema\traits\HasIcon} does for an icon : it tells its type of
 * file and its size.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\InterfaceSettings;
 * use xyz\oihana\schema\medias\ImageObject;
 *
 * $settings = new InterfaceSettings
 * ([
 *     Schema::_KEY                  => 'interface' ,
 *     InterfaceSettings::LOGO       => new ImageObject([ 'name' => 'logo.svg' , 'encodingFormat' => 'image/svg+xml' ]) ,
 *     InterfaceSettings::LOGO_DARK  => null ,
 *     InterfaceSettings::EMAIL_LOGO => new ImageObject([ 'name' => 'logo.png' , 'encodingFormat' => 'image/png' ]) ,
 * ]);
 * ```
 *
 * @package xyz\oihana\schema
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class InterfaceSettings extends Intangible
{
    use InterfaceSettingsTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The logo at the head of the e-mails : an associative array or a hydrated {@see ImageObject}. Few mail readers show a SVG.
     *
     * @var array<string, mixed>|ImageObject|null
     */
    #[ HydrateWith( ImageObject::class ) ]
    public null|array|ImageObject $emailLogo ;

    /**
     * The logo of the application : an associative array or a hydrated {@see ImageObject}.
     *
     * @var array<string, mixed>|ImageObject|null
     */
    #[ HydrateWith( ImageObject::class ) ]
    public null|array|ImageObject $logo ;

    /**
     * The logo shown on a dark background : an associative array or a hydrated {@see ImageObject} ; null when
     * {@see self::$logo} serves for both.
     *
     * @var array<string, mixed>|ImageObject|null
     */
    #[ HydrateWith( ImageObject::class ) ]
    public null|array|ImageObject $logoDark ;
}
