<?php

namespace tests\xyz\oihana\schema\constants ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\constants\LegalStrategy;

class LegalStrategyTest extends TestCase
{
    public function testTheValues(): void
    {
        $this->assertSame
        (
            [
                'AVAILABLE' => 'available' ,
                'DEADLINE'  => 'deadline'  ,
                'IMMEDIATE' => 'immediate' ,
                'REMINDER'  => 'reminder'  ,
            ] ,
            LegalStrategy::getAll()
        );
    }

    public function testAnotherValueIsNotOne(): void
    {
        $this->assertTrue ( LegalStrategy::includes( LegalStrategy::AVAILABLE ) );
        $this->assertFalse( LegalStrategy::includes( 'unknown' ) );
    }
}
