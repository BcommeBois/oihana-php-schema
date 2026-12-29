<?php

namespace tests\xyz\oihana\schema\auth ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Thing;

use xyz\oihana\schema\auth\KnownDevice;
use xyz\oihana\schema\constants\http\DeviceType;
use xyz\oihana\schema\constants\Oihana;

class KnownDeviceTest extends TestCase
{
    public function testDefaults(): void
    {
        $device = new KnownDevice();

        $this->assertNull( $device->browser    ?? null );
        $this->assertNull( $device->deviceType ?? null );
        $this->assertNull( $device->expiresAt  ?? null );
        $this->assertNull( $device->os         ?? null );
        $this->assertNull( $device->userId     ?? null );
    }

    public function testIsThing(): void
    {
        $this->assertInstanceOf( Thing::class , new KnownDevice() );
        $this->assertSame( Oihana::SCHEMA , KnownDevice::CONTEXT );
    }

    public function testTraitConstants(): void
    {
        $this->assertSame( 'browser'    , KnownDevice::BROWSER     );
        $this->assertSame( 'deviceType' , KnownDevice::DEVICE_TYPE );
        $this->assertSame( 'expiresAt'  , KnownDevice::EXPIRES_AT  );
        $this->assertSame( 'os'         , KnownDevice::OS          );
        $this->assertSame( 'userId'     , KnownDevice::USER_ID     );
    }

    /**
     * The dates of a device are those of every Thing, and what was not recognized stays null.
     *
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $device = new Reflection()->hydrate
        (
            [
                KnownDevice::USER_ID     => '4242' ,
                KnownDevice::BROWSER     => 'Firefox' ,
                KnownDevice::OS          => null ,
                KnownDevice::DEVICE_TYPE => DeviceType::DESKTOP ,
                KnownDevice::EXPIRES_AT  => '2027-12-29T14:05:00Z' ,
                Schema::CREATED          => '2026-12-01T08:00:00Z' ,
                Schema::MODIFIED         => '2026-12-29T14:05:00Z' ,
            ] ,
            KnownDevice::class
        );

        $this->assertInstanceOf( KnownDevice::class , $device );
        $this->assertSame( '4242'                 , $device->userId     );
        $this->assertSame( 'Firefox'              , $device->browser    );
        $this->assertNull( $device->os );
        $this->assertSame( DeviceType::DESKTOP    , $device->deviceType );
        $this->assertSame( '2027-12-29T14:05:00Z' , $device->expiresAt  );
        $this->assertSame( '2026-12-01T08:00:00Z' , $device->created    );
        $this->assertSame( '2026-12-29T14:05:00Z' , $device->modified   );
    }
}
