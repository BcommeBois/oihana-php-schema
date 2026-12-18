<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;

use org\schema\constants\Schema;
use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\medias\MediaSize;

class MediaSizeTest extends TestCase
{
    public function testDefaults(): void
    {
        $size = new MediaSize();

        $this->assertNull( $size->fit    ?? null );
        $this->assertNull( $size->height ?? null );
        $this->assertNull( $size->width  ?? null );
    }

    public function testIsStructuredValue(): void
    {
        $this->assertInstanceOf( StructuredValue::class , new MediaSize() );
    }

    public function testContext(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz' , MediaSize::CONTEXT );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'fit'    , MediaSize::FIT );
        $this->assertSame( 'height' , MediaSize::HEIGHT );
        $this->assertSame( 'width'  , MediaSize::WIDTH );
    }

    public function testConstantsAggregatedIntoOihana(): void
    {
        $this->assertSame( 'fit' , Oihana::FIT );
    }

    public function testConstructorAndJson(): void
    {
        $size = new MediaSize
        ([
            'name'            => 'thumb' ,
            MediaSize::WIDTH  => 160 ,
            MediaSize::HEIGHT => 160 ,
            MediaSize::FIT    => 'cover' ,
        ]);

        $data = $size->jsonSerialize();

        $this->assertSame( 'MediaSize'                 , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'thumb'                     , $data[ 'name' ] );
        $this->assertSame( 160                         , $data[ MediaSize::WIDTH ] );
        $this->assertSame( 160                         , $data[ MediaSize::HEIGHT ] );
        $this->assertSame( 'cover'                     , $data[ MediaSize::FIT ] );
    }

    public function testWidthAloneLeavesTheOtherSidesOut(): void
    {
        $data = new MediaSize([ 'name' => 'medium' , MediaSize::WIDTH => 640 ])->jsonSerialize();

        $this->assertSame( 640 , $data[ MediaSize::WIDTH ] );
        $this->assertArrayNotHasKey( MediaSize::HEIGHT , $data );
        $this->assertArrayNotHasKey( MediaSize::FIT    , $data );
    }
}
