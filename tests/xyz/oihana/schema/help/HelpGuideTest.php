<?php

namespace tests\xyz\oihana\schema\help ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\creativeWork\DigitalDocument;

use xyz\oihana\schema\auth\Role;
use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\business\UserProfile;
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
                HelpGuide::BUTTONS     => [ 'basket.add' , 'basket.quote' ] ,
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
        $this->assertSame( 'from-basket-to-quote'            , $guide->name          );
        $this->assertSame( $title                            , $guide->alternateName );
        $this->assertSame( [ 'basket.add' , 'basket.quote' ] , $guide->buttons       );
        $this->assertSame( '#22C55E'                         , $guide->color         );
        $this->assertSame( '4242'                            , $guide->modifiedBy    );
        $this->assertSame( [ 'en' ]                          , $guide->outdated      );
        $this->assertSame( [ 'basket' , 'quotes' ]           , $guide->places        );
        $this->assertSame( 2                                 , $guide->position      );
        $this->assertSame( HelpGuideStatus::PUBLISHED        , $guide->status        );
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
     * 🔑 Read back from a base, who it is for finds its class. A record, which names them by their keys, is kept as it is.
     *
     * @throws ReflectionException
     */
    public function testWhoItIsForIsHydratedOrKeptByKey(): void
    {
        $guide = new Reflection()->hydrate
        (
            [
                HelpGuide::PROFILES   => [ [ Schema::_KEY => '4101' , Schema::NAME => 'Seller' , UserProfile::COLOR => '#2E7D32' ] ] ,
                HelpGuide::RESTRICTED => true ,
                HelpGuide::ROLES      => [ [ Schema::NAME => 'editor' ] ] ,
                HelpGuide::USERS      => [ [ Schema::_KEY => '4242' , Schema::GIVEN_NAME => 'Nadia' ] ] ,
            ] ,
            HelpGuide::class
        );

        $this->assertInstanceOf( HelpGuide::class , $guide );
        $this->assertTrue( $guide->restricted );

        $this->assertCount( 1 , $guide->profiles );
        $this->assertInstanceOf( UserProfile::class , $guide->profiles[ 0 ] );
        $this->assertSame( '4101'    , $guide->profiles[ 0 ]->_key  );
        $this->assertSame( 'Seller'  , $guide->profiles[ 0 ]->name  );
        $this->assertSame( '#2E7D32' , $guide->profiles[ 0 ]->color );

        $this->assertCount( 1 , $guide->roles );
        $this->assertInstanceOf( Role::class , $guide->roles[ 0 ] );
        $this->assertSame( 'editor' , $guide->roles[ 0 ]->name );

        $this->assertCount( 1 , $guide->users );
        $this->assertInstanceOf( User::class , $guide->users[ 0 ] );
        $this->assertSame( '4242'  , $guide->users[ 0 ]->_key      );
        $this->assertSame( 'Nadia' , $guide->users[ 0 ]->givenName );

        $record = new Reflection()->hydrate( [ HelpGuide::PROFILES => [ '4101' ] , HelpGuide::ROLES => [ '70007' ] , HelpGuide::USERS => [ '4242' ] ] , HelpGuide::class ) ;

        $this->assertInstanceOf( HelpGuide::class , $record );
        $this->assertSame( [ '4101' ]  , $record->profiles );
        $this->assertSame( [ '70007' ] , $record->roles    );
        $this->assertSame( [ '4242' ]  , $record->users    );
    }

    /**
     * 🔑 The draft, the state, the buttons, the last change and who reads it are not for every reader : what was not read is absent,
     * never null.
     */
    public function testWhatWasNotReadIsAbsentOfTheJson(): void
    {
        $json = (string) json_encode( new HelpGuide( [ Schema::NAME => 'from-basket-to-quote' ] ) ) ;

        $absent =
        [
            HelpGuide::BUTTONS      ,
            HelpGuide::COLOR        ,
            HelpGuide::DRAFT        ,
            HelpGuide::ICON         ,
            HelpGuide::MATCH        ,
            HelpGuide::MEDIAS       ,
            HelpGuide::MODIFIED_BY  ,
            HelpGuide::OUTDATED     ,
            HelpGuide::PENDING      ,
            HelpGuide::PROFILES     ,
            HelpGuide::PUBLISHED_BY ,
            HelpGuide::RESTRICTED   ,
            HelpGuide::ROLES        ,
            HelpGuide::STATUS       ,
            HelpGuide::USERS        ,
        ];

        foreach ( $absent as $property )
        {
            $this->assertStringNotContainsString( '"' . $property . '"' , $json );
        }
    }
}
