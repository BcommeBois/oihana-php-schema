<?php

namespace xyz\oihana\schema\medias;

use org\schema\Intangible;
use org\schema\Person;

use xyz\oihana\schema\auth\Role;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaShareTrait;
use xyz\oihana\schema\medias\traits\HasMediaShareTerms;

/**
 * The share of a folder or a media of a library with someone who has an account : a user, or all who hold a role.
 *
 * It is an edge, from what is shared (`_from`) to its recipient (`_to`) ; once served, both ends are named, in `object`
 * and `recipient`. What it has in common with a share link comes from {@see HasMediaShareTerms}.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaShare;
 *
 * $share = new MediaShare
 * ([
 *     '_from'               => 'folders/100042' ,
 *     '_to'                 => 'users/100900' ,
 *     MediaShare::CATALOGUE => 'posters' ,
 *     MediaShare::ROLE      => 'contribute' ,
 *     MediaShare::ALL_FILES => false ,
 *     MediaShare::CAN_SHARE => false ,
 *     MediaShare::EXPIRES   => '2030-01-31T00:00:00Z' ,
 * ]);
 * ```
 *
 * @see MediaShareLink
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaShare extends Intangible
{
    use HasMediaShareTerms ,
        MediaShareTrait    ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * Whether the recipient changes every file of the object, not only those they sent.
     *
     * @var bool|null
     */
    public ?bool $allFiles ;

    /**
     * What the caller may do with the share, as a map of flags.
     *
     * @var array<string,bool>|null
     */
    public ?array $can ;

    /**
     * Whether the recipient may share the object in turn.
     *
     * @var bool|null
     */
    public ?bool $canShare ;

    /**
     * Who receives the share, a user or a role : a key, a projected array or a hydrated resource.
     *
     * @var string|array<mixed>|Person|Role|null
     */
    public null|string|array|Person|Role $recipient ;

    /**
     * What the recipient may do with the object (`view`, `contribute`, `manage`).
     *
     * @var string|null
     */
    public ?string $role ;
}
