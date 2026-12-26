<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\Collection;

use xyz\oihana\schema\auth\Service;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaFolder;

class MediaFolderTest extends TestCase
{
    /**
     * A document as a library reads it from its database.
     */
    private const array RECORD =
    [
        Schema::_KEY                     => '100043' ,
        Schema::NAME                     => 'Exhibitions' ,
        Schema::DESCRIPTION              => 'The posters of the exhibitions' ,
        Schema::IS_PART_OF               => '100042' ,
        Schema::AUTHOR                   => [ Schema::_KEY => '100900' ] ,
        MediaFolder::ANCESTORS           => [ [ Schema::_KEY => '100042' ] ] ,
        MediaFolder::ANCESTORS_TRUNCATED => true ,
        MediaFolder::CAN                 => [ 'upload' => true ] ,
        MediaFolder::CATALOGUE           => 'posters' ,
        MediaFolder::CLOSED              => true ,
        MediaFolder::CLOSED_DATE         => '2030-01-15T09:30:00Z' ,
        MediaFolder::CLOSING             => [ 'medias' => 12 , 'shares' => 3 ] ,
        MediaFolder::CLOSED_IN           => [ Schema::_KEY => '100043' ] ,
        MediaFolder::COLOR               => '#1565C0' ,
        MediaFolder::IN_CATALOGUE        => [ Schema::_KEY => 'posters' ] ,
        MediaFolder::LINK_RULES          => [ 'canDownload' => false ] ,
        MediaFolder::NOTIFIES_MANAGERS   => true ,
        MediaFolder::PENDING_DEPOSITS    => 2 ,
        MediaFolder::SERVICE             => [ Schema::_KEY => '100800' ] ,
    ] ;

    public function testIsACollection(): void
    {
        $this->assertInstanceOf( Collection::class , new MediaFolder() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'             , MediaFolder::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaFolder' , MediaFolder::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $resource = new MediaFolder( self::RECORD ) ;
        $data     = $resource->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
        }

        $this->assertSame( 'MediaFolder' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
    }

    /**
     * None and not told are two answers : a reader who may not see the files is told nothing.
     *
     * @throws ReflectionException
     */
    public function testNoPendingDepositIsToldAsZero(): void
    {
        $this->assertSame( 0 , new MediaFolder( [ MediaFolder::PENDING_DEPOSITS => 0 ] )->jsonSerialize()[ MediaFolder::PENDING_DEPOSITS ] );
        $this->assertArrayNotHasKey( MediaFolder::PENDING_DEPOSITS , new MediaFolder( [ Schema::NAME => 'Exhibitions' ] )->jsonSerialize() );
    }

    /**
     * @throws ReflectionException
     */
    public function testViaReflectionTheResourcesAreHydrated(): void
    {
        $folder = new Reflection()->hydrate( self::RECORD , MediaFolder::class ) ;

        $this->assertInstanceOf( MediaFolder::class    , $folder->ancestors[ 0 ] );
        $this->assertInstanceOf( MediaFolder::class    , $folder->closedIn );
        $this->assertInstanceOf( MediaCatalogue::class , $folder->inCatalogue );
        $this->assertInstanceOf( Service::class        , $folder->service );
        $this->assertSame( 'posters'                   , $folder->catalogue );
        $this->assertTrue( $folder->closed );
    }
}
