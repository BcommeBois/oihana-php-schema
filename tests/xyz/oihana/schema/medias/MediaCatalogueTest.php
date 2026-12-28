<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\Collection;

use xyz\oihana\schema\auth\traits\HasProtectedResource;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\Write;
use xyz\oihana\schema\medias\MediaCapture;
use xyz\oihana\schema\medias\MediaConversion;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaSize;
use xyz\oihana\schema\medias\MediaStorage;

class MediaCatalogueTest extends TestCase
{
    public function testDefaults(): void
    {
        $catalogue = new MediaCatalogue();

        $this->assertNull( $catalogue->autoPublish     ?? null );
        $this->assertNull( $catalogue->can             ?? null );
        $this->assertNull( $catalogue->captures        ?? null );
        $this->assertNull( $catalogue->conversions     ?? null );
        $this->assertNull( $catalogue->copies          ?? null );
        $this->assertNull( $catalogue->duplicates      ?? null );
        $this->assertNull( $catalogue->embeds          ?? null );
        $this->assertNull( $catalogue->formats         ?? null );
        $this->assertNull( $catalogue->maxBytes        ?? null );
        $this->assertNull( $catalogue->maxPixels       ?? null );
        $this->assertNull( $catalogue->maxTotalBytes   ?? null );
        $this->assertNull( $catalogue->mediaCount      ?? null );
        $this->assertNull( $catalogue->mimeTypes       ?? null );
        $this->assertNull( $catalogue->order           ?? null );
        $this->assertNull( $catalogue->photoData       ?? null );
        $this->assertNull( $catalogue->public          ?? null );
        $this->assertNull( $catalogue->quality         ?? null );
        $this->assertNull( $catalogue->security        ?? null );
        $this->assertNull( $catalogue->sizes           ?? null );
        $this->assertNull( $catalogue->storage         ?? null );
        $this->assertNull( $catalogue->trashBytes      ?? null );
        $this->assertNull( $catalogue->trashCount      ?? null );
        $this->assertNull( $catalogue->trashDays       ?? null );
        $this->assertNull( $catalogue->unadmittedCount ?? null );
        $this->assertNull( $catalogue->usedBytes       ?? null );
        $this->assertNull( $catalogue->writes          ?? null );
    }

    public function testIsCollection(): void
    {
        $this->assertInstanceOf( Collection::class , new MediaCatalogue() );
    }

    public function testProtectionFlagsComeFromHasProtectedResource(): void
    {
        $this->assertContains( HasProtectedResource::class , class_uses( MediaCatalogue::class ) );
    }

    public function testContext(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz' , MediaCatalogue::CONTEXT );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'autoPublish'     , MediaCatalogue::AUTO_PUBLISH );
        $this->assertSame( 'can'             , MediaCatalogue::CAN );
        $this->assertSame( 'captures'        , MediaCatalogue::CAPTURES );
        $this->assertSame( 'conversions'     , MediaCatalogue::CONVERSIONS );
        $this->assertSame( 'color'           , MediaCatalogue::COLOR );
        $this->assertSame( 'copies'          , MediaCatalogue::COPIES );
        $this->assertSame( 'duplicates'      , MediaCatalogue::DUPLICATES );
        $this->assertSame( 'embeds'          , MediaCatalogue::EMBEDS );
        $this->assertSame( 'formats'         , MediaCatalogue::FORMATS );
        $this->assertSame( 'icon'            , MediaCatalogue::ICON );
        $this->assertSame( 'maxBytes'        , MediaCatalogue::MAX_BYTES );
        $this->assertSame( 'maxPixels'       , MediaCatalogue::MAX_PIXELS );
        $this->assertSame( 'maxTotalBytes'   , MediaCatalogue::MAX_TOTAL_BYTES );
        $this->assertSame( 'mediaCount'      , MediaCatalogue::MEDIA_COUNT );
        $this->assertSame( 'mimeTypes'       , MediaCatalogue::MIME_TYPES );
        $this->assertSame( 'order'           , MediaCatalogue::ORDER );
        $this->assertSame( 'photoData'       , MediaCatalogue::PHOTO_DATA );
        $this->assertSame( 'protected'       , MediaCatalogue::PROTECTED );
        $this->assertSame( 'public'          , MediaCatalogue::PUBLIC );
        $this->assertSame( 'quality'         , MediaCatalogue::QUALITY );
        $this->assertSame( 'security'        , MediaCatalogue::SECURITY );
        $this->assertSame( 'sizes'           , MediaCatalogue::SIZES );
        $this->assertSame( 'storage'         , MediaCatalogue::STORAGE );
        $this->assertSame( 'system'          , MediaCatalogue::SYSTEM );
        $this->assertSame( 'trashBytes'      , MediaCatalogue::TRASH_BYTES );
        $this->assertSame( 'trashCount'      , MediaCatalogue::TRASH_COUNT );
        $this->assertSame( 'trashDays'       , MediaCatalogue::TRASH_DAYS );
        $this->assertSame( 'unadmittedCount' , MediaCatalogue::UNADMITTED_COUNT );
        $this->assertSame( 'usedBytes'       , MediaCatalogue::USED_BYTES );
        $this->assertSame( 'writes'          , MediaCatalogue::WRITES );
    }

