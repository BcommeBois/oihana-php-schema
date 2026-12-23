<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaHistoryAction} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $line[ MediaHistoryAction::PURGE_AT ] = '2030-01-31T00:00:00Z' ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaHistoryActionTrait
{
    /**
     * The date the line is removed.
     *
     * Related model property:
     *
     * ```php
     * public ?string $purgeAt ;
     * ```
     */
    const string PURGE_AT = 'purgeAt' ;
}
