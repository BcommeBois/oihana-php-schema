<?php

namespace tests\xyz\oihana\schema\constants\traits\medias ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaUsageTrait;
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaStorage;

class MediaUsageTraitTest extends TestCase
{
    public function testConstantsValues(): void
    {
        $host = new class { use MediaUsageTrait; };

        $this->assertSame( 'mediaCount' , $host::MEDIA_COUNT );
        $this->assertSame( 'trashBytes' , $host::TRASH_BYTES );
        $this->assertSame( 'trashCount' , $host::TRASH_COUNT );
        $this->assertSame( 'usedBytes'  , $host::USED_BYTES );
    }

    public function testConstantsReachedThroughTheMediaClassesAndOihana(): void
    {
        $this->assertSame( 'trashCount' , MediaCatalogue::TRASH_COUNT );
        $this->assertSame( 'trashCount' , MediaStorage::TRASH_COUNT );
        $this->assertSame( 'trashBytes' , Oihana::TRASH_BYTES );
        $this->assertSame( 'mediaCount' , Oihana::MEDIA_COUNT );
    }
}
