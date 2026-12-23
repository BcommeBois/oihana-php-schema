<?php

namespace org\schema\creativeWork\medias ;

use org\schema\creativeWork\MediaObject;
use org\schema\PropertyValue;

/**
 * An image object file representation.
 */
class ImageObject extends MediaObject
{
    /**
     * The caption of the item.
     */
    public ?string $caption ;

    /**
     * The exif data of the item : a text, a property and its value, or a list of them.
     * @var null|string|array|PropertyValue
     */
    public null|string|array|PropertyValue $exifData ;

    /**
     * The thumbnail of the item : its address, an image, or the list of its copies.
     * @var string|object|array|null
     */
    public string|object|array|null $thumbnail ;
}


