<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Intangible;

use xyz\oihana\schema\auth\traits\HasProtectedResource;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaStorage;

class MediaStorageTest extends TestCase
{
    public function testDefaults(): void
    {
        $storage = new MediaStorage();

        $this->assertNull( $storage->alertFreeBytes ?? null );
        $this->assertNull( $storage->author         ?? null );
        $this->assertNull( $storage->cache          ?? null );
        $this->assertNull( $storage->can            ?? null );
        $this->assertNull( $storage->catalogues     ?? null );
        $this->assertNull( $storage->driver         ?? null );
        $this->assertNull( $storage->freeBytes      ?? null );
        $this->assertNull( $storage->mediaCount     ?? null );
        $this->assertNull( $storage->minFreeBytes   ?? null );
        $this->assertNull( $storage->root           ?? null );
        $this->assertNull( $storage->secret         ?? null );
        $this->assertNull( $storage->totalBytes     ?? null );
        $this->assertNull( $storage->trashBytes     ?? null );
        $this->assertNull( $storage->trashCount     ?? null );
        $this->assertNull( $storage->usedBytes      ?? null );
        $this->assertNull( $storage->writes         ?? null );
        $this->assertNull( $storage->system         ?? null );
        $this->assertNull( $storage->protected      ?? null );
    }

    public function testIsIntangible(): void
    {
        $this->assertInstanceOf( Intangible::class , new MediaStorage() );
    }

    public function testProtectionFlagsComeFromHasProtectedResource(): void
    {
        $this->assertContains( HasProtectedResource::class , class_uses( MediaStorage::class ) );
    }

    public function testContext(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz' , MediaStorage::CONTEXT );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'alertFreeBytes' , MediaStorage::ALERT_FREE_BYTES );
        $this->assertSame( 'author'         , MediaStorage::AUTHOR );
        $this->assertSame( 'cache'          , MediaStorage::CACHE );
        $this->assertSame( 'can'            , MediaStorage::CAN );
        $this->assertSame( 'catalogues'     , MediaStorage::CATALOGUES );
        $this->assertSame( 'color'          , MediaStorage::COLOR );
        $this->assertSame( 'driver'         , MediaStorage::DRIVER );
        $this->assertSame( 'freeBytes'      , MediaStorage::FREE_BYTES );
        $this->assertSame( 'mediaCount'     , MediaStorage::MEDIA_COUNT );
        $this->assertSame( 'minFreeBytes'   , MediaStorage::MIN_FREE_BYTES );
        $this->assertSame( 'protected'      , MediaStorage::PROTECTED );
        $this->assertSame( 'root'           , MediaStorage::ROOT );
        $this->assertSame( 'secret'         , MediaStorage::SECRET );
        $this->assertSame( 'system'         , MediaStorage::SYSTEM );
        $this->assertSame( 'totalBytes'     , MediaStorage::TOTAL_BYTES );
        $this->assertSame( 'trashBytes'     , MediaStorage::TRASH_BYTES );
        $this->assertSame( 'trashCount'     , MediaStorage::TRASH_COUNT );
        $this->assertSame( 'usedBytes'      , MediaStorage::USED_BYTES );
        $this->assertSame( 'writes'         , MediaStorage::WRITES );
    }

    public function testConstantsAggregatedIntoOihana(): void
    {
        $this->assertSame( 'alertFreeBytes' , Oihana::ALERT_FREE_BYTES );
        $this->assertSame( 'driver'         , Oihana::DRIVER );
        $this->assertSame( 'freeBytes'      , Oihana::FREE_BYTES );
        $this->assertSame( 'minFreeBytes'   , Oihana::MIN_FREE_BYTES );
        $this->assertSame( 'root'           , Oihana::ROOT );
        $this->assertSame( 'secret'         , Oihana::SECRET );
        $this->assertSame( 'totalBytes'     , Oihana::TOTAL_BYTES );
    }

