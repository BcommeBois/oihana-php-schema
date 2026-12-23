<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Intangible;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaProperty;

class MediaPropertyTest extends TestCase
{
    public function testDefaults(): void
    {
        $property = new MediaProperty();

        $this->assertNull( $property->author     ?? null );
        $this->assertNull( $property->catalogues ?? null );
        $this->assertNull( $property->issues     ?? null );
        $this->assertNull( $property->max        ?? null );
        $this->assertNull( $property->maxBytes   ?? null );
        $this->assertNull( $property->mimeTypes  ?? null );
        $this->assertNull( $property->minHeight  ?? null );
        $this->assertNull( $property->minWidth   ?? null );
        $this->assertNull( $property->photoData  ?? null );
        $this->assertNull( $property->resource   ?? null );
    }

    public function testIsIntangible(): void
    {
        $this->assertInstanceOf( Intangible::class , new MediaProperty() );
    }

    public function testContext(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz' , MediaProperty::CONTEXT );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'author'     , MediaProperty::AUTHOR );
        $this->assertSame( 'catalogues' , MediaProperty::CATALOGUES );
        $this->assertSame( 'issues'     , MediaProperty::ISSUES );
        $this->assertSame( 'max'        , MediaProperty::MAX );
        $this->assertSame( 'maxBytes'   , MediaProperty::MAX_BYTES );
        $this->assertSame( 'mimeTypes'  , MediaProperty::MIME_TYPES );
        $this->assertSame( 'minHeight'  , MediaProperty::MIN_HEIGHT );
        $this->assertSame( 'minWidth'   , MediaProperty::MIN_WIDTH );
        $this->assertSame( 'photoData'  , MediaProperty::PHOTO_DATA );
        $this->assertSame( 'resource'   , MediaProperty::RESOURCE );
    }

    public function testConstantsAggregatedIntoOihana(): void
    {
        $this->assertSame( 'catalogues' , Oihana::CATALOGUES );
        $this->assertSame( 'max'        , Oihana::MAX );
        $this->assertSame( 'minHeight'  , Oihana::MIN_HEIGHT );
        $this->assertSame( 'minWidth'   , Oihana::MIN_WIDTH );
        $this->assertSame( 'photoData'  , Oihana::PHOTO_DATA );
        $this->assertSame( 'resource'   , Oihana::RESOURCE );
    }

    /**
     * The author is a key or a raw projection ; the issues say what is wrong, an empty list that all is well.
     */
    public function testAuthorAndIssues(): void
    {
        $author = [ Schema::_KEY => '100900' , Schema::GIVEN_NAME => 'Ada' ] ;

        $property = new MediaProperty([ MediaProperty::AUTHOR => $author , MediaProperty::ISSUES => [ 'unknownCatalogue' ] ]);

        $this->assertSame( $author                , $property->author );
        $this->assertSame( [ 'unknownCatalogue' ] , $property->issues );
        $this->assertSame( '100900'               , new MediaProperty([ MediaProperty::AUTHOR => '100900' ])->author );
        $this->assertSame( []                     , new MediaProperty([ MediaProperty::ISSUES => [] ])->issues );
    }

    public function testConstructorCopiesTheProperty(): void
    {
        $property = new MediaProperty
        ([
            'name'                    => 'photos' ,
            MediaProperty::RESOURCE   => 'books' ,
            MediaProperty::CATALOGUES => [ 'posters' ] ,
            MediaProperty::MAX        => 12 ,
            MediaProperty::MIN_WIDTH  => 800 ,
            MediaProperty::MIME_TYPES => [ 'image/webp' , 'image/jpeg' ] ,
        ]);

        $this->assertSame( 'photos'                        , $property->name );
        $this->assertSame( 'books'                         , $property->resource );
        $this->assertSame( [ 'posters' ]                   , $property->catalogues );
        $this->assertSame( 12                              , $property->max );
        $this->assertSame( 800                             , $property->minWidth );
        $this->assertSame( [ 'image/webp' , 'image/jpeg' ] , $property->mimeTypes );
    }

    /**
     * @throws ReflectionException
     */
    public function testCataloguesViaReflectionAreHydrated(): void
    {
        $property = new Reflection()->hydrate
        (
            [
                'name'                    => 'photos' ,
                MediaProperty::CATALOGUES => [ [ 'name' => 'posters' , MediaCatalogue::PUBLIC => true ] ] ,
            ],
            MediaProperty::class
        );

        $this->assertInstanceOf( MediaCatalogue::class , $property->catalogues[ 0 ] );
        $this->assertTrue( $property->catalogues[ 0 ]->public );
    }

    public function testJsonSerializeExposesType(): void
    {
        $data = new MediaProperty([ 'name' => 'cover' , MediaProperty::RESOURCE => 'albums' , MediaProperty::MAX => 1 ])->jsonSerialize();

        $this->assertSame( 'MediaProperty'             , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'albums'                    , $data[ MediaProperty::RESOURCE ] );
        $this->assertSame( 1                           , $data[ MediaProperty::MAX ] );
    }
}
