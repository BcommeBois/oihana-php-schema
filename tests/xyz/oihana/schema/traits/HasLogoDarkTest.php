<?php

namespace tests\xyz\oihana\schema\traits ;

use ReflectionException;

use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use oihana\reflect\Reflection;

use org\schema\creativeWork\medias\ImageObject as SchemaImageObject;
use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\InterfaceSettings;
use xyz\oihana\schema\medias\ImageObject;
use xyz\oihana\schema\organizations\Affiliate;
use xyz\oihana\schema\organizations\Company;
use xyz\oihana\schema\organizations\Customer;
use xyz\oihana\schema\organizations\Provider;
use xyz\oihana\schema\organizations\Subsidiary;
use xyz\oihana\schema\traits\HasLogoDark;

/**
 * The two logos of what composes {@see HasLogoDark} : the main one, and the one for a dark background.
 */
#[CoversTrait( HasLogoDark::class )]
final class HasLogoDarkTest extends TestCase
{
    /**
     * An image of a media library, as a query projects it.
     */
    private const array IMAGE = [ '_key' => '1048600' , 'name' => 'logo.webp' , 'encodingFormat' => 'image/webp' ];

    /**
     * @return array<string, array{class-string<Thing>}>
     */
    public static function classes(): array
    {
        return
        [
            'an affiliate'              => [ Affiliate::class         ] ,
            'a company'                 => [ Company::class           ] ,
            'a customer'                => [ Customer::class          ] ,
            'a provider'                => [ Provider::class          ] ,
            'a subsidiary'              => [ Subsidiary::class        ] ,
            'the settings of interface' => [ InterfaceSettings::class ] ,
        ];
    }

    public function testConstant(): void
    {
        $this->assertSame( 'logoDark' , Oihana::LOGO_DARK );
        $this->assertSame( Oihana::LOGO_DARK , InterfaceSettings::LOGO_DARK );
    }

    /**
     * Without the logo for a dark background, nothing is said of it ; a null says there is none.
     *
     * @param class-string<Thing> $class
     */
    #[DataProvider( 'classes' )]
    public function testItIsOptional( string $class ): void
    {
        $this->assertArrayNotHasKey( Oihana::LOGO_DARK , new $class()->jsonSerialize() );
        $this->assertNull( new $class([ Oihana::LOGO_DARK => null ])->logoDark );
    }

    /**
     * 🔑 A record already read receives its logos as a query projects them, and tells them.
     *
     * @param class-string<Thing> $class
     */
    #[DataProvider( 'classes' )]
    public function testARecordTellsTheLogosItReceives( string $class ): void
    {
        $thing = new $class();

        $thing->logo     = self::IMAGE;
        $thing->logoDark = [ ...self::IMAGE , '_key' => '1048601' ];

        $data = $thing->jsonSerialize();

        $this->assertSame( self::IMAGE , $data[ Oihana::LOGO ] );
        $this->assertSame( '1048601'   , $data[ Oihana::LOGO_DARK ][ '_key' ] );
    }

    /**
     * @param class-string<Thing> $class
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'classes' )]
    public function testTheLogosAreHydrated( string $class ): void
    {
        $thing = new Reflection()->hydrate( [ Oihana::LOGO => self::IMAGE , Oihana::LOGO_DARK => self::IMAGE ] , $class );

        $this->assertInstanceOf( SchemaImageObject::class , $thing->logo );
        $this->assertInstanceOf( ImageObject::class       , $thing->logoDark );
        $this->assertSame( 'logo.webp' , $thing->logoDark->name );
    }

    /**
     * The logo of a company may still be an address.
     */
    public function testTheLogoOfACompanyMayBeAnAddress(): void
    {
        $this->assertSame( 'https://example.org/logo.svg' , new Company([ Oihana::LOGO => 'https://example.org/logo.svg' ])->logo );
    }
}
