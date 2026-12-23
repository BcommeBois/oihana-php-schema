<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use org\schema\constants\Schema;

use xyz\oihana\schema\medias\DocumentObject;
use xyz\oihana\schema\medias\PdfObject;

class PdfObjectTest extends TestCase
{
    public function testIsADocumentObject(): void
    {
        $this->assertInstanceOf( DocumentObject::class , new PdfObject() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'           , PdfObject::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/PdfObject' , PdfObject::getSchemaType() );
    }

    /**
     * @throws ReflectionException
     */
    public function testJsonSerialize(): void
    {
        $data = new PdfObject
        ([
            Schema::NAME            => 'exhibition' ,
            Schema::ENCODING_FORMAT => 'application/pdf' ,
            PdfObject::CATALOGUE    => 'posters' ,
            PdfObject::NATURE       => 'hosted' ,
        ])->jsonSerialize();

        $this->assertSame( 'PdfObject' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'exhibition' , $data[ Schema::NAME ] );
        $this->assertSame( 'application/pdf' , $data[ Schema::ENCODING_FORMAT ] );
        $this->assertSame( 'posters' , $data[ PdfObject::CATALOGUE ] );
        $this->assertSame( 'hosted' , $data[ PdfObject::NATURE ] );
    }
}
