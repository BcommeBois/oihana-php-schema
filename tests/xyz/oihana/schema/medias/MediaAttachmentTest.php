<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Intangible;
use org\schema\Thing;

use xyz\oihana\schema\medias\ImageObject;
use xyz\oihana\schema\medias\MediaAttachment;
use xyz\oihana\schema\medias\MediaResourceType;
use xyz\oihana\schema\medias\PdfObject;

class MediaAttachmentTest extends TestCase
{
    /**
     * A document as a library reads it from its database.
     */
    private const array RECORD =
    [
        Schema::_KEY              => '100060' ,
        Schema::_FROM             => 'books/100042' ,
        Schema::_TO               => 'medias/100055' ,
        Schema::ADDITIONAL_TYPE   => 'books' ,
        MediaAttachment::AUTHOR   => [ Schema::_KEY => '100900' ] ,
        MediaAttachment::MEDIA    => [ Schema::_KEY => '100055' ] ,
        MediaAttachment::ORIGIN   => 'manual' ,
        MediaAttachment::OWN      => true ,
        MediaAttachment::POSITION => 1 ,
        MediaAttachment::PROPERTY => 'photos' ,
    ] ;

    public function testIsIntangible(): void
    {
        $this->assertInstanceOf( Intangible::class , new MediaAttachment() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'                 , MediaAttachment::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaAttachment' , MediaAttachment::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $resource = new MediaAttachment( self::RECORD ) ;
        $data     = $resource->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
        }

        $this->assertSame( 'MediaAttachment' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
    }

    /**
     * A file chosen among those of the library says it : a false is served, not dropped.
     *
     * @throws ReflectionException
     */
    public function testAFileChosenInTheLibraryIsNotOwn(): void
    {
        $chosen = [ MediaAttachment::OWN => false ] ;

        $this->assertFalse( new MediaAttachment( $chosen )->jsonSerialize()[ MediaAttachment::OWN ] );
        $this->assertFalse( new Reflection()->hydrate( $chosen , MediaAttachment::class )->own );
        $this->assertNull( new MediaAttachment()->own ?? null );
    }

    /**
     * The media linked may be of any class : those of the images, the videos and the sounds do not extend the class of
     * the documents.
     *
     * @throws ReflectionException
     */
    public function testTheMediaMayBeOfAnyClass(): void
    {
        foreach ( [ new ImageObject() , new PdfObject() ] as $media )
        {
            $this->assertSame( $media , new MediaAttachment([ MediaAttachment::MEDIA => $media ])->media );
        }

        $this->assertSame( '100055' , new Reflection()->hydrate( [ MediaAttachment::MEDIA => '100055' ] , MediaAttachment::class )->media );
    }

    /**
     * Where a media is used, and why its property no longer takes it : what is read with the link goes through whole.
     */
    public function testItTellsItsResourceAndTheReasons(): void
    {
        $read =
        [
            Schema::ADDITIONAL_TYPE        => 'books' ,
            MediaAttachment::REASONS       => [ 'maxBytes' , 'mimeType' ] ,
            MediaAttachment::RESOURCE      => [ Schema::ADDITIONAL_TYPE => 'books' , Schema::ID => '100042' , Schema::NAME => null ] ,
            MediaAttachment::RESOURCE_TYPE => [ Schema::_KEY => 'books' , MediaResourceType::PATH => '/books' ] ,
        ] ;

        $resource = new MediaAttachment( $read ) ;

        foreach ( $read as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
        }

        $thing = new Thing([ Schema::NAME => 'The harbour' ]) ;

        $this->assertSame( $thing , new MediaAttachment([ MediaAttachment::RESOURCE => $thing ])->resource );
    }

    /**
     * The type of the resource is hydrated ; its key alone stays a key.
     *
     * @throws ReflectionException
     */
    public function testTheTypeOfTheResourceIsHydrated(): void
    {
        $hydrate = static fn( mixed $type ) :MediaAttachment => new Reflection()->hydrate( [ MediaAttachment::RESOURCE_TYPE => $type ] , MediaAttachment::class ) ;

        $type = $hydrate( [ Schema::_KEY => 'books' , MediaResourceType::PATH => '/books' ] )->resourceType ;

        $this->assertInstanceOf( MediaResourceType::class , $type );
        $this->assertSame( '/books' , $type->path );
        $this->assertSame( 'books'  , $hydrate( 'books' )->resourceType );
    }
}
