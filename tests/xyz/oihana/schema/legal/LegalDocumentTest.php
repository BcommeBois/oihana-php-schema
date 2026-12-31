<?php

namespace tests\xyz\oihana\schema\legal ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\DigitalDocument;

use xyz\oihana\schema\auth\Role;
use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\constants\LegalAgreementType;
use xyz\oihana\schema\constants\LegalDocumentType;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\enumerations\LegalDocumentStatus;
use xyz\oihana\schema\legal\LegalAgreement;
use xyz\oihana\schema\legal\LegalDocument;
use xyz\oihana\schema\legal\LegalDocumentVersion;

class LegalDocumentTest extends TestCase
{
    public function testIsADigitalDocument(): void
    {
        $this->assertInstanceOf( DigitalDocument::class , new LegalDocument() );
        $this->assertSame( Oihana::SCHEMA , LegalDocument::CONTEXT );
    }

    public function testTheTitleAndTheDescriptionAreToldByLanguage(): void
    {
        $title       = [ 'en' => 'Your data' , 'fr' => 'Vos données' ] ;
        $description = [ 'en' => 'What is kept' , 'fr' => 'Ce qui est gardé' ] ;

        $document = new LegalDocument
        ([
            Schema::NAME            => 'personal-data' ,
            Schema::ALTERNATE_NAME  => $title ,
            Schema::DESCRIPTION     => $description ,
            Schema::ADDITIONAL_TYPE => LegalDocumentType::PRIVACY ,
        ]);

        $this->assertSame( 'personal-data' , $document->name           );
        $this->assertSame( $title          , $document->alternateName  );
        $this->assertSame( $description    , $document->description    );
        $this->assertSame( 'privacy'       , $document->additionalType );
    }

    /**
     * Read back from a base, its versions and its roles find their class.
     *
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $document = new Reflection()->hydrate
        (
            [
                Schema::CREATIVE_WORK_STATUS    => LegalDocumentStatus::PUBLISHED ,
                LegalDocument::AGREEMENT_TYPE   => LegalAgreementType::READ ,
                LegalDocument::CURRENT_VERSION  => [ Schema::VERSION => 1 ] ,
                LegalDocument::DRAFT            => [ Schema::CREATIVE_WORK_STATUS => LegalDocumentStatus::DRAFT ] ,
                LegalDocument::RETIRED_AT       => null ,
                LegalDocument::RETIRED_BY       => null ,
                LegalDocument::ROLES            => [ [ Schema::NAME => 'editor' ] ] ,
                LegalDocument::UPCOMING_VERSION => [ Schema::VERSION => 2 ] ,
            ] ,
            LegalDocument::class
        );

        $this->assertInstanceOf( LegalDocument::class , $document );
        $this->assertSame( LegalDocumentStatus::PUBLISHED , $document->creativeWorkStatus );
        $this->assertSame( LegalAgreementType::READ       , $document->agreementType      );
        $this->assertNull( $document->retiredAt );
        $this->assertNull( $document->retiredBy );

        $this->assertInstanceOf( LegalDocumentVersion::class , $document->currentVersion  );
        $this->assertInstanceOf( LegalDocumentVersion::class , $document->draft           );
        $this->assertInstanceOf( LegalDocumentVersion::class , $document->upcomingVersion );
        $this->assertSame( 1 , $document->currentVersion->version  );
        $this->assertSame( 2 , $document->upcomingVersion->version );
        $this->assertSame( LegalDocumentStatus::DRAFT , $document->draft->creativeWorkStatus );

        $this->assertCount( 1 , $document->roles );
        $this->assertInstanceOf( Role::class , $document->roles[ 0 ] );
        $this->assertSame( 'editor' , $document->roles[ 0 ]->name );
    }

    /**
     * A record names its roles and its versions by their key.
     *
     * @throws ReflectionException
     */
    public function testTheKeysOfARecordAreKept(): void
    {
        $document = new Reflection()->hydrate
        (
            [
                LegalDocument::CURRENT_VERSION => 'personal-data-1' ,
                LegalDocument::RETIRED_BY      => '4242' ,
                LegalDocument::ROLES           => [ '70007' ] ,
            ] ,
            LegalDocument::class
        );

        $this->assertInstanceOf( LegalDocument::class , $document );
        $this->assertSame( 'personal-data-1' , $document->currentVersion );
        $this->assertSame( '4242'            , $document->retiredBy      );
        $this->assertSame( [ '70007' ]       , $document->roles          );
    }

