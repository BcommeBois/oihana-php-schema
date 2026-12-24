<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\MediaObject as SchemaMediaObject;

use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaDeposit;
use xyz\oihana\schema\medias\MediaObject;
use xyz\oihana\schema\medias\MediaShareLink;

class MediaDepositTest extends TestCase
{
    /**
     * A document as a library reads it from its database.
     */
    private const array RECORD =
    [
        Schema::_KEY               => '100090' ,
        Schema::NAME               => 'plan.pdf' ,
        Schema::ENCODING_FORMAT    => 'application/pdf' ,
        Schema::CONTENT_SIZE       => 482113 ,
        Schema::SHA256             => 'c0ffee' ,
        Schema::IS_PART_OF         => '100042' ,
        Schema::OWNER              => '100900' ,
        Schema::CREATED            => '2030-01-15T09:30:00Z' ,
        MediaDeposit::CAN          => [ 'accept' => true , 'delete' => true ] ,
        MediaDeposit::CATALOGUE    => 'posters' ,
        MediaDeposit::DEPOSITED_BY => 'visitor@example.org' ,
        MediaDeposit::EXAMINED     => '2030-01-15T09:30:04Z' ,
        MediaDeposit::LINK         => '100070' ,
        MediaDeposit::MEDIA        => '100055' ,
        MediaDeposit::NOTIFIED     => '2030-01-15T09:45:00Z' ,
        MediaDeposit::PURGE_DATE   => '2030-02-14T09:30:00Z' ,
        MediaDeposit::REASON       => 'infected' ,
        MediaDeposit::STATUS       => 'refused' ,
        MediaDeposit::THREAT       => 'Test-Signature' ,
    ] ;

    /**
     * 🔑 A deposit has the file of a media, and is none : what takes a media of the library does not take it.
     */
    public function testIsNotAMediaOfTheLibrary(): void
    {
        $deposit = new MediaDeposit() ;

        $this->assertInstanceOf( SchemaMediaObject::class , $deposit );
        $this->assertNotInstanceOf( MediaObject::class , $deposit );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'              , MediaDeposit::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaDeposit' , MediaDeposit::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $resource = new MediaDeposit( self::RECORD ) ;
        $data     = $resource->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
        }

        $this->assertSame( 'MediaDeposit' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
    }

    /**
     * @throws ReflectionException
     */
    public function testViaReflectionTheResourcesAreHydrated(): void
    {
        $deposit = new Reflection()->hydrate
        (
            [
                MediaDeposit::CATALOGUE => [ Schema::_KEY => 'posters' ] ,
                MediaDeposit::LINK      => [ Schema::_KEY => '100070' ] ,
            ] ,
            MediaDeposit::class
        );

        $this->assertInstanceOf( MediaCatalogue::class , $deposit->catalogue );
        $this->assertInstanceOf( MediaShareLink::class , $deposit->link );
    }
}