    public function testConstantsAggregatedIntoOihana(): void
    {
        $this->assertSame( 'autoPublish'   , Oihana::AUTO_PUBLISH );
        $this->assertSame( 'captures'      , Oihana::CAPTURES );
        $this->assertSame( 'conversions'   , Oihana::CONVERSIONS );
        $this->assertSame( 'copies'        , Oihana::COPIES );
        $this->assertSame( 'duplicates'    , Oihana::DUPLICATES );
        $this->assertSame( 'embeds'        , Oihana::EMBEDS );
        $this->assertSame( 'maxTotalBytes' , Oihana::MAX_TOTAL_BYTES );
        $this->assertSame( 'mimeTypes'     , Oihana::MIME_TYPES );
        $this->assertSame( 'security'      , Oihana::SECURITY );
        $this->assertSame( 'storage'       , Oihana::STORAGE );
        $this->assertSame( 'trashDays'     , Oihana::TRASH_DAYS );
    }

    /**
     * A catalogue that does not publish says it : a false is served, not dropped.
     *
     * @throws ReflectionException
     */
    public function testAutoPublishIsServedEvenWhenItIsFalse(): void
    {
        foreach ( [ true , false ] as $autoPublish )
        {
            $data = (array) new MediaCatalogue([ MediaCatalogue::AUTO_PUBLISH => $autoPublish ])->jsonSerialize();

            $this->assertSame( $autoPublish , $data[ MediaCatalogue::AUTO_PUBLISH ] );
            $this->assertSame( $autoPublish , new Reflection()->hydrate( [ MediaCatalogue::AUTO_PUBLISH => $autoPublish ] , MediaCatalogue::class )->autoPublish );
        }
    }

    /**
     * The constructor copies the catalogue verbatim : a bare storage key, the sizes as given.
     */
    public function testConstructorCopiesTheCatalogue(): void
    {
        $catalogue = new MediaCatalogue
        ([
            'name'                     => 'posters' ,
            'alternateName'            => [ 'en' => 'Posters' , 'fr' => 'Affiches' ] ,
            MediaCatalogue::MIME_TYPES => [ 'image/*' ] ,
            MediaCatalogue::MAX_BYTES  => 20971520 ,
            MediaCatalogue::STORAGE    => 'archive' ,
            MediaCatalogue::PUBLIC     => true ,
            MediaCatalogue::TRASH_DAYS => 30 ,
            MediaCatalogue::ORDER      => 2 ,
            MediaCatalogue::CAN        => [ 'upload' => true , 'manage' => false ] ,
        ]);

        $this->assertSame( 'posters'                                  , $catalogue->name );
        $this->assertSame( [ 'en' => 'Posters' , 'fr' => 'Affiches' ] , $catalogue->alternateName );
        $this->assertSame( [ 'image/*' ]                              , $catalogue->mimeTypes );
        $this->assertSame( 20971520                                   , $catalogue->maxBytes );
        $this->assertSame( 'archive'                                  , $catalogue->storage );
        $this->assertTrue( $catalogue->public );
        $this->assertSame( 30                                         , $catalogue->trashDays );
        $this->assertSame( 2                                          , $catalogue->order );
        $this->assertSame( [ 'upload' => true , 'manage' => false ]   , $catalogue->can );
    }

