<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;

use org\schema\constants\Schema;
use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\medias\MediaCapture;

class MediaCaptureTest extends TestCase
{
    public function testDefaults(): void
    {
        $capture = new MediaCapture();

        $this->assertNull( $capture->additionalType ?? null );
        $this->assertNull( $capture->maxDuration    ?? null );
    }

    public function testIsStructuredValue(): void
    {
        $this->assertInstanceOf( StructuredValue::class , new MediaCapture() );
    }

    public function testContext(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz' , MediaCapture::CONTEXT );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'maxDuration' , MediaCapture::MAX_DURATION );
        $this->assertSame( 'maxDuration' , Oihana::MAX_DURATION );
    }

    public function testConstructorAndJson(): void
    {
        $data = new MediaCapture
        ([
            Schema::ADDITIONAL_TYPE    => 'video' ,
            MediaCapture::MAX_DURATION => 60 ,
        ])->jsonSerialize();

        $this->assertSame( 'MediaCapture'              , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'video'                     , $data[ Schema::ADDITIONAL_TYPE ] );
        $this->assertSame( 60                          , $data[ MediaCapture::MAX_DURATION ] );
    }

    public function testAPhotoLeavesTheDurationOut(): void
    {
        $data = new MediaCapture([ Schema::ADDITIONAL_TYPE => 'photo' ])->jsonSerialize();

        $this->assertSame( 'photo' , $data[ Schema::ADDITIONAL_TYPE ] );
        $this->assertArrayNotHasKey( MediaCapture::MAX_DURATION , $data );
    }
}
