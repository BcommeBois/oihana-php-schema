<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use org\schema\constants\Schema;

use xyz\oihana\schema\medias\ArchiveObject;
use xyz\oihana\schema\medias\MediaObject;

class ArchiveObjectTest extends TestCase
{
    public function testIsAMediaObject(): void
    {
        $this->assertInstanceOf( MediaObject::class , new ArchiveObject() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'               , ArchiveObject::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/ArchiveObject' , ArchiveObject::getSchemaType() );
    }

    /**
     * @throws ReflectionException
     */
    public function testJsonSerialize(): void
    {
        $data = new ArchiveObject
        ([
            Schema::NAME             => 'exhibition' ,
            Schema::ENCODING_FORMAT  => 'application/zip' ,
            ArchiveObject::CATALOGUE => 'posters' ,
            ArchiveObject::NATURE    => 'hosted' ,
        ])->jsonSerialize();

        $this->assertSame( 'ArchiveObject' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'exhibition' , $data[ Schema::NAME ] );
        $this->assertSame( 'application/zip' , $data[ Schema::ENCODING_FORMAT ] );
        $this->assertSame( 'posters' , $data[ ArchiveObject::CATALOGUE ] );
        $this->assertSame( 'hosted' , $data[ ArchiveObject::NATURE ] );
    }
}
