<?php

namespace tests\xyz\oihana\schema\constants\traits ;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\help\HelpGuideMatchTrait;
use xyz\oihana\schema\constants\traits\help\HelpGuideRevisionTrait;
use xyz\oihana\schema\constants\traits\help\HelpGuideTrait;
use xyz\oihana\schema\constants\traits\help\HelpUnansweredSearchTrait;
use xyz\oihana\schema\help\HelpGuide;
use xyz\oihana\schema\help\HelpGuideMatch;
use xyz\oihana\schema\help\HelpGuideRevision;
use xyz\oihana\schema\help\HelpUnansweredSearch;

class HelpTraitTest extends TestCase
{
    /**
     * @return array<string,array{class-string,class-string}>
     */
    public static function traits(): array
    {
        return
        [
            'guide'    => [ HelpGuideTrait::class            , HelpGuide::class            ] ,
            'match'    => [ HelpGuideMatchTrait::class       , HelpGuideMatch::class       ] ,
            'revision' => [ HelpGuideRevisionTrait::class    , HelpGuideRevision::class    ] ,
            'search'   => [ HelpUnansweredSearchTrait::class , HelpUnansweredSearch::class ] ,
        ];
    }

    /**
     * 🔑 Each constant names a property its class declares, and is read through the class and through `Oihana` alike.
     *
     * @param class-string $trait
     * @param class-string $class
     */
    #[DataProvider( 'traits' )]
    public function testEveryConstantNamesAPropertyOfItsClass( string $trait , string $class ): void
    {
        $constants = new ReflectionClass( $trait )->getConstants() ;

        $this->assertNotEmpty( $constants );

        foreach ( $constants as $name => $property )
        {
            $this->assertTrue( property_exists( $class , $property ) , $class . '::$' . $property );
            $this->assertSame( strtoupper( (string) preg_replace( '/(?<!^)[A-Z]/' , '_$0' , $property ) ) , $name );
            $this->assertSame( $property , constant( $class . '::' . $name ) );
            $this->assertSame( $property , constant( Oihana::class . '::' . $name ) );
        }
    }

    /**
     * 🔑 And the other way round : a property the class declares itself, or through a trait of the library, has its
     * constant.
     *
     * @param class-string $trait
     * @param class-string $class
     */
    #[DataProvider( 'traits' )]
    public function testEveryPropertyOfTheClassHasItsConstant( string $trait , string $class ): void
    {
        $names = new ReflectionClass( $trait )->getConstants() ;

        foreach ( new ReflectionClass( $class )->getProperties() as $property )
        {
            if ( $property->isPublic() && $property->getDeclaringClass()->getName() === $class )
            {
                $this->assertContains( $property->getName() , $names , $class . '::$' . $property->getName() );
            }
        }
    }
}
