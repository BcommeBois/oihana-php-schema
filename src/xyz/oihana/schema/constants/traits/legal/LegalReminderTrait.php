<?php

namespace xyz\oihana\schema\constants\traits\legal;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\legal\LegalReminder} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\LegalTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $reminder[ LegalReminder::OBJECT ] = [ 'personal-data-2' ] ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\legal
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait LegalReminderTrait
{
    /**
     * The versions that waited for the person : their keys, projected arrays or hydrated versions.
     *
     * Related model property:
     *
     * ```php
     * public null|Thing|array|string $object ;
     * ```
     */
    const string OBJECT = 'object' ;
}
