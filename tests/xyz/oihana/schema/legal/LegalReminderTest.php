<?php

namespace tests\xyz\oihana\schema\legal ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\actions\InformAction;
use org\schema\constants\Schema;

use xyz\oihana\schema\constants\LegalReminderStatus;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\legal\LegalDocumentVersion;
use xyz\oihana\schema\legal\LegalReminder;

class LegalReminderTest extends TestCase
{
    public function testItInformsSomebody(): void
    {
        $this->assertInstanceOf( InformAction::class , new LegalReminder() );
        $this->assertSame( Oihana::SCHEMA , LegalReminder::CONTEXT );
    }

    /**
     * As it is stored : who asked for it, when, what became of it, and the keys of the versions that waited.
     *
     * @throws ReflectionException
     */
    public function testTheKeysOfARecordAreKept(): void
    {
        $record =
        [
            Schema::ACTION_STATUS => LegalReminderStatus::SENT ,
            Schema::AGENT         => '4200' ,
            Schema::START_TIME    => '2030-03-24T09:30:00Z' ,
            LegalReminder::OBJECT => [ 'personal-data-2' , 'security-rules-1' ] ,
        ];

        $reminder = new Reflection()->hydrate( $record , LegalReminder::class );

        $this->assertInstanceOf( LegalReminder::class , $reminder );

        foreach ( $record as $property => $value )
        {
            $this->assertSame( $value , $reminder->{ $property } , $property );
        }
    }

    /**
     * Read with its versions, each of them finds its class.
     *
     * @throws ReflectionException
     */
    public function testEveryVersionIsHydrated(): void
    {
        $versions = [ [ Schema::VERSION => 2 ] , [ Schema::VERSION => 1 ] ] ;
        $reminder = new Reflection()->hydrate( [ LegalReminder::OBJECT => $versions ] , LegalReminder::class );

        $this->assertInstanceOf( LegalReminder::class , $reminder );
        $this->assertIsArray( $reminder->object );
        $this->assertContainsOnlyInstancesOf( LegalDocumentVersion::class , $reminder->object );
        $this->assertSame( [ 2 , 1 ] , array_column( $reminder->object , Schema::VERSION ) );
    }

    public function testWhatWasNotReadIsAbsentOfTheJson(): void
    {
        $json = (string) json_encode( new LegalReminder( [ Schema::AGENT => '4200' ] ) ) ;

        $this->assertStringContainsString( '"agent":"4200"' , $json );
        $this->assertStringNotContainsString( '"' . LegalReminder::OBJECT . '"' , $json );
    }
}
