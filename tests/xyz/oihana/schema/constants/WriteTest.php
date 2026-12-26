<?php

namespace tests\xyz\oihana\schema\constants ;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\constants\Write;

class WriteTest extends TestCase
{
    /**
     * Map of every constant name exposed by Write to its expected string value.
     */
    private const array EXPECTED =
    [
        'DEFAULT'  => 'default'  ,
        'ERASABLE' => 'erasable' ,
        'PROPERTY' => 'property' ,
        'REQUIRED' => 'required' ,
        'TYPE'     => 'type'     ,
    ];

    public function testConstantsValues(): void
    {
        foreach ( self::EXPECTED as $name => $value )
        {
            $this->assertSame( $value , constant( Write::class . "::$name" ) , "Write::$name must equal '$value'" );
        }
    }

    public function testNoOtherConstant(): void
    {
        $this->assertEqualsCanonicalizing( array_values( self::EXPECTED ) , array_values( Write::getAll() ) );
    }
}
