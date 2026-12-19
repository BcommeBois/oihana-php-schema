<?php

namespace tests\xyz\oihana\schema\medias\traits ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\medias\traits\HasMediaUsage;

class HasMediaUsageTest extends TestCase
{
    public function testPropertiesAreUnsetByDefault(): void
    {
        $host = new class { use HasMediaUsage; };

        $this->assertNull( $host->mediaCount ?? null );
        $this->assertNull( $host->trashBytes ?? null );
        $this->assertNull( $host->trashCount ?? null );
        $this->assertNull( $host->usedBytes  ?? null );
    }

    public function testPropertiesHoldTheMeasures(): void
    {
        $host = new class { use HasMediaUsage; };

        $host->mediaCount = 7 ;
        $host->trashCount = 3 ;
        $host->usedBytes  = 31457280 ;
        $host->trashBytes = 9437184 ;

        $this->assertSame( 7        , $host->mediaCount );
        $this->assertSame( 3        , $host->trashCount );
        $this->assertSame( 31457280 , $host->usedBytes );
        $this->assertSame( 9437184  , $host->trashBytes );
    }
}
