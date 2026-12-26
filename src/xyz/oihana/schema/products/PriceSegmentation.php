<?php

namespace xyz\oihana\schema\products;

use org\schema\QuantitativeValue;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\traits\HasColor;
use xyz\oihana\schema\traits\HasIcon;

/**
 * Represents a segmentation of price values derived from a quantitative value.
 *
 * It also says how a user interface shows it : its {@see HasColor::$color} and its {@see HasIcon::$icon}, whose names are
 * {@see Oihana::COLOR} and {@see Oihana::ICON}.
 *
 * @see HasColor
 * @see HasIcon
 *
 * @author  Marc Alcaraz (eKameleon)
 * @package xyz\oihana\schema\products
 * @since   1.3.0
 */
class PriceSegmentation extends QuantitativeValue
{
    use HasColor ,
        HasIcon  ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * Indicates if the price is the primary to calculates the others.
     * @var bool
     */
    public bool $primary ;
}