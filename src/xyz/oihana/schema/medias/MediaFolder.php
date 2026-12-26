<?php

namespace xyz\oihana\schema\medias;

use org\schema\creativeWork\Collection;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaFolderTrait;
use xyz\oihana\schema\medias\traits\HasMediaPlace;
use xyz\oihana\schema\traits\HasColor;

/**
 * A folder of a media library : a collection of media and of other folders, in a catalogue.
 *
 * Its texts come from `Thing` (`name`, `description`), its parent too (`isPartOf`, null at the root of the catalogue) ;
 * its `author` from `CreativeWork` ; its place in the library from {@see HasMediaPlace} ; its `color` from {@see HasColor}.
 *
 * A closed folder (`closed`) is read only by the people it is shared with : neither the rights of its catalogue, nor a
 * share made above it, open it.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\medias\MediaFolder;
 *
 * $folder = new MediaFolder
 * ([
 *     'name'                 => 'Exhibitions' ,
 *     'isPartOf'             => '100042' ,
 *     MediaFolder::ANCESTORS => [ '100042' ] ,
 *     MediaFolder::CATALOGUE => 'posters' ,
 *     MediaFolder::CLOSED    => false ,
 * ]);
 * ```
 *
 * @see MediaCatalogue
 * @see MediaShare
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaFolder extends Collection
{
    use HasColor         ,
        HasMediaPlace    ,
        MediaFolderTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * Whether the folder is closed : what it holds is read only by the people it is shared with, one by one.
     *
     * @var bool|null
     */
    public ?bool $closed ;

    /**
     * The date the folder was last closed. A share link let into it holds for that closing only.
     *
     * @var string|null
     */
    public ?string $closedDate ;

    /**
     * What closing the folder would do, in numbers : how many media it would hide, how many shares it would pause…
     *
     * Computed : given only when a reader asks for it, never stored.
     *
     * @var array<string, int>|null
     */
    public ?array $closing ;

    /**
     * How many files sent through share links wait for the folder : those not examined yet, and those held until someone
     * decides. A file refused is not counted, nor one sent to a folder it holds.
     *
     * Computed : given only to a reader who may see these files, never stored.
     *
     * @var int|null
     */
    public ?int $pendingDeposits ;
}
