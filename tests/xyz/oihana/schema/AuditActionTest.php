<?php

namespace tests\xyz\oihana\schema ;

use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\Action;
use org\schema\Person;
use org\schema\constants\Schema;

use PHPUnit\Framework\TestCase;

use xyz\oihana\schema\AuditAction;
use xyz\oihana\schema\constants\Oihana;

/**
 * An audited action : the request of a user, or the command of a server.
 */
final class AuditActionTest extends TestCase
{
    public function testIsAnActionOfTheOihanaContext(): void
    {
        $this->assertInstanceOf( Action::class , new AuditAction() ) ;
        $this->assertSame( Oihana::SCHEMA , AuditAction::CONTEXT ) ;
    }

    public function testACommandTellsWhoRanItAndTheErrorThatStoppedIt(): void
    {
        $action = new AuditAction
        ([
            Oihana::ACTOR         => [ Schema::NAME => 'deploy' ] ,
            Oihana::ERROR_MESSAGE => 'The database does not answer.' ,
            Oihana::EVENT         => 'files.import' ,
            Oihana::OUTCOME       => 'failure' ,
        ]) ;

        $this->assertSame( [ Schema::NAME => 'deploy' ]    , $action->actor        ) ;
        $this->assertSame( 'The database does not answer.' , $action->errorMessage ) ;

        $json = $action->jsonSerialize() ;

        $this->assertSame( [ Schema::NAME => 'deploy' ]    , $json[ Oihana::ACTOR         ] ) ;
        $this->assertSame( 'The database does not answer.' , $json[ Oihana::ERROR_MESSAGE ] ) ;
        $this->assertSame( 'files.import'                  , $json[ Oihana::EVENT         ] ) ;
        $this->assertSame( 'failure'                       , $json[ Oihana::OUTCOME       ] ) ;
    }

    public function testTheRequestOfAUserSaysNothingOfACommand(): void
    {
        $json = new AuditAction([ Schema::AGENT => '42' , Oihana::STATUS_CODE => 201 ])->jsonSerialize() ;

        $this->assertSame( '42' , $json[ Schema::AGENT ] ) ;
        $this->assertArrayNotHasKey( Oihana::ACTOR         , $json ) ;
        $this->assertArrayNotHasKey( Oihana::ERROR_MESSAGE , $json ) ;
    }

    /**
     * @throws ReflectionException
     */
    public function testReflectionReadsTheActorAsAPerson(): void
    {
        $action = new Reflection()->hydrate( [ Oihana::ACTOR => [ Schema::NAME => 'deploy' ] ] , AuditAction::class ) ;

        $this->assertInstanceOf( Person::class , $action->actor ) ;
        $this->assertSame( 'deploy' , $action->actor->name ) ;
    }
}
