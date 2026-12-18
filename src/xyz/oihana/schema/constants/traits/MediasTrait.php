<?php

namespace xyz\oihana\schema\constants\traits;

use xyz\oihana\schema\constants\traits\medias\MediaCatalogueTrait;
use xyz\oihana\schema\constants\traits\medias\MediaPropertyTrait;
use xyz\oihana\schema\constants\traits\medias\MediaSizeTrait;
use xyz\oihana\schema\constants\traits\medias\MediaStorageTrait;

/**
 * The property names of the media library : its storages, its catalogues, the sizes of their copies and the
 * properties of the resources that hold media.
 *
 * @package xyz\oihana\schema\constants\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
trait MediasTrait
{
    use MediaCatalogueTrait ,
        MediaPropertyTrait  ,
        MediaSizeTrait      ,
        MediaStorageTrait   ;
}