    /**
     * @throws ReflectionException
     */
    public function testStorageAndSizesViaReflectionAreHydrated(): void
    {
        $catalogue = new Reflection()->hydrate
        (
            [
                'name'                  => 'posters' ,
                MediaCatalogue::STORAGE => [ 'name' => 'archive' , MediaStorage::DRIVER => 'disk' ] ,
                MediaCatalogue::SIZES   =>
                [
                    [ 'name' => 'thumb'  , MediaSize::WIDTH => 160 , MediaSize::HEIGHT => 160 , MediaSize::FIT => 'cover' ] ,
                    [ 'name' => 'medium' , MediaSize::WIDTH => 640 ] ,
                ],
            ],
            MediaCatalogue::class
        );

        $this->assertInstanceOf( MediaStorage::class , $catalogue->storage );
        $this->assertSame( 'disk' , $catalogue->storage->driver );

        $this->assertCount( 2 , $catalogue->sizes );
        $this->assertInstanceOf( MediaSize::class , $catalogue->sizes[ 0 ] );
        $this->assertSame( 'thumb'  , $catalogue->sizes[ 0 ]->name );
        $this->assertSame( 'cover'  , $catalogue->sizes[ 0 ]->fit );
        $this->assertSame( 640      , $catalogue->sizes[ 1 ]->width );
    }

    /**
     * @throws ReflectionException
     */
    public function testBareStorageKeyViaReflectionStaysRaw(): void
    {
        $catalogue = new Reflection()->hydrate
        (
            [ 'name' => 'posters' , MediaCatalogue::STORAGE => 'archive' ] ,
            MediaCatalogue::class
        );

        $this->assertSame( 'archive' , $catalogue->storage );
    }

    /**
     * 🔑 The write surface keeps its statements through the round trip : a verb with no body, the descriptor of a
     * field.
     */
    public function testWritesKeepTheirStatements(): void
    {
        $writes =
        [
            'patch'  =>
            [
                'alternateName'            => [ Write::TYPE => 'i18n' , Write::ERASABLE => true ] ,
                MediaCatalogue::TRASH_DAYS => [ Write::TYPE => 'int' ] ,
            ],
            'delete' => [] ,
        ];

        $data = (array) new MediaCatalogue([ MediaCatalogue::WRITES => $writes ])->jsonSerialize();

        $this->assertSame( $writes , $data[ MediaCatalogue::WRITES ] );
        $this->assertSame( [] , $data[ MediaCatalogue::WRITES ][ 'delete' ] );
    }

    /**
     * The security goes through whole : an empty list, a null and a false are said, not dropped.
     *
     * @throws ReflectionException
     */
    public function testSecurityIsServedWhole(): void
    {
        $open   = [ 'external' => [ 'link' , 'code' , 'closed' ] , 'maxExpires' => 15   , 'notifyManagers' => true  ];
        $closed = [ 'external' => []                             , 'maxExpires' => null , 'notifyManagers' => false ];

        foreach ( [ $open , $closed ] as $security )
        {
            $data = (array) new MediaCatalogue([ MediaCatalogue::SECURITY => $security ])->jsonSerialize();

            $this->assertSame( $security , $data[ MediaCatalogue::SECURITY ] );
            $this->assertSame( $security , new Reflection()->hydrate( [ MediaCatalogue::SECURITY => $security ] , MediaCatalogue::class )->security );
        }
    }

    /**
     * What is made on the spot is hydrated, and an empty list is served, not dropped.
     *
     * @throws ReflectionException
     */
    public function testCapturesAreHydratedAndAnEmptyListIsServed(): void
    {
        $captures = [ [ 'additionalType' => 'voice' , MediaCapture::MAX_DURATION => 300 ] , [ 'additionalType' => 'photo' ] ];

        $catalogue = new Reflection()->hydrate( [ MediaCatalogue::CAPTURES => $captures ] , MediaCatalogue::class );

        $this->assertCount( 2 , $catalogue->captures );
        $this->assertInstanceOf( MediaCapture::class , $catalogue->captures[ 0 ] );
        $this->assertSame( 'voice' , $catalogue->captures[ 0 ]->additionalType );
        $this->assertSame( 300     , $catalogue->captures[ 0 ]->maxDuration );
        $this->assertSame( 'photo' , $catalogue->captures[ 1 ]->additionalType );
        $this->assertNull( $catalogue->captures[ 1 ]->maxDuration ?? null );

        $data = (array) new MediaCatalogue([ MediaCatalogue::CAPTURES => [] ])->jsonSerialize();

        $this->assertSame( [] , $data[ MediaCatalogue::CAPTURES ] );
    }

