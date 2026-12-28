<?php

namespace tests\xyz\oihana\schema\constants\traits ;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaAttachmentTrait;
use xyz\oihana\schema\constants\traits\medias\MediaCaptureTrait;
use xyz\oihana\schema\constants\traits\medias\MediaCatalogueTrait;
use xyz\oihana\schema\constants\traits\medias\MediaConversionTrait;
use xyz\oihana\schema\constants\traits\medias\MediaDepositTrait;
use xyz\oihana\schema\constants\traits\medias\MediaFolderTrait;
use xyz\oihana\schema\constants\traits\medias\MediaHistoryActionTrait;
use xyz\oihana\schema\constants\traits\medias\MediaPlaceTrait;
use xyz\oihana\schema\constants\traits\medias\MediaPropertyTrait;
use xyz\oihana\schema\constants\traits\medias\MediaRecordTrait;
use xyz\oihana\schema\constants\traits\medias\MediaResourceTypeTrait;
use xyz\oihana\schema\constants\traits\medias\MediaShareEventTrait;
use xyz\oihana\schema\constants\traits\medias\MediaShareLinkTrait;
use xyz\oihana\schema\constants\traits\medias\MediaShareTermsTrait;
use xyz\oihana\schema\constants\traits\medias\MediaShareTrait;
use xyz\oihana\schema\constants\traits\medias\MediaSizeTrait;
use xyz\oihana\schema\constants\traits\medias\MediaStorageTrait;
use xyz\oihana\schema\medias\AudioObject;
use xyz\oihana\schema\medias\ImageObject;
use xyz\oihana\schema\medias\MediaAttachment;
use xyz\oihana\schema\medias\MediaCapture;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaConversion;
use xyz\oihana\schema\medias\MediaDeposit;
use xyz\oihana\schema\medias\MediaFolder;
use xyz\oihana\schema\medias\MediaHistoryAction;
use xyz\oihana\schema\medias\MediaObject;
use xyz\oihana\schema\medias\MediaProperty;
use xyz\oihana\schema\medias\MediaResourceType;
use xyz\oihana\schema\medias\MediaShare;
use xyz\oihana\schema\medias\MediaShareEvent;
use xyz\oihana\schema\medias\MediaShareLink;
use xyz\oihana\schema\medias\MediaSize;
use xyz\oihana\schema\medias\MediaStorage;
use xyz\oihana\schema\medias\VideoObject;

class MediasTraitTest extends TestCase
{
    /**
     * @return array<string,array{class-string,class-string}>
     */
    public static function traits(): array
    {
        return
        [
            'attachment'        => [ MediaAttachmentTrait::class    , MediaAttachment::class    ] ,
            'audio'             => [ MediaRecordTrait::class        , AudioObject::class        ] ,
            'capture'           => [ MediaCaptureTrait::class       , MediaCapture::class       ] ,
            'catalogue'         => [ MediaCatalogueTrait::class     , MediaCatalogue::class     ] ,
            'conversion'        => [ MediaConversionTrait::class    , MediaConversion::class    ] ,
            'deposit'           => [ MediaDepositTrait::class       , MediaDeposit::class       ] ,
            'folder'            => [ MediaFolderTrait::class        , MediaFolder::class        ] ,
            'history'           => [ MediaHistoryActionTrait::class , MediaHistoryAction::class ] ,
            'image'             => [ MediaRecordTrait::class        , ImageObject::class        ] ,
            'media'             => [ MediaRecordTrait::class        , MediaObject::class        ] ,
            'place'             => [ MediaPlaceTrait::class         , MediaObject::class        ] ,
            'property'          => [ MediaPropertyTrait::class      , MediaProperty::class      ] ,
            'resource type'     => [ MediaResourceTypeTrait::class  , MediaResourceType::class  ] ,
            'share'             => [ MediaShareTrait::class         , MediaShare::class         ] ,
            'share event'       => [ MediaShareEventTrait::class    , MediaShareEvent::class    ] ,
            'share link'        => [ MediaShareLinkTrait::class     , MediaShareLink::class     ] ,
            'terms of a link'   => [ MediaShareTermsTrait::class    , MediaShareLink::class     ] ,
            'terms of a share'  => [ MediaShareTermsTrait::class    , MediaShare::class         ] ,
            'size'              => [ MediaSizeTrait::class          , MediaSize::class          ] ,
            'storage'           => [ MediaStorageTrait::class       , MediaStorage::class       ] ,
            'video'             => [ MediaRecordTrait::class        , VideoObject::class        ] ,
        ];
    }

    /**
     * 🔑 Each constant names a property its class declares, and is read through the class and through `Oihana` alike.
     *
     * @param class-string $trait
     * @param class-string $class
     */
    #[DataProvider( 'traits' )]
    public function testEveryConstantNamesAPropertyOfItsClass( string $trait , string $class ): void
    {
        $constants = new ReflectionClass( $trait )->getConstants() ;

        $this->assertNotEmpty( $constants );

        foreach ( $constants as $name => $property )
        {
            $this->assertTrue( property_exists( $class , $property ) , $class . '::$' . $property );
            $this->assertSame( strtoupper( (string) preg_replace( '/(?<!^)[A-Z]/' , '_$0' , $property ) ) , $name );
            $this->assertSame( $property , constant( $class . '::' . $name ) );
            $this->assertSame( $property , constant( Oihana::class . '::' . $name ) );
        }
    }

    /**
     * 🔑 And the other way round : a property the class declares itself, or through a trait of the library, has its
     * constant.
     *
     * @param class-string $trait
     * @param class-string $class
     */
    #[DataProvider( 'traits' )]
    public function testEveryPropertyOfTheClassHasItsConstant( string $trait , string $class ): void
    {
        $names = new ReflectionClass( $class )->getConstants() ;

        foreach ( new ReflectionClass( $class )->getProperties() as $property )
        {
            if ( $property->isPublic() && $property->getDeclaringClass()->getName() === $class )
            {
                $this->assertContains( $property->getName() , $names , $class . '::$' . $property->getName() );
            }
        }
    }
}
