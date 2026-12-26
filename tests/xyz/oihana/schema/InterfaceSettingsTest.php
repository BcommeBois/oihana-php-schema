<?php

namespace tests\xyz\oihana\schema ;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use ReflectionClass;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Intangible;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\InterfaceSettingsTrait;
use xyz\oihana\schema\InterfaceSettings;
use xyz\oihana\schema\medias\ImageObject;

/**
 * The images an application is known by.
 */
#[CoversClass( InterfaceSettings::class )]
final class InterfaceSettingsTest extends TestCase
{
    /**
     * An image of a media library, as a query projects it.
     */
    private const array IMAGE =
    [
        '_key'                 => '1048600' ,
        'name'                 => 'logo.png' ,
        'encodingFormat'       => 'image/png' ,
        'width'                => 128 ,
        'height'               => 128 ,
        ImageObject::CATALOGUE => 'logos' ,
    ];

    /**
     * @return array<string, array{string}>
     */
    public static function images(): array
    {
        return
        [
            'the logo'               => [ InterfaceSettings::LOGO       ] ,
            'the logo on the dark'   => [ InterfaceSettings::LOGO_DARK  ] ,
            'the logo of the emails' => [ InterfaceSettings::EMAIL_LOGO ] ,
        ];
    }

    public function testSchemaType(): void
    {
        $this->assertInstanceOf( Intangible::class , new InterfaceSettings() );
        $this->assertSame( 'https://schema.oihana.xyz/InterfaceSettings' , InterfaceSettings::getSchemaType() );
        $this->assertSame( 'InterfaceSettings' , new InterfaceSettings()->jsonSerialize()[ Schema::AT_TYPE ] );
    }

    /**
     * Every constant names a property of the class, and is found with the others.
     */
    public function testConstants(): void
    {
        $constants = new ReflectionClass( InterfaceSettingsTrait::class )->getConstants() ;

        $this->assertEqualsCanonicalizing( [ 'emailLogo' , 'logo' , 'logoDark' ] , array_values( $constants ) );

        foreach ( $constants as $name => $value )
        {
            $this->assertTrue( property_exists( InterfaceSettings::class , $value ) , $name );
            $this->assertSame( $value , constant( Oihana::class . '::' . $name ) , $name );
        }
    }

    /**
     * An image given as a query projects it is kept as it is.
     */
    #[DataProvider( 'images' )]
    public function testTheConstructorKeepsAProjectedImage( string $image ): void
    {
        $settings = new InterfaceSettings([ $image => self::IMAGE ]) ;

        $this->assertSame( self::IMAGE , $settings->{ $image } );
        $this->assertSame( self::IMAGE , $settings->jsonSerialize()[ $image ] );
    }

    /**
     * The image is the one of the media library, which tells its catalogue.
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'images' )]
    public function testTheReflectionHydratesAnImageOfTheLibrary( string $image ): void
    {
        $settings = new Reflection()->hydrate( [ $image => self::IMAGE ] , InterfaceSettings::class ) ;

        $this->assertInstanceOf( ImageObject::class , $settings->{ $image } );
        $this->assertSame( 'image/png' , $settings->{ $image }->encodingFormat );
        $this->assertSame( 'logos'     , $settings->{ $image }->catalogue );
    }

    /**
     * An image nobody chose is told `null` ; one that was not read is not told.
     */
    #[DataProvider( 'images' )]
    public function testNoImageIsNotAnImageThatWasNotRead( string $image ): void
    {
        $none = new InterfaceSettings([ $image => null ])->jsonSerialize() ;

        $this->assertArrayHasKey( $image , $none );
        $this->assertNull( $none[ $image ] );
        $this->assertArrayNotHasKey( $image , new InterfaceSettings()->jsonSerialize() );
    }
}
