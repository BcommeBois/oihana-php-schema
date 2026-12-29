<?php

namespace tests\xyz\oihana\schema\legal ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\Action;
use org\schema\constants\Schema;

use xyz\oihana\schema\constants\LegalAgreementType;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\legal\LegalAgreement;
use xyz\oihana\schema\legal\LegalDocument;
use xyz\oihana\schema\legal\LegalDocumentVersion;

class LegalAgreementTest extends TestCase
{
    public function testIsAnAction(): void
    {
        $this->assertInstanceOf( Action::class , new LegalAgreement() );
        $this->assertSame( Oihana::SCHEMA , LegalAgreement::CONTEXT );
    }

    /**
     * As it is stored : who, when, what, and to which version. Everything is named by its key.
     *
     * @throws ReflectionException
     */
    public function testTheKeysOfARecordAreKept(): void
    {
        $record =
        [
            Schema::ADDITIONAL_TYPE     => LegalAgreementType::READ ,
            Schema::AGENT               => '4242' ,
            Schema::INSTRUMENT          => 'example-app' ,
            Schema::START_TIME          => '2030-03-17T08:12:00Z' ,
            LegalAgreement::DOCUMENT    => 'personal-data' ,
            LegalAgreement::IN_LANGUAGE => 'en' ,
            LegalAgreement::OBJECT      => 'personal-data-2' ,
            LegalAgreement::SHA256      => hash( 'sha256' , 'personal-data' ) ,
            LegalAgreement::VERSION     => 2 ,
        ];

        $agreement = new Reflection()->hydrate( $record , LegalAgreement::class );

        $this->assertInstanceOf( LegalAgreement::class , $agreement );

        foreach ( $record as $property => $value )
        {
            $this->assertSame( $value , $agreement->{ $property } , $property );
        }
    }

    /**
     * Read with its text and its version, both find their class.
     *
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $agreement = new Reflection()->hydrate
        (
            [
                LegalAgreement::DOCUMENT => [ Schema::NAME    => 'personal-data' ] ,
                LegalAgreement::OBJECT   => [ Schema::VERSION => 2 ] ,
            ] ,
            LegalAgreement::class
        );

        $this->assertInstanceOf( LegalAgreement::class       , $agreement           );
        $this->assertInstanceOf( LegalDocument::class        , $agreement->document );
        $this->assertInstanceOf( LegalDocumentVersion::class , $agreement->object   );
        $this->assertSame( 'personal-data' , $agreement->document->name  );
        $this->assertSame( 2               , $agreement->object->version );
    }

    public function testWhatWasNotReadIsAbsentOfTheJson(): void
    {
        $json   = (string) json_encode( new LegalAgreement( [ Schema::AGENT => '4242' ] ) ) ;
        $absent =
        [
            LegalAgreement::DOCUMENT    ,
            LegalAgreement::IN_LANGUAGE ,
            LegalAgreement::OBJECT      ,
            LegalAgreement::SHA256      ,
            LegalAgreement::VERSION     ,
        ];

        $this->assertStringContainsString( '"agent":"4242"' , $json );

        foreach ( $absent as $property )
        {
            $this->assertStringNotContainsString( '"' . $property . '"' , $json );
        }
    }
}
