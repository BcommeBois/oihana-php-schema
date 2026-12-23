<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use org\schema\constants\Schema;
use org\schema\creativeWork\medias\VideoObject as SchemaVideoObject;

use xyz\oihana\schema\medias\VideoObject;

class VideoObjectTest extends TestCase
{
    public function testIsASchemaVideoObject(): void
    {
        $this->assertInstanceOf( SchemaVideoObject::class , new VideoObject() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'             , VideoObject::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/VideoObject' , VideoObject::getSchemaType() );
    }

    /**
     * @throws ReflectionException
     */
    public function testJsonSerialize(): void
    {
        $data = new VideoObject
        ([
            Schema::NAME            => 'exhibition' ,
            Schema::ENCODING_FORMAT => 'video/mp4' ,
            VideoObject::CATALOGUE  => 'posters' ,
            VideoObject::NATURE     => 'hosted' ,
            Schema::DURATION        => 'PT1M30S' ,
        ])->jsonSerialize();

        $this->assertSame( 'VideoObject' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'exhibition' , $data[ Schema::NAME ] );
        $this->assertSame( 'video/mp4' , $data[ Schema::ENCODING_FORMAT ] );
        $this->assertSame( 'posters' , $data[ VideoObject::CATALOGUE ] );
        $this->assertSame( 'hosted' , $data[ VideoObject::NATURE ] );
        $this->assertSame( 'PT1M30S' , $data[ Schema::DURATION ] );
    }
}
