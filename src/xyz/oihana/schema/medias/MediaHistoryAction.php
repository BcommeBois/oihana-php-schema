<?php

namespace xyz\oihana\schema\medias;

use org\schema\actions\CheckAction;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaHistoryActionTrait;

/**
 * A line of the history of a media library : what a check measured of a catalogue or a storage — the room it takes, the
 * room it leaves.
 *
 * Its kind is its `additionalType`, what was checked its `object`, what was measured its `result`, its moment its
 * `startTime`.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaHistoryAction;
 *
 * $line = new MediaHistoryAction
 * ([
 *     'additionalType'             => 'room' ,
 *     'object'                     => [ '@type' => 'MediaStorage' , 'id' => 'archive' ] ,
 *     'result'                     => [ 'freeBytes' => 26843545600 , 'usedBytes' => 10737418240 ] ,
 *     'startTime'                  => '2030-01-15T03:30:00Z' ,
 *     MediaHistoryAction::PURGE_AT => '2032-01-15T03:30:00Z' ,
 * ]);
 * ```
 *
 * @see MediaCatalogue
 * @see MediaStorage
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaHistoryAction extends CheckAction
{
    use MediaHistoryActionTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The date the line is removed.
     *
     * @var string|null
     */
    public ?string $purgeAt ;
}
