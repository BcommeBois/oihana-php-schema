<?php

namespace tests\xyz\oihana\schema\constants\traits ;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\legal\LegalAgreementTrait;
use xyz\oihana\schema\constants\traits\legal\LegalDocumentTrait;
use xyz\oihana\schema\constants\traits\legal\LegalDocumentVersionTrait;
use xyz\oihana\schema\constants\traits\legal\LegalRecipientTrait;
use xyz\oihana\schema\constants\traits\legal\LegalReminderTrait;
use xyz\oihana\schema\legal\LegalAgreement;
use xyz\oihana\schema\legal\LegalDocument;
use xyz\oihana\schema\legal\LegalDocumentVersion;
use xyz\oihana\schema\legal\LegalRecipient;
use xyz\oihana\schema\legal\LegalReminder;

class LegalTraitTest extends TestCase
{
    /**
     * @return array<string,array{class-string,class-string}>
     */
    public static function traits(): array
    {
        return
        [
            'agreement' => [ LegalAgreementTrait::class       , LegalAgreement::class       ] ,
            'document'  => [ LegalDocumentTrait::class        , LegalDocument::class        ] ,
            'recipient' => [ LegalRecipientTrait::class       , LegalRecipient::class       ] ,
            'reminder'  => [ LegalReminderTrait::class        , LegalReminder::class        ] ,
            'version'   => [ LegalDocumentVersionTrait::class , LegalDocumentVersion::class ] ,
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
        $names = new ReflectionClass( $class )->getConstants() ;

        foreach ( new ReflectionClass( $class )->getProperties() as $property )
        {
            if ( $property->isPublic() && $property->getDeclaringClass()->getName() === $class )
            {
                $this->assertContains( $property->getName() , $names , $class . '::$' . $property->getName() );
            }
        }
    }
}