    /**
     * What the text is for the person who reads : their last answer finds its class.
     *
     * @throws ReflectionException
     */
    public function testItTellsWhatItIsForThePersonWhoReads(): void
    {
        $document = new Reflection()->hydrate
        (
            [
                LegalDocument::AGREEMENT => [ LegalAgreement::VERSION => 1 ] ,
                LegalDocument::BLOCKING  => false ,
                LegalDocument::PENDING   => true ,
            ] ,
            LegalDocument::class
        );

        $this->assertInstanceOf( LegalDocument::class  , $document            );
        $this->assertInstanceOf( LegalAgreement::class , $document->agreement );
        $this->assertSame( 1 , $document->agreement->version );
        $this->assertFalse( $document->blocking );
        $this->assertTrue( $document->pending );
    }

    /**
     * 🔑 Read back from a base, who it is for finds its class. A record, which names them by their keys, is kept as it is.
     *
     * @throws ReflectionException
     */
    public function testWhoItIsForIsHydratedOrKeptByKey(): void
    {
        $document = new Reflection()->hydrate
        (
            [
                LegalDocument::RESTRICTED => true ,
                LegalDocument::ROLES      => [ [ Schema::NAME => 'editor' ] ] ,
                LegalDocument::USERS      => [ [ Schema::_KEY => '4242' , Schema::GIVEN_NAME => 'Nadia' ] ] ,
            ] ,
            LegalDocument::class
        );

        $this->assertInstanceOf( LegalDocument::class , $document );
        $this->assertTrue( $document->restricted );

        $this->assertCount( 1 , $document->roles );
        $this->assertInstanceOf( Role::class , $document->roles[ 0 ] );
        $this->assertSame( 'editor' , $document->roles[ 0 ]->name );

        $this->assertCount( 1 , $document->users );
        $this->assertInstanceOf( User::class , $document->users[ 0 ] );
        $this->assertSame( '4242'  , $document->users[ 0 ]->_key      );
        $this->assertSame( 'Nadia' , $document->users[ 0 ]->givenName );

        $record = new Reflection()->hydrate( [ LegalDocument::ROLES => [ '70007' ] , LegalDocument::USERS => [ '4242' ] ] , LegalDocument::class ) ;

        $this->assertInstanceOf( LegalDocument::class , $record );
        $this->assertSame( [ '70007' ] , $record->roles );
        $this->assertSame( [ '4242' ]  , $record->users );
    }

    /**
     * 🔑 The draft and the version to come are not for every reader : what was not read is absent, never null. So is what the text
     * is for somebody, when it was read for nobody.
     */
    public function testWhatWasNotReadIsAbsentOfTheJson(): void
    {
        $json = (string) json_encode( new LegalDocument( [ Schema::NAME => 'personal-data' ] ) ) ;

        $absent =
        [
            LegalDocument::AGREEMENT        ,
            LegalDocument::BLOCKING         ,
            LegalDocument::COLOR            ,
            LegalDocument::DRAFT            ,
            LegalDocument::ICON             ,
            LegalDocument::PENDING          ,
            LegalDocument::RESTRICTED       ,
            LegalDocument::RETIRED_BY       ,
            LegalDocument::UPCOMING_VERSION ,
            LegalDocument::USERS            ,
        ];

        foreach ( $absent as $property )
        {
            $this->assertStringNotContainsString( '"' . $property . '"' , $json );
        }
    }
}
