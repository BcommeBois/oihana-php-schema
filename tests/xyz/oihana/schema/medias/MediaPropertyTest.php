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

        $this->assertNull( $property->author            ?? null );
        $this->assertNull( $property->catalogues        ?? null );
        $this->assertNull( $property->declared          ?? null );
        $this->assertNull( $property->issues            ?? null );
        $this->assertNull( $property->max               ?? null );
        $this->assertNull( $property->maxBytes          ?? null );
        $this->assertNull( $property->mediaCount        ?? null );
        $this->assertNull( $property->mimeTypes         ?? null );
        $this->assertNull( $property->minHeight         ?? null );
        $this->assertNull( $property->minWidth          ?? null );
        $this->assertNull( $property->onRemove          ?? null );
        $this->assertNull( $property->photoData         ?? null );
        $this->assertNull( $property->required          ?? null );
        $this->assertNull( $property->resource          ?? null );
        $this->assertNull( $property->system            ?? null );
        $this->assertNull( $property->trashCount        ?? null );
        $this->assertNull( $property->unadmittedCount   ?? null );
        $this->assertNull( $property->unadmittedReasons ?? null );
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
        $this->assertSame( 'author'            , MediaProperty::AUTHOR );
        $this->assertSame( 'catalogues'        , MediaProperty::CATALOGUES );
        $this->assertSame( 'declared'          , MediaProperty::DECLARED );
        $this->assertSame( 'issues'            , MediaProperty::ISSUES );
        $this->assertSame( 'max'               , MediaProperty::MAX );
        $this->assertSame( 'maxBytes'          , MediaProperty::MAX_BYTES );
        $this->assertSame( 'mediaCount'        , MediaProperty::MEDIA_COUNT );
        $this->assertSame( 'mimeTypes'         , MediaProperty::MIME_TYPES );
        $this->assertSame( 'minHeight'         , MediaProperty::MIN_HEIGHT );
        $this->assertSame( 'minWidth'          , MediaProperty::MIN_WIDTH );
        $this->assertSame( 'onRemove'          , MediaProperty::ON_REMOVE );
        $this->assertSame( 'photoData'         , MediaProperty::PHOTO_DATA );
        $this->assertSame( 'required'          , MediaProperty::REQUIRED );
        $this->assertSame( 'resource'          , MediaProperty::RESOURCE );
        $this->assertSame( 'system'            , MediaProperty::SYSTEM );
        $this->assertSame( 'trashCount'        , MediaProperty::TRASH_COUNT );
        $this->assertSame( 'unadmittedCount'   , MediaProperty::UNADMITTED_COUNT );
        $this->assertSame( 'unadmittedReasons' , MediaProperty::UNADMITTED_REASONS );
    }

    public function testConstantsAggregatedIntoOihana(): void
    {
        $this->assertSame( 'catalogues'        , Oihana::CATALOGUES );
        $this->assertSame( 'declared'          , Oihana::DECLARED );
        $this->assertSame( 'max'               , Oihana::MAX );
        $this->assertSame( 'minHeight'         , Oihana::MIN_HEIGHT );
        $this->assertSame( 'minWidth'          , Oihana::MIN_WIDTH );
        $this->assertSame( 'onRemove'          , Oihana::ON_REMOVE );
        $this->assertSame( 'photoData'         , Oihana::PHOTO_DATA );
        $this->assertSame( 'required'          , Oihana::REQUIRED );
        $this->assertSame( 'resource'          , Oihana::RESOURCE );
        $this->assertSame( 'system'            , Oihana::SYSTEM );
        $this->assertSame( 'unadmittedCount'   , Oihana::UNADMITTED_COUNT );
        $this->assertSame( 'unadmittedReasons' , Oihana::UNADMITTED_REASONS );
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

    /**
     * What the property lets go, and who may remove it, go through whole : a false is served, not dropped.
     *
     * @throws ReflectionException
     */
    public function testWhatItLetsGoIsServedWhole(): void
    {
        $avatar = [ MediaProperty::ON_REMOVE => 'purge' , MediaProperty::REQUIRED => false , MediaProperty::SYSTEM => false ] ;
        $logo   = [ MediaProperty::ON_REMOVE => 'keep'  , MediaProperty::REQUIRED => true  , MediaProperty::SYSTEM => true  ] ;

        foreach ( [ $avatar , $logo ] as $rules )
        {
            $data     = new MediaProperty( $rules )->jsonSerialize() ;
            $hydrated = new Reflection()->hydrate( $rules , MediaProperty::class ) ;

            foreach ( $rules as $name => $value )
            {
                $this->assertSame( $value , $data[ $name ]       , $name );
                $this->assertSame( $value , $hydrated->{ $name } , $name );
            }
        }
    }

    /**
     * What is measured goes through whole : a zero, a false and an empty map say that all is well, and are served.
     *
     * @throws ReflectionException
     */
    public function testWhatItHoldsIsServedWhole(): void
    {
        $sound =
        [
            MediaProperty::DECLARED           => true ,
            MediaProperty::MEDIA_COUNT        => 12 ,
            MediaProperty::TRASH_COUNT        => 0 ,
            MediaProperty::UNADMITTED_COUNT   => 0 ,
            MediaProperty::UNADMITTED_REASONS => [] ,
        ] ;

        $narrowed =
        [
            MediaProperty::DECLARED           => false ,
            MediaProperty::MEDIA_COUNT        => 12 ,
            MediaProperty::TRASH_COUNT        => 1 ,
            MediaProperty::UNADMITTED_COUNT   => 2 ,
            MediaProperty::UNADMITTED_REASONS => [ 'maxBytes' => 2 , 'mimeType' => 1 ] ,
        ] ;

        foreach ( [ $sound , $narrowed ] as $measures )
        {
            $data     = new MediaProperty( $measures )->jsonSerialize() ;
            $hydrated = new Reflection()->hydrate( $measures , MediaProperty::class ) ;

            foreach ( $measures as $name => $value )
            {
                $this->assertSame( $value , $data[ $name ]       , $name );
                $this->assertSame( $value , $hydrated->{ $name } , $name );
            }
        }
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
