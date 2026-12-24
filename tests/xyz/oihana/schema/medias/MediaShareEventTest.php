<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\Action;
use org\schema\constants\Schema;

use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaDeposit;
use xyz\oihana\schema\medias\MediaFolder;
use xyz\oihana\schema\medias\MediaShareEvent;
use xyz\oihana\schema\medias\MediaShareLink;

class MediaShareEventTest extends TestCase
{
    /**
     * A document as a library reads it from its database.
     */
    private const array RECORD =
    [
        Schema::_KEY               => '100080' ,
        Schema::ADDITIONAL_TYPE    => 'fileDownloaded' ,
        Schema::START_TIME         => '2030-01-15T09:30:00Z' ,
        MediaShareEvent::ANCESTORS => [ '100042' , '100043' ] ,
        MediaShareEvent::ATTEMPTS  => 5 ,
        MediaShareEvent::BYTES     => 482113 ,
        MediaShareEvent::CATALOGUE => 'posters' ,
        MediaShareEvent::DEPOSIT   => '100090' ,
        MediaShareEvent::FILES     => 12 ,
        MediaShareEvent::FOLDER    => '100043' ,
        MediaShareEvent::IP        => '203.0.113.7' ,
        MediaShareEvent::LINK      => '100070' ,
        MediaShareEvent::MEDIA     => '100055' ,
        MediaShareEvent::PURGE_AT  => '2031-01-15T09:30:00Z' ,
        MediaShareEvent::REASON    => 'infected' ,
        MediaShareEvent::USER      => '100900' ,
    ] ;

    public function testIsAnAction(): void
    {
        $this->assertInstanceOf( Action::class , new MediaShareEvent() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'                 , MediaShareEvent::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaShareEvent' , MediaShareEvent::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $resource = new MediaShareEvent( self::RECORD ) ;
        $data     = $resource->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
        }

        $this->assertSame( 'MediaShareEvent' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
    }

    /**
     * @throws ReflectionException
     */
    public function testViaReflectionTheResourcesAreHydrated(): void
    {
        $event = new Reflection()->hydrate
        (
            [
                MediaShareEvent::ANCESTORS => [ '100042' , '100043' ] ,
                MediaShareEvent::CATALOGUE => [ Schema::_KEY => 'posters' ] ,
                MediaShareEvent::DEPOSIT   => [ Schema::_KEY => '100090' ] ,
                MediaShareEvent::FOLDER    => [ Schema::_KEY => '100043' ] ,
                MediaShareEvent::LINK      => [ Schema::_KEY => '100070' ] ,
            ] ,
            MediaShareEvent::class
        );

        $this->assertSame( [ '100042' , '100043' ]     , $event->ancestors );
        $this->assertInstanceOf( MediaCatalogue::class , $event->catalogue );
        $this->assertInstanceOf( MediaDeposit::class   , $event->deposit );
        $this->assertInstanceOf( MediaFolder::class    , $event->folder );
        $this->assertInstanceOf( MediaShareLink::class , $event->link );
    }
}
