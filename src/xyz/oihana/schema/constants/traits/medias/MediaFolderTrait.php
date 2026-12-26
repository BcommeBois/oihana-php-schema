<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaFolder} schema entity.
 *
 * The names of its place in the library come from {@see MediaPlaceTrait}.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $folder[ MediaFolder::CLOSED ] = true ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaFolderTrait
{
    use MediaPlaceTrait ;

    /**
     * Whether the folder is closed : what it holds is read only by the people it is shared with, one by one.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $closed ;
     * ```
     */
    const string CLOSED = 'closed' ;

    /**
     * The date the folder was last closed. A share link let into it holds for that closing only.
     *
     * Related model property:
     *
     * ```php
     * public ?string $closedDate ;
     * ```
     */
    const string CLOSED_DATE = 'closedDate' ;

    /**
     * What closing the folder would do, in numbers. Computed, never stored.
     *
     * Related model property:
     *
     * ```php
     * public ?array $closing ;
     * ```
     */
    const string CLOSING = 'closing' ;

    /**
     * A display color for the folder, expressed as a `#RRGGBB` hex string.
     *
     * Related model property:
     *
     * ```php
     * public ?string $color ;
     * ```
     */
    const string COLOR = 'color' ;

    /**
     * How many files sent through share links wait for the folder. Computed, never stored.
     *
     * Related model property:
     *
     * ```php
     * public ?int $pendingDeposits ;
     * ```
     */
    const string PENDING_DEPOSITS = 'pendingDeposits' ;
}
