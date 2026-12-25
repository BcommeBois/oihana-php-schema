<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionException;
use ReflectionProperty;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\MediaObject as SchemaMediaObject;
use org\schema\helpers\SchemaResolver;

use xyz\oihana\schema\auth\Service;
use xyz\oihana\schema\medias\ArchiveObject;
use xyz\oihana\schema\medias\AudioObject;
use xyz\oihana\schema\medias\DocumentObject;
use xyz\oihana\schema\medias\ImageObject;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaFolder;
use xyz\oihana\schema\medias\MediaObject;
use xyz\oihana\schema\medias\MediaStorage;
use xyz\oihana\schema\medias\PdfObject;
use xyz\oihana\schema\medias\traits\HasMediaPlace;
use xyz\oihana\schema\medias\traits\HasMediaRecord;
use xyz\oihana\schema\medias\VideoObject;

class MediaObjectTest extends TestCase
{
    /**
     * A media as a library reads it from its database : its accounts and its folders are projected arrays.
     */
    private const array RECORD =
    [
        Schema::_KEY                      => '100055' ,
        Schema::URL                       => 'https://api.example.org/medias/100055' ,
        Schema::NAME                      => 'poster.jpg' ,
        Schema::ALTERNATE_NAME            => 'The poster' ,
        Schema::DESCRIPTION               => 'The poster of the exhibition' ,
        Schema::KEYWORDS                  => 'poster, exhibition' ,
        Schema::IN_LANGUAGE               => 'en' ,
        Schema::IS_PART_OF                => '100043' ,
        Schema::ENCODING_FORMAT           => 'image/jpeg' ,
        Schema::CONTENT_SIZE              => 482113 ,
        Schema::SHA256                    => 'c0ffee' ,
        Schema::WIDTH                     => 1200 ,
        Schema::HEIGHT                    => 800 ,
        Schema::DURATION                  => 'PT1M30S' ,
        Schema::UPLOAD_DATE               => '2030-01-15T09:30:00Z' ,
        Schema::CONTENT_URL               => 'https://api.example.org/medias/100055/content' ,
        Schema::EMBED_URL                 => 'https://player.example.org/100055' ,
        Schema::OWNER                     => [ Schema::_KEY => '100900' , Schema::GIVEN_NAME => 'Ada' ] ,
        Schema::AUTHOR                    => [ Schema::_KEY => '100900' , Schema::GIVEN_NAME => 'Ada' ] ,
        Schema::CONTRIBUTOR               => [ [ Schema::_KEY => '100901' , Schema::GIVEN_NAME => 'Grace' ] ] ,
        Schema::DATE_CREATED              => '2030-01-10T08:00:00Z' ,
        Schema::DATE_PUBLISHED            => '2030-01-16T08:00:00Z' ,
        Schema::CONTENT_LOCATION          => [ Schema::GEO => [ Schema::LATITUDE => 47.5 , Schema::LONGITUDE => 0.5 ] ] ,
        Schema::LICENSE                   => 'https://example.org/licence' ,
        Schema::COPYRIGHT_HOLDER          => 'The museum' ,
        Schema::CREDIT_TEXT               => 'Photo : the museum' ,
        Schema::EXPIRES                   => '2031-01-01T00:00:00Z' ,
        Schema::CREATED                   => '2030-01-15T09:30:00Z' ,
        Schema::MODIFIED                  => '2030-01-15T09:30:00Z' ,
        MediaObject::ANCESTORS            => [ [ Schema::_KEY => '100042' ] , [ Schema::_KEY => '100043' ] ] ,
        MediaObject::ANCESTORS_TRUNCATED  => true ,
        MediaObject::CAN                  => [ 'update' => true , 'trash' => false ] ,
        MediaObject::CAPTION              => 'The poster, on the door' ,
        MediaObject::CATALOGUE            => 'posters' ,
        MediaObject::CLOSED_IN            => [ Schema::_KEY => '100043' ] ,
        MediaObject::COMPANIONS           => [ [ 'role' => 'thumbnail' , Schema::ENCODING_FORMAT => 'image/webp' , Schema::WIDTH => 905 , Schema::HEIGHT => 1280 ] ] ,
        MediaObject::DEPOSITED_BY         => 'visitor@example.org' ,
        MediaObject::EXIF_DATA            => [ [ Schema::NAME => 'make' , Schema::VALUE => 'Acme' ] ] ,
        MediaObject::IN_CATALOGUE         => [ Schema::_KEY => 'posters' , Schema::NAME => 'posters' ] ,
        MediaObject::LINK_RULES           => [ 'passwordRequired' => true ] ,
        MediaObject::NATURE               => 'hosted' ,
        MediaObject::NOTIFIES_MANAGERS    => false ,
        MediaObject::NUMBER_OF_PAGES      => 12 ,
        MediaObject::PEAKS                => [ 0 , 0.06 , 0.42 , 1 , 0.38 ] ,
        MediaObject::PROVENANCE           => 'uploaded' ,
        MediaObject::PUBLICATION          => 'paused' ,
        MediaObject::PUBLISHED_BY         => [ Schema::_KEY => '100900' ] ,
        MediaObject::PURGE_DATE           => '2030-02-20T00:00:00Z' ,
        MediaObject::SERVICE              => [ Schema::_KEY => '100800' , Schema::NAME => 'robot' ] ,
        MediaObject::SOURCE               => [ 'name' => 'archive' , 'identifier' => 'A-12' ] ,
        MediaObject::STORAGE              => 'archive' ,
        MediaObject::SUBTITLES            => [ [ Schema::IN_LANGUAGE => 'fr' , Schema::NAME => 'Français' , Schema::ENCODING_FORMAT => 'text/vtt' , Schema::CONTENT_URL => 'https://api.example.org/medias/100055/content?subtitle=fr' ] ] ,
        MediaObject::THUMBNAIL            => [ [ Schema::NAME => 'thumb' , Schema::WIDTH => 160 ] ] ,
        MediaObject::TRASHED              => '2030-01-20T00:00:00Z' ,
        MediaObject::TRASHED_BY           => [ Schema::_KEY => '100901' ] ,
    ] ;

