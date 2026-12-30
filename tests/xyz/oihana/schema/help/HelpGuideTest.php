<?php

namespace tests\xyz\oihana\schema\help ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\DigitalDocument;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\enumerations\HelpGuideStatus;
use xyz\oihana\schema\help\HelpGuide;
use xyz\oihana\schema\help\HelpGuideRevision;
use xyz\oihana\schema\medias\ImageObject;
use xyz\oihana\schema\thesaurus\HelpSubjectTerm;

class HelpGuideTest extends TestCase
{
    public function testIsADigitalDocument(): void
    {
        $this->assertInstanceOf( DigitalDocument::class , new HelpGuide() );
        $this->assertSame( Oihana::SCHEMA , HelpGuide::CONTEXT );
    }

    /**
     * Read back from a base, its subject, its icon and its draft find their class.
     *
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $title = [ 'en' => 'From the basket to the quote' , 'fr' => 'Du panier au devis' ] ;

        $guide = new Reflection()->hydrate
        (
            [
                HelpGuide::ABOUT       => [ Schema::NAME => 'selling' , HelpSubjectTerm::POSITION => 1 ] ,
                HelpGuide::COLOR       => '#22C55E' ,
                HelpGuide::DRAFT       => [ Schema::ALTERNATE_NAME => [ 'fr' => 'Faire un devis' ] ] ,
                HelpGuide::ICON        => [ Schema::NAME => 'basket.svg' ] ,
                HelpGuide::MODIFIED_BY => '4242' ,
                HelpGuide::OUTDATED    => [ 'en' ] ,
                HelpGuide::PENDING     => true ,
                HelpGuide::PLACES      => [ 'basket' , 'quotes' ] ,
                HelpGuide::STATUS      => HelpGuideStatus::PUBLISHED ,
                Schema::ALTERNATE_NAME => $title ,
                Schema::NAME           => 'from-basket-to-quote' ,
                Schema::POSITION       => 2 ,
            ] ,
            HelpGuide::class
        );

        $this->assertInstanceOf( HelpGuide::class , $guide );
        $this->assertSame( 'from-basket-to-quote'     , $guide->name          );
        $this->assertSame( $title                     , $guide->alternateName );
        $this->assertSame( '#22C55E'                  , $guide->color         );
        $this->assertSame( '4242'                     , $guide->modifiedBy    );
        $this->assertSame( [ 'en' ]                   , $guide->outdated      );
        $this->assertSame( [ 'basket' , 'quotes' ]    , $guide->places        );
        $this->assertSame( 2                          , $guide->position      );
        $this->assertSame( HelpGuideStatus::PUBLISHED , $guide->status        );
        $this->assertTrue( $guide->pending );

        $this->assertInstanceOf( HelpSubjectTerm::class , $guide->about );
        $this->assertSame( 'selling' , $guide->about->name     );
        $this->assertSame( 1         , $guide->about->position );

        $this->assertInstanceOf( HelpGuideRevision::class , $guide->draft );
        $this->assertSame( [ 'fr' => 'Faire un devis' ] , $guide->draft->alternateName );

        $this->assertInstanceOf( ImageObject::class , $guide->icon );
        $this->assertSame( 'basket.svg' , $guide->icon->name );
    }

    /**
     * A record names its subject by its key.
     *
     * @throws ReflectionException
     */
    public function testTheKeyOfTheSubjectIsKept(): void
    {
        $guide = new Reflection()->hydrate( [ HelpGuide::ABOUT => '70007' ] , HelpGuide::class ) ;

        $this->assertInstanceOf( HelpGuide::class , $guide );
        $this->assertSame( '70007' , $guide->about );
    }

    /**
     * 🔑 Read back from a base, the words of each language are still there, those of its draft too.
     *
     * @throws ReflectionException
     */
    public function testTheKeywordsOfEachLanguageAreKept(): void
    {
        $online = [ 'en' => [ 'offer' ] , 'fr' => [ 'offre' , 'proposition' ] ] ;
        $draft  = [ 'fr' => [ 'offre' ] ] ;

        $guide = new Reflection()->hydrate
        (
            [
                HelpGuide::DRAFT    => [ HelpGuideRevision::KEYWORDS => $draft ] ,
                HelpGuide::KEYWORDS => $online ,
            ] ,
            HelpGuide::class
        );

        $this->assertInstanceOf( HelpGuide::class         , $guide        );
        $this->assertInstanceOf( HelpGuideRevision::class , $guide->draft );
        $this->assertSame( $online , $guide->keywords        );
        $this->assertSame( $draft  , $guide->draft->keywords );
    }

    /**
     * The media of its content are of any class : what was read of them stays as it is, those of its draft too.
     *
     * @throws ReflectionException
     */
    public function testTheMediasOfTheContentAreKeptAsTheyWereRead(): void
    {
        $online = [ [ Schema::_KEY => '100042' , Schema::CONTENT_URL => 'https://api.example.org/help/from-basket-to-quote/medias/100042' ] ] ;
        $draft  = [ ...$online , [ Schema::_KEY => '100043' , Schema::ENCODING_FORMAT => 'image/webp' ] ] ;

        $guide = new Reflection()->hydrate
        (
            [
                HelpGuide::DRAFT  => [ HelpGuideRevision::MEDIAS => $draft ] ,
                HelpGuide::MEDIAS => $online ,
            ] ,
            HelpGuide::class
        );

        $this->assertInstanceOf( HelpGuide::class         , $guide        );
        $this->assertInstanceOf( HelpGuideRevision::class , $guide->draft );
        $this->assertSame( $online , $guide->medias        );
        $this->assertSame( $draft  , $guide->draft->medias );

        $image = new ImageObject( [ Schema::NAME => 'basket.webp' ] ) ;

        $this->assertSame( [ $image ] , new HelpGuide( [ HelpGuide::MEDIAS => [ $image ] ] )->medias );
    }

    /**
     * 🔑 The draft, the state and the last change are not for every reader : what was not read is absent, never null.
     */
    public function testWhatWasNotReadIsAbsentOfTheJson(): void
    {
        $json = (string) json_encode( new HelpGuide( [ Schema::NAME => 'from-basket-to-quote' ] ) ) ;

        $absent =
        [
            HelpGuide::COLOR        ,
            HelpGuide::DRAFT        ,
            HelpGuide::ICON         ,
            HelpGuide::MATCH        ,
            HelpGuide::MEDIAS       ,
            HelpGuide::MODIFIED_BY  ,
            HelpGuide::OUTDATED     ,
            HelpGuide::PENDING      ,
            HelpGuide::PUBLISHED_BY ,
            HelpGuide::STATUS       ,
        ];

        foreach ( $absent as $property )
        {
            $this->assertStringNotContainsString( '"' . $property . '"' , $json );
        }
    }
}
