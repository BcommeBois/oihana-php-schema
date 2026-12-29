<?php

namespace tests\xyz\oihana\schema\legal ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;

use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\constants\LegalAgreementType;
use xyz\oihana\schema\constants\LegalReminderStatus;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\legal\LegalAgreement;
use xyz\oihana\schema\legal\LegalRecipient;
use xyz\oihana\schema\legal\LegalReminder;

class LegalRecipientTest extends TestCase
{
    public function testIsAnAccount(): void
    {
        $this->assertInstanceOf( User::class , new LegalRecipient() );
        $this->assertSame( Oihana::SCHEMA , LegalRecipient::CONTEXT );
    }

    /**
     * Who they are, and where they are with the text : their answer and their reminder find their class.
     *
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $recipient = new Reflection()->hydrate
        (
            [
                Schema::GIVEN_NAME         => 'Ada' ,
                LegalRecipient::ACTIVATED  => true ,
                LegalRecipient::AGREEMENT  => [ Schema::ADDITIONAL_TYPE => LegalAgreementType::READ ] ,
                LegalRecipient::PENDING    => true ,
                LegalRecipient::REMINDABLE => false ,
                LegalRecipient::REMINDER   => [ Schema::ACTION_STATUS => LegalReminderStatus::SENT ] ,
            ] ,
            LegalRecipient::class
        );

        $this->assertInstanceOf( LegalRecipient::class , $recipient            );
        $this->assertInstanceOf( LegalAgreement::class , $recipient->agreement );
        $this->assertInstanceOf( LegalReminder::class  , $recipient->reminder  );
        $this->assertSame( 'Ada'                     , $recipient->givenName                 );
        $this->assertSame( LegalAgreementType::READ  , $recipient->agreement->additionalType );
        $this->assertSame( LegalReminderStatus::SENT , $recipient->reminder->actionStatus    );
        $this->assertTrue ( $recipient->activated  );
        $this->assertTrue ( $recipient->pending    );
        $this->assertFalse( $recipient->remindable );
    }

    public function testWhatWasNotReadIsAbsentOfTheJson(): void
    {
        $json   = (string) json_encode( new LegalRecipient( [ Schema::GIVEN_NAME => 'Ada' ] ) ) ;
        $absent =
        [
            LegalRecipient::AGREEMENT  ,
            LegalRecipient::PENDING    ,
            LegalRecipient::REMINDABLE ,
            LegalRecipient::REMINDER   ,
        ];

        $this->assertStringContainsString( '"givenName":"Ada"' , $json );

        foreach ( $absent as $property )
        {
            $this->assertStringNotContainsString( '"' . $property . '"' , $json );
        }
    }
}