    /**
     * The conversions are hydrated, and an empty list is served, not dropped.
     *
     * @throws ReflectionException
     */
    public function testConversionsAreHydratedAndAnEmptyListIsServed(): void
    {
        $conversions =
        [
            [ MediaConversion::FROM => 'image/png'  , MediaConversion::TO => 'image/webp' , MediaConversion::LOSSLESS => true ] ,
            [ MediaConversion::FROM => 'image/jpeg' , MediaConversion::TO => 'image/webp' , MediaConversion::QUALITY  => 90   ] ,
        ];

        $catalogue = new Reflection()->hydrate( [ MediaCatalogue::CONVERSIONS => $conversions ] , MediaCatalogue::class );

        $this->assertCount( 2 , $catalogue->conversions );
        $this->assertInstanceOf( MediaConversion::class , $catalogue->conversions[ 0 ] );
        $this->assertSame( 'image/png'  , $catalogue->conversions[ 0 ]->from );
        $this->assertTrue( $catalogue->conversions[ 0 ]->lossless );
        $this->assertSame( 'image/webp' , $catalogue->conversions[ 1 ]->to );
        $this->assertSame( 90           , $catalogue->conversions[ 1 ]->quality );

        $data = (array) new MediaCatalogue([ MediaCatalogue::CONVERSIONS => [] ])->jsonSerialize();

        $this->assertSame( [] , $data[ MediaCatalogue::CONVERSIONS ] );
    }

    /**
     * The sites are served in their order, and an empty list is served, not dropped : it says that none is taken.
     *
     * @throws ReflectionException
     */
    public function testEmbedsAreServedEvenWhenThereIsNone(): void
    {
        foreach ( [ [ 'vimeo' , 'youtube' ] , [] ] as $embeds )
        {
            $data = (array) new MediaCatalogue([ MediaCatalogue::EMBEDS => $embeds ])->jsonSerialize();

            $this->assertSame( $embeds , $data[ MediaCatalogue::EMBEDS ] );
            $this->assertSame( $embeds , new Reflection()->hydrate( [ MediaCatalogue::EMBEDS => $embeds ] , MediaCatalogue::class )->embeds );
        }
    }

    public function testJsonSerializeExposesTypeAndRules(): void
    {
        $data = new MediaCatalogue
        ([
            'name'                      => 'posters' ,
            MediaCatalogue::DUPLICATES  => 'reuse' ,
            MediaCatalogue::COPIES      => 'demand' ,
            MediaCatalogue::FORMATS     => [ 'webp' ] ,
            MediaCatalogue::QUALITY     => 80 ,
            MediaCatalogue::MEDIA_COUNT => 42 ,
            MediaCatalogue::USED_BYTES  => 1048576 ,
            MediaCatalogue::UNADMITTED_COUNT => 3 ,
            MediaCatalogue::TRASH_COUNT => 5 ,
            MediaCatalogue::TRASH_BYTES => 524288 ,
        ])->jsonSerialize();

        $this->assertSame( 'MediaCatalogue'            , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
        $this->assertSame( 'reuse'                     , $data[ MediaCatalogue::DUPLICATES ] );
        $this->assertSame( 'demand'                    , $data[ MediaCatalogue::COPIES ] );
        $this->assertSame( [ 'webp' ]                  , $data[ MediaCatalogue::FORMATS ] );
        $this->assertSame( 80                          , $data[ MediaCatalogue::QUALITY ] );
        $this->assertSame( 42                          , $data[ MediaCatalogue::MEDIA_COUNT ] );
        $this->assertSame( 1048576                     , $data[ MediaCatalogue::USED_BYTES ] );
        $this->assertSame( 3                           , $data[ MediaCatalogue::UNADMITTED_COUNT ] );
        $this->assertSame( 5                           , $data[ MediaCatalogue::TRASH_COUNT ] );
        $this->assertSame( 524288                      , $data[ MediaCatalogue::TRASH_BYTES ] );
    }
}
