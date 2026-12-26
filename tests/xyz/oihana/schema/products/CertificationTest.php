<?php

namespace tests\xyz\oihana\schema\products ;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\Certification as SchemaCertification;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\products\Certification;
use xyz\oihana\schema\products\Product;

/**
 * A certification with the color and the icon Schema.org does not model.
 */
#[CoversClass( Certification::class )]
final class CertificationTest extends TestCase
{
    /**
     * The type stays the one of Schema.org, its context does not.
     */
    public function testItIsACertificationOfTheLibrary(): void
    {
        $json = new Certification([ 'name' => 'Organic farming' ])->jsonSerialize();

        $this->assertInstanceOf( SchemaCertification::class , new Certification() );
        $this->assertSame( 'Certification' , $json[ '@type'    ] );
        $this->assertSame( Oihana::SCHEMA  , $json[ '@context' ] );
    }

    /**
     * A product typed on the class of Schema.org takes it, and tells its color.
     */
    public function testAProductHoldsIt(): void
    {
        $product = new Product();

        $product->hasCertification = new Certification([ 'name' => 'Organic farming' , Oihana::COLOR => '#2E7D32' ]);

        $this->assertSame( '#2E7D32' , $product->hasCertification->color );
    }

    /**
     * What a product reads by itself stays the certification of Schema.org.
     *
     * @throws ReflectionException
     */
    public function testAProductStillReadsTheOneOfSchemaOrg(): void
    {
        $product = ( new Reflection() )->hydrate( [ Schema::HAS_CERTIFICATION => [ 'name' => 'Organic farming' ] ] , Product::class );

        $this->assertSame( SchemaCertification::class , $product->hasCertification::class );
    }
}
