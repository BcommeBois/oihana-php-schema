<?php

namespace tests\xyz\oihana\schema\medias ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use org\schema\actions\CheckAction;
use org\schema\constants\Schema;

use xyz\oihana\schema\medias\MediaHistoryAction;

class MediaHistoryActionTest extends TestCase
{
    /**
     * A document as a library reads it from its database.
     */
    private const array RECORD =
    [
        Schema::_KEY                 => '100090' ,
        Schema::ADDITIONAL_TYPE      => 'room' ,
        Schema::OBJECT               => [ Schema::AT_TYPE => 'MediaStorage' , Schema::ID => 'archive' ] ,
        Schema::RESULT               => [ 'freeBytes' => 26843545600 , 'usedBytes' => 10737418240 ] ,
        Schema::START_TIME           => '2030-01-15T03:30:00Z' ,
        MediaHistoryAction::PURGE_AT => '2032-01-15T03:30:00Z' ,
    ] ;

    public function testIsACheckAction(): void
    {
        $this->assertInstanceOf( CheckAction::class , new MediaHistoryAction() );
    }

    public function testSchemaType(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz'                    , MediaHistoryAction::CONTEXT );
        $this->assertSame( 'https://schema.oihana.xyz/MediaHistoryAction' , MediaHistoryAction::getSchemaType() );
    }

    /**
     * 🔑 The constructor drops, in silence, a property the class does not declare.
     *
     * @throws ReflectionException
     */
    public function testKeepsTheWholeRecord(): void
    {
        $resource = new MediaHistoryAction( self::RECORD ) ;
        $data     = $resource->jsonSerialize() ;

        foreach ( self::RECORD as $property => $value )
        {
            $this->assertSame( $value , $resource->{ $property } , $property );
            $this->assertSame( $value , $data[ $property ]       , $property );
        }

        $this->assertSame( 'MediaHistoryAction' , $data[ Schema::AT_TYPE ] );
        $this->assertSame( 'https://schema.oihana.xyz' , $data[ Schema::AT_CONTEXT ] );
    }
}
