<?php

namespace xyz\oihana\schema\medias;

use org\schema\Intangible;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaResourceTypeTrait;

/**
 * A type of resource that holds media : the books, the albums, the places.
 *
 * Its `_key` is the `resource` of its properties ({@see MediaProperty::$resource}) and the `additionalType` of its links
 * ({@see MediaAttachment}) ; its `alternateName` (from `Thing`) labels it, one text by language.
 *
 * An application declares it in its code, not in its data : it is served to be read, never written.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\medias\MediaResourceType;
 *
 * $type = new MediaResourceType
 * ([
 *     Schema::_KEY              => 'books' ,
 *     Schema::ALTERNATE_NAME    => [ 'en' => 'Books' , 'fr' => 'Livres' ] ,
 *     MediaResourceType::PATH   => '/books' ,
 *     MediaResourceType::FIELDS => [ 'cover' => false , 'photos' => true ] ,
 * ]);
 * ```
 *
 * @see MediaAttachment
 * @see MediaProperty
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaResourceType extends Intangible
{
    use MediaResourceTypeTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The properties the resources of the type show, by name : true for a list of media, false for a single one. A
     * property of the type that is not among them is kept, and never shown.
     *
     * @var array<string,bool>|null
     */
    public ?array $fields ;

    /**
     * The path of the resources of the type in the API : `/books`, whose key completes it.
     *
     * @var string|null
     */
    public ?string $path ;
}
