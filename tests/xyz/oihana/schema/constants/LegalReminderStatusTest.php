<?php

namespace tests\xyz\oihana\schema\constants ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\constants\LegalReminderStatus;

class LegalReminderStatusTest extends TestCase
{
    public function testTheValues(): void
    {
        $this->assertSame
        (
            [
                'FAILED'  => 'failed'  ,
                'PENDING' => 'pending' ,
                'SENT'    => 'sent'    ,
            ] ,
            LegalReminderStatus::getAll()
        );
    }

    public function testAnotherValueIsNotOne(): void
    {
        $this->assertTrue ( LegalReminderStatus::includes( LegalReminderStatus::SENT ) );
        $this->assertFalse( LegalReminderStatus::includes( 'unknown' ) );
    }
}
