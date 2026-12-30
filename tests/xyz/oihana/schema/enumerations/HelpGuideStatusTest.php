<?php

namespace tests\xyz\oihana\schema\enumerations ;

use PHPUnit\Framework\TestCase;

use org\schema\enumerations\StatusEnumeration;

use xyz\oihana\schema\enumerations\HelpGuideStatus;

class HelpGuideStatusTest extends TestCase
{
    public function testIsStatusEnumeration(): void
    {
        $this->assertInstanceOf( StatusEnumeration::class , new HelpGuideStatus() );
    }

    public function testConstants(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz/HelpGuideStatus#Draft'       , HelpGuideStatus::DRAFT       );
        $this->assertSame( 'https://schema.oihana.xyz/HelpGuideStatus#Published'   , HelpGuideStatus::PUBLISHED   );
        $this->assertSame( 'https://schema.oihana.xyz/HelpGuideStatus#Unpublished' , HelpGuideStatus::UNPUBLISHED );
    }

    public function testIncludes(): void
    {
        $this->assertTrue ( HelpGuideStatus::includes( HelpGuideStatus::UNPUBLISHED ) );
        $this->assertFalse( HelpGuideStatus::includes( 'unknown' ) );
    }
}
