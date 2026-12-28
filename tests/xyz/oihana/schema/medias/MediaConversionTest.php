<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;

use org\schema\constants\Schema;
use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\medias\MediaConversion;

class MediaConversionTest extends TestCase
{
    public function testDefaults(): void
    {
        $conversion = new MediaConversion();

        $this->assertNull( $conversion->from     ?? null );
        $this->assertNull( $conversion->lossless ?? null );
        $this->assertNull( $conversion->quality  ?? null );
        $this->assertNull( $conversion->to       ?? null );
    }

    public function testIsStructuredValue(): void
    {
        $this->assertInstanceOf( StructuredValue::class , new MediaConversion() );
    }

    public function testContext(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz' , MediaConversion::CONTEXT );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'from'     , MediaConversion::FROM );
        $this->assertSame( 'lossless' , MediaConversion::LOSSLESS );
        $this->assertSame( 'quality'  , MediaConversion::QUALITY );
        $this->assertSame( 'to'       , MediaConversion::TO );

        $this->assertSame( 'from'     , Oihana::FROM );
        $this->assertSame( 'lossless' , Oihana::LOSSLESS );
        $this->assertSame( 'quality'  , Oihana::QUALITY );
        $this->assertSame( 'to'       , Oihana::TO );
    }

    public function testConstructorAndJson(): void
    {
        $data = new MediaConversion
        ([
            MediaConversion::FROM    => 'image/jpeg' ,
            MediaConversion::TO      => 'image/webp' ,
            MediaConversion::QUALITY => 90 ,
        ])->jsonSerialize();

        $this->assertSame( 'MediaConversion'           , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'image/jpeg'                , $data[ MediaConversion::FROM ] );
        $this->assertSame( 'image/webp'                , $data[ MediaConversion::TO ] );
        $this->assertSame( 90                          , $data[ MediaConversion::QUALITY ] );
        $this->assertArrayNotHasKey( MediaConversion::LOSSLESS , $data );
    }

    public function testALosslessConversionLeavesTheQualityOut(): void
    {
        $data = new MediaConversion
        ([
            MediaConversion::FROM     => 'image/png' ,
            MediaConversion::TO       => 'image/webp' ,
            MediaConversion::LOSSLESS => true ,
        ])->jsonSerialize();

        $this->assertTrue( $data[ MediaConversion::LOSSLESS ] );
        $this->assertArrayNotHasKey( MediaConversion::QUALITY , $data );
    }
}
