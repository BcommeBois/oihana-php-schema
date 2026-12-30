<?php

namespace tests\xyz\oihana\schema\help ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\StructuredValue;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\help\HelpGuide;
use xyz\oihana\schema\help\HelpGuideMatch;

class HelpGuideMatchTest extends TestCase
{
    public function testIsAStructuredValue(): void
    {
        $this->assertInstanceOf( StructuredValue::class , new HelpGuideMatch() );
        $this->assertSame( Oihana::SCHEMA , HelpGuideMatch::CONTEXT );
    }

    /**
     * A guide found by a search finds the class of its match, and the places of the words stay pairs of numbers.
     *
     * @throws ReflectionException
     */
    public function testHydrationFromAGuide(): void
    {
        $text  = '… permet d’imposer un prix ou d’offrir l’article …' ;
        $match = [ HelpGuideMatch::HEADING => '4. Ajustez un prix, si besoin' , HelpGuideMatch::MARKS => [ [ 22 , 26 ] ] , HelpGuideMatch::TEXT => $text ] ;
        $guide = new Reflection()->hydrate( [ HelpGuide::MATCH => $match ] , HelpGuide::class ) ;

        $this->assertInstanceOf( HelpGuide::class      , $guide        );
        $this->assertInstanceOf( HelpGuideMatch::class , $guide->match );
        $this->assertSame( '4. Ajustez un prix, si besoin' , $guide->match->heading );
        $this->assertSame( [ [ 22 , 26 ] ]                 , $guide->match->marks   );
        $this->assertSame( $text                           , $guide->match->text    );
        $this->assertSame( 'prix'                          , mb_substr( $text , 22 , 26 - 22 ) );
    }

    /**
     * 🔑 Words found before the first step, or elsewhere than in the content : `null` is an answer, and it is written.
     *
     * @throws ReflectionException
     */
    public function testNullIsWritten(): void
    {
        $match = (string) json_encode( new HelpGuideMatch( [ HelpGuideMatch::HEADING => null , HelpGuideMatch::MARKS => [] ] ) ) ;

        $this->assertStringContainsString( '"heading":null' , $match );
        $this->assertStringContainsString( '"marks":[]'     , $match );

        $guide = new Reflection()->hydrate( [ HelpGuide::MATCH => null ] , HelpGuide::class ) ;

        $this->assertStringContainsString( '"match":null' , (string) json_encode( $guide ) );
    }
}
