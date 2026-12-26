<?php

namespace xyz\oihana\schema\products;

use org\schema\creativeWork\Certification as SchemaCertification;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\traits\HasColor;
use xyz\oihana\schema\traits\HasIcon;

/**
 * A certification that also says how it is shown : a color and an icon.
 *
 * The {@see SchemaCertification} of Schema.org states an official claim about a product, a service or an organization. A user
 * interface that lists the certifications of a catalog also needs something to draw beside their names, which Schema.org does
 * not model.
 *
 * It stays a `Certification` : whatever is typed on the class of Schema.org, such as `Product::$hasCertification`, accepts it
 * unchanged.
 *
 * The names of its properties are {@see Oihana::COLOR} and {@see Oihana::ICON}.
 *
 * ### Example
 * ```php
 * use xyz\oihana\schema\constants\Oihana;
 * use xyz\oihana\schema\products\Certification;
 *
 * $certification = new Certification
 * ([
 *     'name'        => 'Organic farming' ,
 *     Oihana::COLOR => '#2E7D32' ,
 * ]);
 * ```
 *
 * @see HasColor
 * @see HasIcon
 *
 * @author  Marc Alcaraz (eKameleon)
 * @package xyz\oihana\schema\products
 * @since   1.6.0
 */
class Certification extends SchemaCertification
{
    use HasColor ,
        HasIcon  ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;
}