    public function testConstructorCopiesTheStorage(): void
    {
        $storage = new MediaStorage
        ([
            'name'                         => 'archive' ,
            'alternateName'                => [ 'en' => 'Archive disk' , 'fr' => 'Disque des archives' ] ,
            MediaStorage::DRIVER           => 'disk' ,
            MediaStorage::ROOT             => '/srv/archive/files' ,
            MediaStorage::CACHE            => '/srv/archive/copies' ,
            MediaStorage::SECRET           => 'archive.credentials' ,
            MediaStorage::MIN_FREE_BYTES   => 10737418240 ,
            MediaStorage::ALERT_FREE_BYTES => 26843545600 ,
            MediaStorage::SYSTEM           => true ,
            MediaStorage::CAN              => [ 'update' => true , 'rules' => false ] ,
        ]);

        $this->assertSame( 'archive'                                               , $storage->name );
        $this->assertSame( [ 'en' => 'Archive disk' , 'fr' => 'Disque des archives' ] , $storage->alternateName );
        $this->assertSame( 'disk'                                                  , $storage->driver );
        $this->assertSame( '/srv/archive/files'                                    , $storage->root );
        $this->assertSame( '/srv/archive/copies'                                   , $storage->cache );
        $this->assertSame( 'archive.credentials'                                   , $storage->secret );
        $this->assertSame( 10737418240                                             , $storage->minFreeBytes );
        $this->assertSame( 26843545600                                             , $storage->alertFreeBytes );
        $this->assertTrue( $storage->system );
        $this->assertSame( [ 'update' => true , 'rules' => false ]                 , $storage->can );
    }

    /**
     * An empty write surface is a statement — « read-only » — and must survive the round trip as an empty array.
     */
    public function testEmptyWritesStaysAnEmptyArray(): void
    {
        $data = (array) new MediaStorage([ MediaStorage::WRITES => [] ])->jsonSerialize();

        $this->assertArrayHasKey( MediaStorage::WRITES , $data );
        $this->assertSame( [] , $data[ MediaStorage::WRITES ] );
    }

    /**
     * @throws ReflectionException
     */
    public function testCataloguesViaReflectionAreHydrated(): void
    {
        $storage = new Reflection()->hydrate
        (
            [
                'name'                   => 'archive' ,
                MediaStorage::CATALOGUES => [ [ 'name' => 'posters' ] ] ,
            ],
            MediaStorage::class
        );

        $this->assertInstanceOf( MediaStorage::class   , $storage );
        $this->assertInstanceOf( MediaCatalogue::class , $storage->catalogues[ 0 ] );
        $this->assertSame( 'posters' , $storage->catalogues[ 0 ]->name );
    }

    public function testJsonSerializeExposesTypeAndRoom(): void
    {
        $data = new MediaStorage
        ([
            'name'                    => 'archive' ,
            MediaStorage::DRIVER      => 'disk' ,
            MediaStorage::TOTAL_BYTES => 107374182400 ,
            MediaStorage::FREE_BYTES  => 53687091200 ,
            MediaStorage::USED_BYTES  => 1073741824 ,
            MediaStorage::MEDIA_COUNT => 128 ,
            MediaStorage::TRASH_COUNT => 4 ,
            MediaStorage::TRASH_BYTES => 4194304 ,
        ])->jsonSerialize();

        $this->assertSame( 'MediaStorage'              , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'disk'                      , $data[ MediaStorage::DRIVER ] );
        $this->assertSame( 107374182400                , $data[ MediaStorage::TOTAL_BYTES ] );
        $this->assertSame( 53687091200                 , $data[ MediaStorage::FREE_BYTES ] );
        $this->assertSame( 1073741824                  , $data[ MediaStorage::USED_BYTES ] );
        $this->assertSame( 128                         , $data[ MediaStorage::MEDIA_COUNT ] );
        $this->assertSame( 4                           , $data[ MediaStorage::TRASH_COUNT ] );
        $this->assertSame( 4194304                     , $data[ MediaStorage::TRASH_BYTES ] );
    }
}
