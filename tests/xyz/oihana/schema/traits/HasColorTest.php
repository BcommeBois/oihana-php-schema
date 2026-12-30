<?php

namespace tests\xyz\oihana\schema\traits ;

use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\Thing;

use xyz\oihana\schema\business\documents\BusinessDocumentLine;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\help\HelpGuide;
use xyz\oihana\schema\legal\LegalDocument;
use xyz\oihana\schema\medias\MediaFolder;
use xyz\oihana\schema\products\Certification;
use xyz\oihana\schema\products\PriceSegmentation;
use xyz\oihana\schema\products\ProductType;
use xyz\oihana\schema\products\TaxRate;
use xyz\oihana\schema\thesaurus\DeliveryMethodTerm;
use xyz\oihana\schema\thesaurus\DeliveryRouteTerm;
use xyz\oihana\schema\thesaurus\HelpSubjectTerm;
use xyz\oihana\schema\thesaurus\ProductCategoryTerm;
use xyz\oihana\schema\thesaurus\ProductPriceCategoryTerm;
use xyz\oihana\schema\thesaurus\ThesaurusDomain;
use xyz\oihana\schema\thesaurus\ThesaurusScheme;
use xyz\oihana\schema\thesaurus\ThesaurusTerm;
use xyz\oihana\schema\traits\HasColor;

/**
 * The color of an entity, on every class a user interface tints.
 */
#[CoversTrait( HasColor::class )]
final class HasColorTest extends TestCase
{
    /**
     * @return array<string, array{0: class-string<Thing>}>
     */
    public static function entities(): array
    {
        return
        [
            'a certification'      => [ Certification::class            ] ,
            'a delivery method'    => [ DeliveryMethodTerm::class       ] ,
            'a delivery route'     => [ DeliveryRouteTerm::class        ] ,
            'a folder'             => [ MediaFolder::class              ] ,
            'a help guide'         => [ HelpGuide::class                ] ,
            'a help subject'       => [ HelpSubjectTerm::class          ] ,
            'a line of a document' => [ BusinessDocumentLine::class     ] ,
            'a price category'     => [ ProductPriceCategoryTerm::class ] ,
            'a price segmentation' => [ PriceSegmentation::class        ] ,
            'a product category'   => [ ProductCategoryTerm::class      ] ,
            'a product type'       => [ ProductType::class              ] ,
            'a tax rate'           => [ TaxRate::class                  ] ,
            'a domain'             => [ ThesaurusDomain::class          ] ,
            'a scheme'             => [ ThesaurusScheme::class          ] ,
            'a term'               => [ ThesaurusTerm::class            ] ,
            'a text to read'       => [ LegalDocument::class            ] ,
        ];
    }

    /**
     * @param class-string<Thing> $class
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'entities' )]
    public function testTheColorIsReadAndTold( string $class ): void
    {
        $source = [ 'name' => 'Grapes' , Oihana::COLOR => '#7B1E3A' ];

        $this->assertSame( '#7B1E3A' , new $class( $source )->jsonSerialize()[ Oihana::COLOR ] );
        $this->assertSame( '#7B1E3A' , ( new Reflection() )->hydrate( $source , $class )->color );
    }

    /**
     * An entity whose color was not read says nothing : written over a stored one, it leaves its color in place.
     *
     * @param class-string<Thing> $class
     */
    #[DataProvider( 'entities' )]
    public function testAColorThatWasNotReadIsNotWritten( string $class ): void
    {
        $this->assertArrayNotHasKey( Oihana::COLOR , new $class([ 'name' => 'Grapes' ])->jsonSerialize() );
    }
}
