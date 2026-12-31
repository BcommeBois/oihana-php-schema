<?php

namespace tests\xyz\oihana\schema\help ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\help\HelpUnansweredSearch;

class HelpUnansweredSearchTest extends TestCase
{
    public function testIsAThing(): void
    {
        $this->assertInstanceOf( Thing::class , new HelpUnansweredSearch() );
        $this->assertSame( Oihana::SCHEMA , HelpUnansweredSearch::CONTEXT );
    }

    /**
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $stored =
        [
            Schema::_KEY                        => 'a1b2c3'               ,
            HelpUnansweredSearch::COUNT         => 12                     ,
            HelpUnansweredSearch::EXPIRES_AT    => '2030-04-15T00:00:00Z' ,
            HelpUnansweredSearch::LAST_SEARCHED => '2030-01-14'           ,
            HelpUnansweredSearch::SEARCH        => 'refaire facture'      ,
        ] ;

        $search = new Reflection()->hydrate( $stored , HelpUnansweredSearch::class ) ;

        $this->assertInstanceOf( HelpUnansweredSearch::class , $search );

        foreach( $stored as $property => $value )
        {
            $this->assertSame( $value , $search->{ $property } );
        }

        $this->assertStringContainsString( '"count":12' , (string) json_encode( $search ) );
    }
}
