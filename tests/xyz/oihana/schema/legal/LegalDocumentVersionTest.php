<?php

namespace tests\xyz\oihana\schema\legal ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\DigitalDocument;

use xyz\oihana\schema\constants\LegalStrategy;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\enumerations\LegalDocumentStatus;
use xyz\oihana\schema\legal\LegalDocumentVersion;

class LegalDocumentVersionTest extends TestCase
{
    public function testIsADigitalDocument(): void
    {
        $this->assertInstanceOf( DigitalDocument::class , new LegalDocumentVersion() );
        $this->assertSame( Oihana::SCHEMA , LegalDocumentVersion::CONTEXT );
    }

    /**
     * 🔑 What a version says is kept by language, whatever the languages, and read back as it was written.
     *
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $headline = [ 'en' => 'Your data' , 'es' => 'Sus datos' , 'fr' => 'Vos données' ] ;
        $text     = [ 'en' => '## Kept' , 'es' => '## Guardado' , 'fr' => '## Gardé' ] ;
        $summary  = [ 'en' => 'Shorter periods' , 'es' => 'Plazos más cortos' , 'fr' => 'Des durées plus courtes' ] ;

        $version = new Reflection()->hydrate
        (
            [
                Schema::IS_PART_OF                       => 'personal-data' ,
                Schema::VERSION                          => 2 ,
                Schema::CREATIVE_WORK_STATUS             => LegalDocumentStatus::CANCELLED ,
                Schema::IN_LANGUAGE                      => [ 'en' , 'es' , 'fr' ] ,
                Schema::HEADLINE                         => $headline ,
                Schema::TEXT                             => $text ,
                Schema::AUTHOR                           => '4242' ,
                Schema::DATE_PUBLISHED                   => '2030-03-03T09:00:00Z' ,
                LegalDocumentVersion::CANCELLED_AT       => '2030-03-18T10:00:00Z' ,
                LegalDocumentVersion::CANCELLED_BY       => '4343' ,
                LegalDocumentVersion::CANCELLED_REASON   => 'A period is wrong' ,
                LegalDocumentVersion::CHANGE_SUMMARY     => $summary ,
                LegalDocumentVersion::DEADLINE           => '2030-04-01T00:00:00Z' ,
                LegalDocumentVersion::FULL_READ_REQUIRED => true ,
                LegalDocumentVersion::PUBLISHED_BY       => '4343' ,
                LegalDocumentVersion::REVIEW_REQUIRED    => true ,
                LegalDocumentVersion::SHA256             => 'a3f1' ,
                LegalDocumentVersion::STRATEGY           => LegalStrategy::DEADLINE ,
                LegalDocumentVersion::VALID_FROM         => '2030-03-16T00:00:00Z' ,
                LegalDocumentVersion::VALID_THROUGH      => '2030-03-18T10:00:00Z' ,
            ] ,
            LegalDocumentVersion::class
        );

        $this->assertInstanceOf( LegalDocumentVersion::class , $version );
        $this->assertSame( 'personal-data'                , $version->isPartOf           );
        $this->assertSame( 2                              , $version->version            );
        $this->assertSame( LegalDocumentStatus::CANCELLED , $version->creativeWorkStatus );
        $this->assertSame( [ 'en' , 'es' , 'fr' ]         , $version->inLanguage         );
        $this->assertSame( $headline                      , $version->headline           );
        $this->assertSame( $text                          , $version->text               );
        $this->assertSame( '4242'                         , $version->author             );
        $this->assertSame( '2030-03-03T09:00:00Z'         , $version->datePublished      );
        $this->assertSame( '2030-03-18T10:00:00Z'         , $version->cancelledAt        );
        $this->assertSame( '4343'                         , $version->cancelledBy        );
        $this->assertSame( 'A period is wrong'            , $version->cancelledReason    );
        $this->assertSame( $summary                       , $version->changeSummary      );
        $this->assertSame( '2030-04-01T00:00:00Z'         , $version->deadline           );
        $this->assertSame( '4343'                         , $version->publishedBy        );
        $this->assertTrue( $version->fullReadRequired );
        $this->assertTrue( $version->reviewRequired );
        $this->assertSame( 'a3f1'                         , $version->sha256             );
        $this->assertSame( 'deadline'                     , $version->strategy           );
        $this->assertSame( '2030-03-16T00:00:00Z'         , $version->validFrom          );
        $this->assertSame( '2030-03-18T10:00:00Z'         , $version->validThrough       );
    }

    /**
     * 🔑 Its author and what cancelled it are not for every reader : what was not read is absent, never null.
     */
    public function testWhatWasNotReadIsAbsentOfTheJson(): void
    {
        $json = (string) json_encode( new LegalDocumentVersion( [ Schema::VERSION => 1 ] ) ) ;

        foreach ( [ Schema::AUTHOR , LegalDocumentVersion::PUBLISHED_BY , LegalDocumentVersion::CANCELLED_REASON ] as $property )
        {
            $this->assertStringNotContainsString( '"' . $property . '"' , $json );
        }
    }
}