    /**
     * @return array<string,array{class-string<SchemaMediaObject>}>
     */
    public static function classes(): array
    {
        return
        [
            'archive'  => [ ArchiveObject::class  ] ,
            'audio'    => [ AudioObject::class    ] ,
            'document' => [ DocumentObject::class ] ,
            'image'    => [ ImageObject::class    ] ,
            'media'    => [ MediaObject::class    ] ,
            'pdf'      => [ PdfObject::class      ] ,
            'video'    => [ VideoObject::class    ] ,
        ];
    }

    public function testIsTheMediaObjectOfSchema(): void
    {
        $this->assertInstanceOf( SchemaMediaObject::class , new MediaObject() );
        $this->assertContains( HasMediaRecord::class , class_uses( MediaObject::class ) );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'             , MediaObject::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaObject' , MediaObject::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare : every class takes the whole record,
     * the default one included, which a media read in part, without its type, receives.
     *
     * @param class-string<SchemaMediaObject> $class
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'classes' )]
    public function testEveryClassKeepsTheWholeRecord( string $class ): void
    {
        $media = new $class( self::RECORD ) ;
        $data  = $media->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $media->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]    , $property );
        }

        $this->assertSame( new ReflectionClass( $class )->getShortName() , $data[ Schema::AT_TYPE ] );
    }

    /**
     * A property the class declares, and the document does not give, is not served.
     *
     * @param class-string<SchemaMediaObject> $class
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'classes' )]
    public function testAPropertyNotGivenIsNotServed( string $class ): void
    {
        $media = new $class([ Schema::_KEY => '100055' ]) ;

        $this->assertFalse( isset( $media->trashed ) );
        $this->assertFalse( new ReflectionProperty( $class , 'trashed' )->isInitialized( $media ) );
        $this->assertSame( [ Schema::AT_TYPE , Schema::AT_CONTEXT , Schema::_KEY ] , array_keys( $media->jsonSerialize() ) );
    }

    /**
     * The class of a media follows its `additionalType`.
     *
     * @param class-string<SchemaMediaObject> $class
     */
    #[DataProvider( 'classes' )]
    public function testTheTypeChoosesTheClass( string $class ): void
    {
        $map = [] ;

        foreach ( self::classes() as [ $known ] )
        {
            $map[ $known::getSchemaType() ] = $known ;
        }

        $this->assertCount( 7 , $map );

        $resolver = new SchemaResolver( Schema::ADDITIONAL_TYPE , $map , MediaObject::class ) ;

        $this->assertSame( $class             , $resolver([ Schema::ADDITIONAL_TYPE => $class::getSchemaType() ]) );
        $this->assertSame( MediaObject::class , $resolver([ Schema::NAME => 'read in part' ]) );
    }

    /**
     * @param class-string<SchemaMediaObject> $class
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'classes' )]
    public function testViaReflectionTheResourcesAreHydrated( string $class ): void
    {
        $media = new Reflection()->hydrate
        (
            [
                ...self::RECORD ,
                MediaObject::CATALOGUE => [ Schema::_KEY => 'posters' ] ,
                MediaObject::STORAGE   => [ Schema::_KEY => 'archive' ] ,
            ] ,
            $class
        );

        $this->assertInstanceOf( $class                , $media );
        $this->assertInstanceOf( MediaFolder::class    , $media->ancestors[ 1 ] );
        $this->assertInstanceOf( MediaCatalogue::class , $media->catalogue );
        $this->assertInstanceOf( MediaFolder::class    , $media->closedIn );
        $this->assertInstanceOf( MediaCatalogue::class , $media->inCatalogue );
        $this->assertInstanceOf( Service::class        , $media->service );
        $this->assertInstanceOf( MediaStorage::class   , $media->storage );
        $this->assertSame( 482113                      , $media->contentSize );
    }

    /**
     * A subtitle is a file kept with its video, not a media of the library : it is the MediaObject of schema.org.
     *
     * @param class-string<SchemaMediaObject> $class
     *
     * @throws ReflectionException
     */
    #[DataProvider( 'classes' )]
    public function testViaReflectionASubtitleIsAMediaObjectOfSchema( string $class ): void
    {
        $subtitle = new Reflection()->hydrate( self::RECORD , $class )->subtitles[ 0 ] ;

        $this->assertSame( SchemaMediaObject::class   , $subtitle::class );
        $this->assertSame( 'fr'                       , $subtitle->inLanguage );
        $this->assertSame( 'Français'                 , $subtitle->name );
        $this->assertSame( 'MediaObject'              , $subtitle->jsonSerialize()[ Schema::AT_TYPE ] );
        $this->assertSame( SchemaMediaObject::CONTEXT , $subtitle->jsonSerialize()[ Schema::AT_CONTEXT ] );
    }

    /**
     * @throws ReflectionException
     */
    public function testViaReflectionBareKeysStayRaw(): void
    {
        $media = new Reflection()->hydrate
        (
            [
                MediaObject::ANCESTORS => [ '100042' , '100043' ] ,
                MediaObject::CATALOGUE => 'posters' ,
                MediaObject::CLOSED_IN => '100043' ,
                MediaObject::SERVICE   => null ,
                MediaObject::STORAGE   => 'archive' ,
            ] ,
            MediaObject::class
        );

        $this->assertSame( [ '100042' , '100043' ] , $media->ancestors );
        $this->assertSame( 'posters'               , $media->catalogue );
        $this->assertSame( '100043'                , $media->closedIn );
        $this->assertSame( 'archive'               , $media->storage );
        $this->assertNull( $media->service );
    }

    public function testThePlaceIsSharedWithTheFolder(): void
    {
        $this->assertContains( HasMediaPlace::class , class_uses( HasMediaRecord::class ) );
        $this->assertContains( HasMediaPlace::class , class_uses( MediaFolder::class ) );
    }
}
