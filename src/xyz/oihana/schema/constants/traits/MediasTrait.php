<?php

namespace xyz\oihana\schema\constants\traits;

use xyz\oihana\schema\constants\traits\medias\MediaAttachmentTrait;
use xyz\oihana\schema\constants\traits\medias\MediaCaptureTrait;
use xyz\oihana\schema\constants\traits\medias\MediaCatalogueTrait;
use xyz\oihana\schema\constants\traits\medias\MediaConversionTrait;
use xyz\oihana\schema\constants\traits\medias\MediaDepositTrait;
use xyz\oihana\schema\constants\traits\medias\MediaFolderTrait;
use xyz\oihana\schema\constants\traits\medias\MediaHistoryActionTrait;
use xyz\oihana\schema\constants\traits\medias\MediaPropertyTrait;
use xyz\oihana\schema\constants\traits\medias\MediaRecordTrait;
use xyz\oihana\schema\constants\traits\medias\MediaResourceTypeTrait;
use xyz\oihana\schema\constants\traits\medias\MediaShareEventTrait;
use xyz\oihana\schema\constants\traits\medias\MediaShareLinkTrait;
use xyz\oihana\schema\constants\traits\medias\MediaShareTrait;
use xyz\oihana\schema\constants\traits\medias\MediaSizeTrait;
use xyz\oihana\schema\constants\traits\medias\MediaStorageTrait;

/**
 * The property names of the media library : its storages, its catalogues, the sizes of their copies, what is made on the
 * spot in them, the images they keep in another type, its media, its folders, their shares, the files deposited through
 * them, its journals, the types of resource that hold media, and their properties.
 *
 * @package xyz\oihana\schema\constants\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
trait MediasTrait
{
    use MediaAttachmentTrait    ,
        MediaCaptureTrait       ,
        MediaCatalogueTrait     ,
        MediaConversionTrait    ,
        MediaDepositTrait       ,
        MediaFolderTrait        ,
        MediaHistoryActionTrait ,
        MediaPropertyTrait      ,
        MediaRecordTrait        ,
        MediaResourceTypeTrait  ,
        MediaShareEventTrait    ,
        MediaShareLinkTrait     ,
        MediaShareTrait         ,
        MediaSizeTrait          ,
        MediaStorageTrait       ;
}
