<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use org\schema\constants\Schema;
use org\schema\creativeWork\medias\AudioObject as SchemaAudioObject;

use xyz\oihana\schema\medias\AudioObject;

class AudioObjectTest extends TestCase
{
    public function testIsASchemaAudioObject(): void
    {
        $this->assertInstanceOf( SchemaAudioObject::class , new AudioObject() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'             , AudioObject::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/AudioObject' , AudioObject::getSchemaType() );
    }

    /**
     * @throws ReflectionException
     */
    public function testJsonSerialize(): void
    {
        $data = new AudioObject
        ([
            Schema::NAME            => 'exhibition' ,
            Schema::ENCODING_FORMAT => 'audio/mpeg' ,
            AudioObject::CATALOGUE  => 'posters' ,
            AudioObject::NATURE     => 'hosted' ,
            Schema::DURATION        => 'PT12M' ,
        ])->jsonSerialize();

        $this->assertSame( 'AudioObject' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'exhibition' , $data[ Schema::NAME ] );
        $this->assertSame( 'audio/mpeg' , $data[ Schema::ENCODING_FORMAT ] );
        $this->assertSame( 'posters' , $data[ AudioObject::CATALOGUE ] );
        $this->assertSame( 'hosted' , $data[ AudioObject::NATURE ] );
        $this->assertSame( 'PT12M' , $data[ Schema::DURATION ] );
    }
}
