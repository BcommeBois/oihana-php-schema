<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Intangible;

use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaShare;

class MediaShareTest extends TestCase
{
    /**
     * A document as a library reads it from its database.
     */
    private const array RECORD =
    [
        Schema::_KEY            => '100071' ,
        Schema::_FROM           => 'folders/100042' ,
        Schema::_TO             => 'users/100900' ,
        MediaShare::AUTHOR      => [ Schema::_KEY => '100900' ] ,
        MediaShare::CATALOGUE   => 'posters' ,
        MediaShare::EXPIRES     => '2030-01-31T00:00:00Z' ,
        MediaShare::MAIL_ASKED  => '2030-01-15T09:30:00Z' ,
        MediaShare::MAIL_STATUS => 'sent' ,
        MediaShare::NOTIFIED    => '2030-01-15T09:31:00Z' ,
        MediaShare::STATUS      => 'active' ,
        MediaShare::OBJECT      => [ Schema::ADDITIONAL_TYPE => 'folder' , Schema::_KEY => '100042' ] ,
        MediaShare::ALL_FILES   => false ,
        MediaShare::CAN         => [ 'events' => true ] ,
        MediaShare::CAN_SHARE   => true ,
        MediaShare::RECIPIENT   => [ Schema::ADDITIONAL_TYPE => 'user' , Schema::_KEY => '100900' ] ,
        MediaShare::ROLE        => 'contribute' ,
    ] ;

    public function testIsIntangible(): void
    {
        $this->assertInstanceOf( Intangible::class , new MediaShare() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'            , MediaShare::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaShare' , MediaShare::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $resource = new MediaShare( self::RECORD ) ;
        $data     = $resource->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
        }

        $this->assertSame( 'MediaShare' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
    }

    /**
     * @throws ReflectionException
     */
    public function testViaReflectionTheCatalogueIsHydrated(): void
    {
        $catalogue = new Reflection()->hydrate( [ MediaShare::CATALOGUE => [ Schema::_KEY => 'posters' ] ] , MediaShare::class )->catalogue ;

        $this->assertInstanceOf( MediaCatalogue::class , $catalogue );
        $this->assertSame( 'posters' , $catalogue->_key );
    }
}
