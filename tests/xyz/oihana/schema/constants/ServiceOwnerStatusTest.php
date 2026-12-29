<?php

namespace tests\xyz\oihana\schema\constants ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\constants\ServiceOwnerStatus;
use xyz\oihana\schema\constants\UserStatus;

class ServiceOwnerStatusTest extends TestCase
{
    public function testTheValues(): void
    {
        $this->assertSame
        (
            [
                'ACTIVE'   => 'active'   ,
                'DELETED'  => 'deleted'  ,
                'DISABLED' => 'disabled' ,
            ] ,
            ServiceOwnerStatus::getAll()
        );
    }

    public function testAnotherValueIsNotOne(): void
    {
        $this->assertTrue ( ServiceOwnerStatus::includes( ServiceOwnerStatus::DELETED ) );
        $this->assertFalse( ServiceOwnerStatus::includes( 'unknown' ) );
    }

    /**
     * The states both lists name are written the same way, and a removed account is not a state an account may keep.
     */
    public function testItSpeaksLikeTheStatusOfAUser(): void
    {
        $this->assertSame( UserStatus::ACTIVE   , ServiceOwnerStatus::ACTIVE   );
        $this->assertSame( UserStatus::DISABLED , ServiceOwnerStatus::DISABLED );

        $this->assertFalse( UserStatus::includes( ServiceOwnerStatus::DELETED ) );
    }
}
