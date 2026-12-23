<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use org\schema\constants\Schema;
use org\schema\creativeWork\medias\ImageObject as SchemaImageObject;

use xyz\oihana\schema\medias\ImageObject;

class ImageObjectTest extends TestCase
{
    public function testIsASchemaImageObject(): void
    {
        $this->assertInstanceOf( SchemaImageObject::class , new ImageObject() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'             , ImageObject::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/ImageObject' , ImageObject::getSchemaType() );
    }

    /**
     * @throws ReflectionException
     */
    public function testJsonSerialize(): void
    {
        $data = new ImageObject
        ([
            Schema::NAME            => 'exhibition' ,
            Schema::ENCODING_FORMAT => 'image/jpeg' ,
            ImageObject::CATALOGUE  => 'posters' ,
            ImageObject::NATURE     => 'hosted' ,
            Schema::WIDTH           => 1200 ,
            Schema::HEIGHT          => 800 ,
        ])->jsonSerialize();

        $this->assertSame( 'ImageObject' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'exhibition' , $data[ Schema::NAME ] );
        $this->assertSame( 'image/jpeg' , $data[ Schema::ENCODING_FORMAT ] );
        $this->assertSame( 'posters' , $data[ ImageObject::CATALOGUE ] );
        $this->assertSame( 'hosted' , $data[ ImageObject::NATURE ] );
        $this->assertSame( 1200 , $data[ Schema::WIDTH ] );
        $this->assertSame( 800 , $data[ Schema::HEIGHT ] );
    }
}
