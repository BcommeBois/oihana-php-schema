<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaShare} schema entity.
 *
 * The names it has in common with a share link come from {@see MediaShareTermsTrait}.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $share[ MediaShare::ROLE ] = 'view' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaShareTrait
{
    use MediaShareTermsTrait ;

    /**
     * Whether the recipient changes every file of the object, not only those they sent.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $allFiles ;
     * ```
     */
    const string ALL_FILES = 'allFiles' ;

    /**
     * What the caller may do with the share, as a map of flags.
     *
     * Related model property:
     *
     * ```php
     * public ?array $can ;
     * ```
     */
    const string CAN = 'can' ;

    /**
     * Whether the recipient may share the object in turn.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $canShare ;
     * ```
     */
    const string CAN_SHARE = 'canShare' ;

    /**
     * Who receives the share, a user or a role : a key, a projected array or a hydrated resource.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person|Role $recipient ;
     * ```
     */
    const string RECIPIENT = 'recipient' ;

    /**
     * What the recipient may do with the object (`view`, `contribute`, `manage`).
     *
     * Related model property:
     *
     * ```php
     * public ?string $role ;
     * ```
     */
    const string ROLE = 'role' ;
}
