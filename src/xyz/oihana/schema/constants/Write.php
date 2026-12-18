<?php

namespace xyz\oihana\schema\constants;

use oihana\reflect\traits\ConstantsTrait;

/**
 * The keys describing one writable field of a write surface — the `writes` map a resource serves, per HTTP verb,
 * from field name to descriptor.
 *
 * A descriptor answers what an interface needs to draw the field, and nothing more :
 *
 * ```php
 * use xyz\oihana\schema\constants\Write;
 *
 * $writes =
 * [
 *     'post'  => [ 'name'          => [ Write::TYPE => 'string' , Write::REQUIRED => true ] ] ,
 *     'patch' => [ 'alternateName' => [ Write::TYPE => 'i18n'   , Write::ERASABLE => true ] ] ,
 *     'delete' => [] ,
 * ] ;
 * ```
 *
 * The map draws its meaning from the **presence** of its keys : a verb key on an empty value is a verb with no body,
 * an absent verb key is a verb not exposed, an empty map is a read-only resource. A key of a descriptor states a
 * capability and is absent when the capability is : no `required` means the field may be omitted, no `erasable` means
 * a `null` takes nothing back.
 *
 * Permissions answer **who** may write ; the write surface answers **what** a write honors.
 *
 * @package xyz\oihana\schema\constants
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.5.0
 */
class Write
{
    use ConstantsTrait ;

    /**
     * The value the server poses when the caller sends nothing — a creation form pre-fills it.
     */
    public const string DEFAULT = 'default' ;

    /**
     * Whether an explicit `null` takes the value back. Absent when it does not.
     */
    public const string ERASABLE = 'erasable' ;

    /**
     * Whether the field may not be omitted. Absent when it may be.
     */
    public const string REQUIRED = 'required' ;

    /**
     * What the field holds — `string`, `i18n`, `bool`, `int`, … — which picks the widget of the form.
     */
    public const string TYPE = 'type' ;
}
