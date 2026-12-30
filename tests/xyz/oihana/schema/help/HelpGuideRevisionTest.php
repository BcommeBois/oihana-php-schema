<?php

namespace tests\xyz\oihana\schema\help ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\DigitalDocument;
use org\schema\Person;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\help\HelpGuideRevision;

class HelpGuideRevisionTest extends TestCase
{
    public function testIsADigitalDocument(): void
    {
        $this->assertInstanceOf( DigitalDocument::class , new HelpGuideRevision() );
        $this->assertSame( Oihana::SCHEMA , HelpGuideRevision::CONTEXT );
    }

    /**
     * Read back from a base, what it says stays told by language.
     *
     * @throws ReflectionException
     */
    public function testWhatItSaysIsToldByLanguage(): void
    {
        $title       = [ 'en' => 'From the basket to the quote' , 'fr' => 'Du panier au devis' ] ;
        $description = [ 'en' => 'Turn a basket into a quote'   , 'fr' => 'Transformer un panier en devis' ] ;
        $text        = [ 'en' => '## Open the basket'           , 'fr' => '## Ouvrez le panier' ] ;
        $keywords    = [ 'en' => [ 'offer' ]                    , 'fr' => [ 'offre' , 'proposition' ] ] ;

        $revision = new Reflection()->hydrate
        (
            [
                HelpGuideRevision::PUBLISHED_BY => '4242' ,
                Schema::ALTERNATE_NAME          => $title ,
                Schema::DATE_PUBLISHED          => '2030-03-16T08:12:00Z' ,
                Schema::DESCRIPTION             => $description ,
                Schema::IN_LANGUAGE             => [ 'fr' , 'en' ] ,
                Schema::IS_PART_OF              => 'from-basket-to-quote' ,
                Schema::KEYWORDS                => $keywords ,
                Schema::TEXT                    => $text ,
            ] ,
            HelpGuideRevision::class
        );

        $this->assertInstanceOf( HelpGuideRevision::class , $revision );
        $this->assertSame( $title                 , $revision->alternateName );
        $this->assertSame( $description           , $revision->description   );
        $this->assertSame( $text                  , $revision->text          );
        $this->assertSame( $keywords              , $revision->keywords      );
        $this->assertSame( [ 'fr' , 'en' ]        , $revision->inLanguage    );
        $this->assertSame( 'from-basket-to-quote' , $revision->isPartOf      );
        $this->assertSame( '2030-03-16T08:12:00Z' , $revision->datePublished );
        $this->assertSame( '4242'                 , $revision->publishedBy   );
    }

    public function testWhoPublishedItMayBeAPerson(): void
    {
        $person   = new Person( [ Schema::GIVEN_NAME => 'Marie' ] ) ;
        $revision = new HelpGuideRevision( [ HelpGuideRevision::PUBLISHED_BY => $person ] ) ;

        $this->assertSame( $person , $revision->publishedBy );
    }

    /**
     * A draft was published by nobody : the field is absent, never null.
     */
    public function testADraftDoesNotTellWhoPublishedIt(): void
    {
        $json = (string) json_encode( new HelpGuideRevision( [ Schema::AUTHOR => '4242' ] ) ) ;

        $this->assertStringNotContainsString( '"' . HelpGuideRevision::PUBLISHED_BY . '"' , $json );
    }
}
