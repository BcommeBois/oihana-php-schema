<?php

namespace tests\org\schema\creativeWork ;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use org\schema\constants\Schema;
use org\schema\creativeWork\MediaObject;
use org\schema\creativeWork\medias\AudioObject;
use org\schema\creativeWork\medias\ImageObject;
use org\schema\creativeWork\medias\VideoObject;
use org\schema\Duration;
use org\schema\Organization;
use org\schema\Person;
use org\schema\PropertyValue;

class MediaObjectTest extends TestCase
{
    /**
     * @return array<string,array{class-string<MediaObject>}>
     */
    public static function classes(): array
    {
        return
        [
            'audio' => [ AudioObject::class ] ,
            'image' => [ ImageObject::class ] ,
            'media' => [ MediaObject::class ] ,
            'video' => [ VideoObject::class ] ,
        ];
    }

    /**
     * 🔑 A whole number stays a whole number : a reader that asks for one, for a size or a count of pixels, finds it.
     *
     * @param class-string<MediaObject> $class
     */
    #[DataProvider( 'classes' )]
    public function testAWholeNumberStaysOne( string $class ): void
    {
        foreach ( [ Schema::BITRATE , Schema::CONTENT_SIZE , Schema::HEIGHT , Schema::WIDTH ] as $property )
        {
            $this->assertSame( 1200 , new $class([ $property => 1200 ])->{ $property } , $property );
            $this->assertSame( 12.5 , new $class([ $property => 12.5 ])->{ $property } , $property );
            $this->assertNull( new $class([ $property => null ])->{ $property } , $property );
        }
    }

    public function testDurationTakesANumberATextOrADuration(): void
    {
        $duration = new Duration() ;

        $this->assertSame( 90        , new MediaObject([ Schema::DURATION => 90        ])->duration );
        $this->assertSame( 192.4     , new MediaObject([ Schema::DURATION => 192.4     ])->duration );
        $this->assertSame( 'PT1M30S' , new MediaObject([ Schema::DURATION => 'PT1M30S' ])->duration );
        $this->assertSame( $duration , new MediaObject([ Schema::DURATION => $duration ])->duration );
    }

    public function testOwnerTakesARawProjection(): void
    {
        $person = new Person() ;
        $raw    = [ Schema::_KEY => '100900' ] ;

        $this->assertSame( '100900' , new MediaObject([ Schema::OWNER => '100900' ])->owner );
        $this->assertSame( $raw     , new MediaObject([ Schema::OWNER => $raw     ])->owner );
        $this->assertSame( $person  , new MediaObject([ Schema::OWNER => $person  ])->owner );
    }

    public function testCopyrightHolderTakesAName(): void
    {
        $organization = new Organization() ;

        $this->assertSame( 'The museum'  , new MediaObject([ Schema::COPYRIGHT_HOLDER => 'The museum'  ])->copyrightHolder );
        $this->assertSame( $organization , new MediaObject([ Schema::COPYRIGHT_HOLDER => $organization ])->copyrightHolder );
    }

    public function testExifDataTakesAList(): void
    {
        $value = new PropertyValue() ;
        $list  = [ [ Schema::NAME => 'make' , Schema::VALUE => 'Acme' ] ] ;

        $this->assertSame( 'Acme' , new ImageObject([ Schema::EXIF_DATA => 'Acme' ])->exifData );
        $this->assertSame( $list  , new ImageObject([ Schema::EXIF_DATA => $list  ])->exifData );
        $this->assertSame( $value , new ImageObject([ Schema::EXIF_DATA => $value ])->exifData );
    }

    public function testThumbnailTakesAnAddressAnImageOrAList(): void
    {
        $image = new ImageObject() ;
        $list  = [ [ Schema::NAME => 'thumb' , Schema::WIDTH => 160 ] ] ;

        foreach ( [ AudioObject::class , ImageObject::class , VideoObject::class ] as $class )
        {
            $this->assertSame( '/thumb.webp' , new $class([ Schema::THUMBNAIL => '/thumb.webp' ])->thumbnail );
            $this->assertSame( $image        , new $class([ Schema::THUMBNAIL => $image        ])->thumbnail );
            $this->assertSame( $list         , new $class([ Schema::THUMBNAIL => $list         ])->thumbnail );
        }
    }
}
