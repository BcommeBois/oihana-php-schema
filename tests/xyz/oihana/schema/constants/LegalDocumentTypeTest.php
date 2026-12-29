<?php

namespace tests\xyz\oihana\schema\constants ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\constants\LegalDocumentType;

class LegalDocumentTypeTest extends TestCase
{
    public function testTheValues(): void
    {
        $this->assertSame
        (
            [
                'COOKIES'  => 'cookies'  ,
                'PRIVACY'  => 'privacy'  ,
                'SECURITY' => 'security' ,
                'TERMS'    => 'terms'    ,
            ] ,
            LegalDocumentType::getAll()
        );
    }

    public function testAnotherValueIsNotOne(): void
    {
        $this->assertTrue ( LegalDocumentType::includes( LegalDocumentType::COOKIES ) );
        $this->assertFalse( LegalDocumentType::includes( 'unknown' ) );
    }
}
