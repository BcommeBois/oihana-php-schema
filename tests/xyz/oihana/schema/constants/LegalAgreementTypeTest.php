<?php

namespace tests\xyz\oihana\schema\constants ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\constants\LegalAgreementType;

class LegalAgreementTypeTest extends TestCase
{
    public function testTheValues(): void
    {
        $this->assertSame
        (
            [
                'ACCEPT' => 'accept' ,
                'READ'   => 'read'   ,
            ] ,
            LegalAgreementType::getAll()
        );
    }

    public function testAnotherValueIsNotOne(): void
    {
        $this->assertTrue ( LegalAgreementType::includes( LegalAgreementType::ACCEPT ) );
        $this->assertFalse( LegalAgreementType::includes( 'unknown' ) );
    }
}
