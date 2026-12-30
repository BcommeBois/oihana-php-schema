<?php

namespace tests\xyz\oihana\schema\thesaurus ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\thesaurus\HelpSubjectTerm;
use xyz\oihana\schema\thesaurus\ThesaurusTerm;

class HelpSubjectTermTest extends TestCase
{
    public function testIsAThesaurusTerm(): void
    {
        $this->assertInstanceOf( ThesaurusTerm::class , new HelpSubjectTerm() );
        $this->assertSame( Oihana::SCHEMA , HelpSubjectTerm::CONTEXT );
    }

    public function testItsConstantIsReadThroughOihanaAlike(): void
    {
        $this->assertSame( 'position' , HelpSubjectTerm::POSITION );
        $this->assertSame( 'position' , Oihana::POSITION          );
    }

    /**
     * @throws ReflectionException
     */
    public function testItHasAPlaceAmongTheOthers(): void
    {
        $title   = [ 'en' => 'Selling' , 'fr' => 'Vendre' ] ;
        $subject = new Reflection()->hydrate
        (
            [
                HelpSubjectTerm::COLOR    => '#22C55E' ,
                HelpSubjectTerm::POSITION => 1 ,
                Schema::ALTERNATE_NAME    => $title ,
                Schema::NAME              => 'selling' ,
            ] ,
            HelpSubjectTerm::class
        );

        $this->assertInstanceOf( HelpSubjectTerm::class , $subject );
        $this->assertSame( 1         , $subject->position      );
        $this->assertSame( '#22C55E' , $subject->color         );
        $this->assertSame( $title    , $subject->alternateName );
        $this->assertSame( 'selling' , $subject->name          );
    }

    /**
     * Read without its place, a subject does not tell it has none.
     */
    public function testAPlaceThatWasNotReadIsAbsentOfTheJson(): void
    {
        $json = (string) json_encode( new HelpSubjectTerm( [ Schema::NAME => 'selling' ] ) ) ;

        $this->assertStringNotContainsString( '"' . HelpSubjectTerm::POSITION . '"' , $json );
    }
}
