<?php

namespace tests\xyz\oihana\schema\enumerations ;

use PHPUnit\Framework\TestCase;

use org\schema\enumerations\StatusEnumeration;

use xyz\oihana\schema\enumerations\LegalDocumentStatus;

class LegalDocumentStatusTest extends TestCase
{
    public function testIsStatusEnumeration(): void
    {
        $this->assertInstanceOf( StatusEnumeration::class , new LegalDocumentStatus() );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz/LegalDocumentStatus#Cancelled' , LegalDocumentStatus::CANCELLED );
        $this->assertSame( 'https://schema.oihana.xyz/LegalDocumentStatus#Draft'     , LegalDocumentStatus::DRAFT     );
        $this->assertSame( 'https://schema.oihana.xyz/LegalDocumentStatus#Published' , LegalDocumentStatus::PUBLISHED );
        $this->assertSame( 'https://schema.oihana.xyz/LegalDocumentStatus#Replaced'  , LegalDocumentStatus::REPLACED  );
        $this->assertSame( 'https://schema.oihana.xyz/LegalDocumentStatus#Retired'   , LegalDocumentStatus::RETIRED   );
    }

    public function testIncludes(): void
    {
        $this->assertTrue ( LegalDocumentStatus::includes( LegalDocumentStatus::DRAFT ) );
        $this->assertFalse( LegalDocumentStatus::includes( 'unknown' ) );
    }
}
