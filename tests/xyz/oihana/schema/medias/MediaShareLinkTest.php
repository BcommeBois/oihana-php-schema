<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Intangible;

use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaShareLink;

class MediaShareLinkTest extends TestCase
{
    /**
     * A document as a library reads it from its database.
     */
    private const array RECORD =
    [
        Schema::_KEY                  => '100070' ,
        Schema::ADDITIONAL_TYPE       => 'folder' ,
        Schema::NAME                  => 'Press kit' ,
        Schema::URL                   => 'https://share.example.org/100070' ,
        MediaShareLink::AUTHOR        => [ Schema::_KEY => '100900' ] ,
        MediaShareLink::CATALOGUE     => 'posters' ,
        MediaShareLink::EXPIRES       => '2030-01-31T00:00:00Z' ,
        MediaShareLink::MAIL_ASKED    => '2030-01-15T09:30:00Z' ,
        MediaShareLink::MAIL_STATUS   => 'sent' ,
        MediaShareLink::NOTIFIED      => '2030-01-15T09:31:00Z' ,
        MediaShareLink::ROLE          => 'view' ,
        MediaShareLink::STATUS        => 'active' ,
        MediaShareLink::OBJECT        => '100042' ,
        MediaShareLink::CAN_DOWNLOAD  => true ,
        MediaShareLink::CAN_RESUME    => false ,
        MediaShareLink::CLOSED_DATE   => '2030-01-15T09:30:00Z' ,
        MediaShareLink::DOWNLOADS     => 3 ,
        MediaShareLink::EMAIL         => 'reader@example.org' ,
        MediaShareLink::HAS_PASSWORD  => true ,
        MediaShareLink::LAST_OPENED   => '2030-01-16T10:00:00Z' ,
        MediaShareLink::MAX_DOWNLOADS => 20 ,
        MediaShareLink::OPENED        => 4 ,
        MediaShareLink::PASSWORD      => 'a hash' ,
        MediaShareLink::PAUSE_REASON  => 'closedAgain' ,
        MediaShareLink::SALT          => 'a salt' ,
        MediaShareLink::VOUCHED_BY    => [ Schema::_KEY => '100900' ] ,
    ] ;

    public function testIsIntangible(): void
    {
        $this->assertInstanceOf( Intangible::class , new MediaShareLink() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'                , MediaShareLink::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaShareLink' , MediaShareLink::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $resource = new MediaShareLink( self::RECORD ) ;
        $data     = $resource->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
        }

        $this->assertSame( 'MediaShareLink' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
    }

    /**
     * A link that takes files keeps its caps, and what it took.
     *
     * @throws ReflectionException
     */
    public function testALinkOfDepositKeepsItsCapsAndWhatItTook(): void
    {
        $record =
        [
            Schema::ADDITIONAL_TYPE         => 'folder' ,
            MediaShareLink::BYTES           => 5785356 ,
            MediaShareLink::FILES           => 12 ,
            MediaShareLink::MAX_FILES       => 200 ,
            MediaShareLink::MAX_TOTAL_BYTES => 2147483648 ,
            MediaShareLink::ROLE            => 'deposit' ,
        ] ;

        $this->assertSame( $record , array_intersect_key( new MediaShareLink( $record )->jsonSerialize() , $record ) );
    }

    /**
     * 🔑 One name says what a link opens, the one of every other resource of a library.
     *
     * @throws ReflectionException
     */
    public function testNamesWhatItOpensWithItsAdditionalTypeOnly(): void
    {
        $data = new MediaShareLink( [ Schema::ADDITIONAL_TYPE => 'media' , 'type' => 'media' ] )->jsonSerialize() ;

        $this->assertSame( 'media' , $data[ Schema::ADDITIONAL_TYPE ] );
        $this->assertArrayNotHasKey( 'type' , $data );
    }

    /**
     * @throws ReflectionException
     */
    public function testViaReflectionTheCatalogueIsHydrated(): void
    {
        $catalogue = new Reflection()->hydrate( [ MediaShareLink::CATALOGUE => [ Schema::_KEY => 'posters' ] ] , MediaShareLink::class )->catalogue ;

        $this->assertInstanceOf( MediaCatalogue::class , $catalogue );
        $this->assertSame( 'posters' , $catalogue->_key );
    }
}
