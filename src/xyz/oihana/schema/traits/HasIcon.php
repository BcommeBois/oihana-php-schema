<?php

namespace xyz\oihana\schema\traits;

use oihana\reflect\attributes\HydrateWith;

use xyz\oihana\schema\medias\ImageObject;

/**
 * Provides an optional icon for a schema entity : an image of a media library.
 *
 * Like {@see HasColor}, it is a presentation hint a user interface draws beside the name of the entity. It is composed by
 * the thesaurus families ({@see \xyz\oihana\schema\thesaurus\ThesaurusTerm},
 * {@see \xyz\oihana\schema\thesaurus\ProductCategoryTerm}, {@see \xyz\oihana\schema\thesaurus\ProductPriceCategoryTerm},
 * {@see \xyz\oihana\schema\thesaurus\ThesaurusDomain} and {@see \xyz\oihana\schema\thesaurus\ThesaurusScheme}), by the
 * product type ({@see \xyz\oihana\schema\products\ProductType}), the certification
 * ({@see \xyz\oihana\schema\products\Certification}), the price segmentation
 * ({@see \xyz\oihana\schema\products\PriceSegmentation}), the tax rate ({@see \xyz\oihana\schema\products\TaxRate}),
 * the role ({@see \xyz\oihana\schema\auth\Role}), the policy ({@see \xyz\oihana\schema\auth\Policy}), the user profile
 * ({@see \xyz\oihana\schema\business\UserProfile}), the catalogue of a media library
 * ({@see \xyz\oihana\schema\medias\MediaCatalogue}), the text people read or accept
 * ({@see \xyz\oihana\schema\legal\LegalDocument}) and the help guide ({@see \xyz\oihana\schema\help\HelpGuide}).
 *
 * The icon is the image itself, not its address : it tells its type of file, its size and the addresses of its copies. The
 * same image may be the icon of several entities.
 *
 * The constant of its name, `ICON`, lives next to the one of the color : in
 * {@see \xyz\oihana\schema\constants\traits\thesaurus\ThesaurusTermTrait} for the thesaurus families, in
 * {@see \xyz\oihana\schema\constants\traits\products\ProductType} for the product type. The role, the policy, the user
 * profile, the catalogue, the text and the guide have it in their own constants. The others are named with
 * {@see \xyz\oihana\schema\constants\Oihana::ICON}.
 *
 * @package xyz\oihana\schema\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HasIcon
{
    /**
     * An optional icon : an AQL-projected associative array or a hydrated {@see ImageObject}.
     *
     * Example:
     * ```php
     * $term->icon = new ImageObject([ 'name' => 'grape.svg' , 'encodingFormat' => 'image/svg+xml' ]) ;
     * ```
     *
     * @var array<string, mixed>|ImageObject|null
     */
    #[ HydrateWith( ImageObject::class ) ]
    public null|array|ImageObject $icon ;
}
