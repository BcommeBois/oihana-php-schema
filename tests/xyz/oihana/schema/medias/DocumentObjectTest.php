<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use org\schema\constants\Schema;

use xyz\oihana\schema\medias\DocumentObject;
use xyz\oihana\schema\medias\MediaObject;

class DocumentObjectTest extends TestCase
{
    public function testIsAMediaObject(): void
    {
        $this->assertInstanceOf( MediaObject::class , new DocumentObject() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'                , DocumentObject::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/DocumentObject' , DocumentObject::getSchemaType() );
    }

    /**
     * @throws ReflectionException
     */
    public function testJsonSerialize(): void
    {
        $data = new DocumentObject
        ([
            Schema::NAME              => 'exhibition' ,
            Schema::ENCODING_FORMAT   => 'text/csv' ,
            DocumentObject::CATALOGUE => 'posters' ,
            DocumentObject::NATURE    => 'hosted' ,
        ])->jsonSerialize();

        $this->assertSame( 'DocumentObject' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'exhibition' , $data[ Schema::NAME ] );
        $this->assertSame( 'text/csv' , $data[ Schema::ENCODING_FORMAT ] );
        $this->assertSame( 'posters' , $data[ DocumentObject::CATALOGUE ] );
        $this->assertSame( 'hosted' , $data[ DocumentObject::NATURE ] );
    }
}
