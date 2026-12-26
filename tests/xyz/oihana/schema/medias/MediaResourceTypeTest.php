<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Intangible;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\medias\MediaResourceType;

class MediaResourceTypeTest extends TestCase
{
    /**
     * A type as an application serves it.
     */
    private const array RECORD =
    [
        Schema::_KEY              => 'books' ,
        Schema::ALTERNATE_NAME    => [ 'en' => 'Books' , 'fr' => 'Livres' ] ,
        MediaResourceType::FIELDS => [ 'cover' => false , 'photos' => true ] ,
        MediaResourceType::PATH   => '/books' ,
    ] ;

    public function testDefaults(): void
    {
        $type = new MediaResourceType() ;

        $this->assertNull( $type->fields ?? null );
        $this->assertNull( $type->path   ?? null );
    }

    public function testIsIntangible(): void
    {
        $this->assertInstanceOf( Intangible::class , new MediaResourceType() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'                   , MediaResourceType::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaResourceType' , MediaResourceType::getSchemaType() );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'fields' , MediaResourceType::FIELDS );
        $this->assertSame( 'path'   , MediaResourceType::PATH );
        $this->assertSame( 'fields' , Oihana::FIELDS );
        $this->assertSame( 'path'   , Oihana::PATH );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $type     = new MediaResourceType( self::RECORD ) ;
        $data     = $type->jsonSerialize() ;
        $hydrated = new Reflection()->hydrate( self::RECORD , MediaResourceType::class ) ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $type->{ $property }     , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
            $this->assertSame( $value , $hydrated->{ $property } , $property );
        }

        $this->assertSame( 'MediaResourceType' , $data[ Schema::AT_TYPE ] );
    }

    /**
     * A type that shows no property says so.
     */
    public function testATypeWithoutFieldsSaysSo(): void
    {
        $this->assertSame( [] , new MediaResourceType([ MediaResourceType::FIELDS => [] ])->jsonSerialize()[ MediaResourceType::FIELDS ] );
    }
}
