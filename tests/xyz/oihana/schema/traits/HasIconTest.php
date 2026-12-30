<?php

namespace tests\xyz\oihana\schema\traits ;

use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\Thing;

use xyz\oihana\schema\auth\Permission;
use xyz\oihana\schema\auth\Policy;
use xyz\oihana\schema\auth\Role;
use xyz\oihana\schema\business\documents\BusinessDocumentLine;
use xyz\oihana\schema\business\UserProfile;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\help\HelpGuide;
use xyz\oihana\schema\legal\LegalDocument;
use xyz\oihana\schema\legal\LegalDocumentVersion;
use xyz\oihana\schema\medias\ImageObject;
use xyz\oihana\schema\medias\MediaCatalogue;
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
use xyz\oihana\schema\traits\HasIcon;

/**
 * The icon of an entity : an image of a media library, on every class a user interface draws with one.
 */
#[CoversTrait( HasIcon::class )]
final class HasIconTest extends TestCase
{
    /**
     * An icon, as a query projects it.
     */
    private const array GRAPE =
    [
        '_key'                 => '1048600' ,
        'name'                 => 'grape.svg' ,
        'encodingFormat'       => 'image/svg+xml' ,
        'width'                => 24 ,
        'height'               => 24 ,
        ImageObject::CATALOGUE => 'icons' ,
        ImageObject::NATURE    => 'hosted' ,
    ];

    /**
     * @return array<string, array{0: class-string<Thing>}>
     */
    public static function entities(): array
    {
        return
        [
            'a catalogue'          => [ MediaCatalogue::class           ] ,
            'a certification'      => [ Certification::class            ] ,
            'a delivery method'    => [ DeliveryMethodTerm::class       ] ,
            'a delivery route'     => [ DeliveryRouteTerm::class        ] ,
            'a help guide'         => [ HelpGuide::class                ] ,
            'a help subject'       => [ HelpSubjectTerm::class          ] ,
            'a policy'             => [ Policy::class                   ] ,
            'a product category'   => [ ProductCategoryTerm::class      ] ,
            'a price category'     => [ ProductPriceCategoryTerm::class ] ,
            'a price segmentation' => [ PriceSegmentation::class        ] ,
            'a product type'       => [ ProductType::class              ] ,
            'a role'               => [ Role::class                     ] ,
            'a tax rate'           => [ TaxRate::class                  ] ,
            'a user profile'       => [ UserProfile::class              ] ,
            'a domain'             => [ ThesaurusDomain::class          ] ,
            'a scheme'             => [ ThesaurusScheme::class          ] ,
            'a term'               => [ ThesaurusTerm::class            ] ,
            'a text to read'       => [ LegalDocument::class            ] ,
        ];
    }

    public function testTheConstantOfTheName(): void
    {
        $this->assertSame( 'icon' , Oihana::ICON );
        $this->assertSame( 'icon' , LegalDocument::ICON );
        $this->assertSame( 'icon' , MediaCatalogue::ICON );
        $this->assertSame( 'icon' , Policy::ICON );
        $this->assertSame( 'icon' , ProductCategoryTerm::ICON );
        $this->assertSame( 'icon' , ProductPriceCategoryTerm::ICON );
        $this->assertSame( 'icon' , Role::ICON );
        $this->assertSame( 'icon' , ThesaurusDomain::ICON );
        $this->assertSame( 'icon' , ThesaurusScheme::ICON );
        $this->assertSame( 'icon' , ThesaurusTerm::ICON );
        $this->assertSame( 'icon' , UserProfile::ICON );
    }

    /**
     * @param class-string<Thing> $class
     */
    #[DataProvider( 'entities' )]
    public function testTheConstructorKeepsTheProjectedIcon( string $class ): void
    {
        $entity = new $class([ 'name' => 'Grapes' , Oihana::ICON => self::GRAPE ]);

        $this->assertSame( self::GRAPE , $entity->icon );
        $this->assertSame( self::GRAPE , $entity->jsonSerialize()[ Oihana::ICON ] );
    }

    /**
     * @param class-string<Thing> $class
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'entities' )]
    public function testTheReflectionHydratesAnImageOfTheLibrary( string $class ): void
    {
        $entity = ( new Reflection() )->hydrate( [ 'name' => 'Grapes' , Oihana::ICON => self::GRAPE ] , $class );

        $this->assertInstanceOf( ImageObject::class , $entity->icon );
        $this->assertSame( 'grape.svg'     , $entity->icon->name );
        $this->assertSame( 'image/svg+xml' , $entity->icon->encodingFormat );
        $this->assertSame( 'icons'         , $entity->icon->catalogue );
    }

    /**
     * An entity without an icon says so ; one whose icon was not read says nothing.
     *
     * @param class-string<Thing> $class
     */
    #[DataProvider( 'entities' )]
    public function testNoIconIsNotAnIconThatWasNotRead( string $class ): void
    {
        $none = new $class([ 'name' => 'Grapes' , Oihana::ICON => null ])->jsonSerialize();

        $this->assertArrayHasKey( Oihana::ICON , $none );
        $this->assertNull( $none[ Oihana::ICON ] );
        $this->assertArrayNotHasKey( Oihana::ICON , new $class([ 'name' => 'Grapes' ])->jsonSerialize() );
    }

    /**
     * The line of a document and a folder have a color, not an icon ; a permission, which shares the flags of a role, neither. The
     * version of a text is shown with the icon of its text.
     */
    public function testWhatHasNoIcon(): void
    {
        $this->assertFalse( property_exists( BusinessDocumentLine::class , Oihana::ICON ) );
        $this->assertFalse( property_exists( LegalDocumentVersion::class , Oihana::ICON ) );
        $this->assertFalse( property_exists( MediaFolder::class          , Oihana::ICON ) );
        $this->assertFalse( property_exists( Permission::class           , Oihana::ICON ) );
    }
}
