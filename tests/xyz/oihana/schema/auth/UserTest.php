<?php

namespace tests\xyz\oihana\schema\auth ;

use PHPUnit\Framework\TestCase;
use ReflectionException;

use oihana\reflect\Reflection;

use org\schema\constants\Schema;
use org\schema\OpeningHoursSpecification;
use org\schema\Person;

use xyz\oihana\schema\auth\Permission;
use xyz\oihana\schema\auth\Role;
use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\business\BusinessIdentity;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\UserStatus;

class UserTest extends TestCase
{
    public function testDefaults(): void
    {
        $user = new User();

        $this->assertNull( $user->accountImage       ?? null );
        $this->assertNull( $user->accountImageHidden ?? null );
        $this->assertNull( $user->activated         ?? null );
        $this->assertNull( $user->appMetadata       ?? null );
        $this->assertNull( $user->applications      ?? null );
        $this->assertNull( $user->blockedFor        ?? null );
        $this->assertNull( $user->color             ?? null );
        $this->assertNull( $user->devices           ?? null );
        $this->assertNull( $user->firstLoginAt      ?? null );
        $this->assertNull( $user->identities        ?? null );
        $this->assertNull( $user->inheritedPermissions ?? null );
        $this->assertNull( $user->lastLogin         ?? null );
        $this->assertNull( $user->loginsCount       ?? null );
        $this->assertNull( $user->maxLevel          ?? null );
        $this->assertNull( $user->metadata          ?? null );
        $this->assertNull( $user->pendingEmail              ?? null );
        $this->assertNull( $user->pendingEmailCodeExpiresAt ?? null );
        $this->assertNull( $user->pendingEmailCodeHash      ?? null );
        $this->assertNull( $user->pendingEmailSince         ?? null );
        $this->assertNull( $user->permissions       ?? null );
        $this->assertNull( $user->permissionsCount  ?? null );
        $this->assertNull( $user->protected         ?? null );
        $this->assertNull( $user->roles             ?? null );
        $this->assertNull( $user->rolesCount        ?? null );
        $this->assertNull( $user->signedUp          ?? null );
        $this->assertNull( $user->system            ?? null );
        $this->assertNull( $user->tokensInvalidBefore ?? null );
    }

    /**
     * A disabled account tells since when it is, an active one has no date, and one read without it says nothing of it.
     *
     * @throws ReflectionException
     */
    public function testTheDateTheAccountWasDisabled(): void
    {
        $user = new User
        ([
            User::DISABLED_AT => '2030-06-01T10:12:00Z' ,
            User::STATUS      => UserStatus::DISABLED   ,
        ]) ;

        $this->assertSame( '2030-06-01T10:12:00Z' , $user->disabledAt ) ;
        $this->assertSame( '2030-06-01T10:12:00Z' , $user->jsonSerialize()[ 'disabledAt' ] ?? null ) ;

        $active = new User([ User::DISABLED_AT => null , User::STATUS => UserStatus::ACTIVE ]) ;

        $this->assertNull( $active->disabledAt ) ;
        $this->assertArrayNotHasKey( 'disabledAt' , new User([ User::STATUS => UserStatus::ACTIVE ])->jsonSerialize() ) ;
    }

    /**
     * A disabled account tells from when it may be removed, one no removal is planned for has no date, and one read
     * without it says nothing of it.
     *
     * @throws ReflectionException
     */
    public function testTheDateTheAccountMayBeRemoved(): void
    {
        $user = new User([ User::DISABLED_AT => '2030-06-01T10:12:00Z' , User::PURGE_AT => '2031-06-01T10:12:00Z' ]) ;

        $this->assertSame( '2031-06-01T10:12:00Z' , $user->purgeAt ) ;
        $this->assertSame( '2031-06-01T10:12:00Z' , $user->jsonSerialize()[ 'purgeAt' ] ?? null ) ;

        $kept = new User([ User::PURGE_AT => null ])->jsonSerialize() ;

        $this->assertArrayHasKey( 'purgeAt' , $kept ) ;
        $this->assertNull( $kept[ 'purgeAt' ] ) ;

        $this->assertArrayNotHasKey( 'purgeAt' , new User([ User::STATUS => UserStatus::ACTIVE ])->jsonSerialize() ) ;
    }

    public function testIsPerson(): void
    {
        $this->assertInstanceOf( Person::class , new User() );
    }

    public function testContextConstant(): void
    {
        $this->assertSame( 'https://schema.oihana.xyz' , User::CONTEXT );
    }

    /**
     * The address and the choice go through the base and back, and an account that tells neither writes neither.
     *
     * @throws ReflectionException
     */
    public function testThePhotoOfTheIdentityProvider(): void
    {
        $user = new User([ User::ACCOUNT_IMAGE => 'https://id.example.com/avatars/12?v=3' , User::ACCOUNT_IMAGE_HIDDEN => true ]) ;

        $this->assertSame( 'https://id.example.com/avatars/12?v=3' , $user->accountImage );
        $this->assertTrue( $user->accountImageHidden );
        $this->assertNull( $user->image ?? null , 'the photo to show is another property' );

        $json = json_decode( (string) json_encode( $user ) , true ) ;

        $this->assertSame( 'https://id.example.com/avatars/12?v=3' , $json[ User::ACCOUNT_IMAGE ] ?? null );
        $this->assertTrue( $json[ User::ACCOUNT_IMAGE_HIDDEN ] ?? null );

        $silent = json_decode( (string) json_encode( new User() ) , true ) ;

        $this->assertArrayNotHasKey( User::ACCOUNT_IMAGE        , $silent );
        $this->assertArrayNotHasKey( User::ACCOUNT_IMAGE_HIDDEN , $silent );
    }

    /**
     * @throws ReflectionException
     */
    public function testHydration(): void
    {
        $user = new User
        ([
            'activated'                 => true ,
            'firstLoginAt'              => '2026-04-20T08:00:00Z' ,
            'lastLogin'                 => '2026-04-24T09:00:00Z' ,
            'loginsCount'               => 5 ,
            'maxLevel'                  => 50 ,
            'pendingEmail'              => '2026-01-01T00:00:00Z' ,
            'pendingEmailCodeExpiresAt' => '2026-01-01T00:30:00Z' ,
            'pendingEmailCodeHash'      => 'hashed-code-xyz' ,
            'pendingEmailSince'         => '2026-01-01T00:00:00Z' ,
            'signedUp'                  => '2026-01-01T00:00:00Z' ,
            'appMetadata'       => [ 'roles' => [ 'admin' ] ] ,
            'metadata'          => [ 'theme' => 'dark' ] ,
            'applications'      => [ 'app:1' , 'app:2' ] ,
            'blockedFor'        => [ 'api:legacy' ] ,
            'color'             => '#ff8800' ,
            'devices'           => [ 'device-uuid-a' ] ,
            'permissionsCount'  => 1 ,
            'protected'         => true ,
            'rolesCount'        => 2 ,
            'system'            => false ,
            'tokensInvalidBefore' => 1747200000 ,
        ]);

        $this->assertTrue ( $user->activated );
        $this->assertSame( '2026-04-20T08:00:00Z' , $user->firstLoginAt );
        $this->assertSame( '2026-04-24T09:00:00Z' , $user->lastLogin );
        $this->assertSame( 5 , $user->loginsCount );
        $this->assertSame( 50 , $user->maxLevel );
        $this->assertSame( '2026-01-01T00:00:00Z' , $user->pendingEmail );
        $this->assertSame( '2026-01-01T00:30:00Z' , $user->pendingEmailCodeExpiresAt );
        $this->assertSame( 'hashed-code-xyz'      , $user->pendingEmailCodeHash );
        $this->assertSame( '2026-01-01T00:00:00Z' , $user->pendingEmailSince );
        $this->assertSame( '2026-01-01T00:00:00Z' , $user->signedUp );
        $this->assertSame( [ 'roles' => [ 'admin' ] ] , $user->appMetadata );
        $this->assertSame( [ 'theme' => 'dark' ] , $user->metadata );
        $this->assertSame( [ 'app:1' , 'app:2' ] , $user->applications );
        $this->assertSame( [ 'api:legacy' ] , $user->blockedFor );
        $this->assertSame( '#ff8800' , $user->color );
        $this->assertSame( [ 'device-uuid-a' ] , $user->devices );
        $this->assertSame( 1 , $user->permissionsCount );
        $this->assertTrue( $user->protected );
        $this->assertSame( 2 , $user->rolesCount );
        $this->assertFalse( $user->system );
        $this->assertSame( 1747200000 , $user->tokensInvalidBefore );
    }

    /**
     * @throws ReflectionException
     */
    public function testTokensInvalidBeforeAcceptsString(): void
    {
        $user = new User([ 'tokensInvalidBefore' => '2026-05-14T12:00:00Z' ]);
        $this->assertSame( '2026-05-14T12:00:00Z' , $user->tokensInvalidBefore );
    }

    public function testPermissionsAndRolesAssignment(): void
    {
        $user = new User();

        $user->permissions = [ new Permission() ];
        $user->roles       = [ new Role() , new Role() ];

        $this->assertContainsOnlyInstancesOf( Permission::class , $user->permissions );
        $this->assertCount( 1 , $user->permissions );

        $this->assertContainsOnlyInstancesOf( Role::class , $user->roles );
        $this->assertCount( 2 , $user->roles );
    }

    /**
     * @throws ReflectionException
     */
    public function testBlockedForAcceptsString(): void
    {
        $user = new User([ 'blockedFor' => 'api:legacy' ]);
        $this->assertSame( 'api:legacy' , $user->blockedFor );
    }

    public function testIdentitiesAssignment(): void
    {
        $user = new User();

        $user->identities =
        [
            new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'Seller' ]) ]) ,
            new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'CustomerEmployee' ]) ]) ,
        ];

        $this->assertContainsOnlyInstancesOf( BusinessIdentity::class , $user->identities );
        $this->assertCount( 2 , $user->identities );
        $this->assertTrue( $user->identities[ 0 ]->isType( 'Seller' ) );
    }

    /**
     * @throws ReflectionException
     */
    public function testInheritedPermissionsStandApartFromTheOwnOnes(): void
    {
        $user = new Reflection()->hydrate
        (
            [
                Oihana::PERMISSIONS           => [ [ Oihana::SUBJECT => 'articles:update' ] ] ,
                Oihana::INHERITED_PERMISSIONS => [ [ Oihana::SUBJECT => 'articles:list' ] , [ Oihana::SUBJECT => 'articles:get' ] ] ,
            ] ,
            User::class
        ) ;

        $this->assertContainsOnlyInstancesOf( Permission::class , $user->inheritedPermissions );
        $this->assertSame( [ 'articles:list' , 'articles:get' ] , array_column( $user->inheritedPermissions , Oihana::SUBJECT ) );
        $this->assertSame( [ 'articles:update' ] , array_column( $user->permissions , Oihana::SUBJECT ) );
    }

    public function testIdentitiesBySubjectTypeFilters(): void
    {
        $user = new User();

        $seller  = new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'Seller' ]) ]);
        $contact = new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'CustomerEmployee' ]) ]);
        $seller2 = new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'Seller' ]) ]);

        $user->identities = [ $seller , $contact , $seller2 ];

        $sellers = $user->identitiesBySubjectType( 'Seller' );

        $this->assertCount( 2 , $sellers );
        $this->assertSame( $seller  , $sellers[ 0 ] );
        $this->assertSame( $seller2 , $sellers[ 1 ] );
    }

    public function testIdentitiesBySubjectTypeWithoutIdentities(): void
    {
        $user = new User();

        $this->assertSame( [] , $user->identitiesBySubjectType( 'Seller' ) );
    }

    public function testIdentitiesBySubjectTypeIgnoresNonBusinessIdentity(): void
    {
        $user = new User();

        $seller = new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'Seller' ]) ]);

        $user->identities = [ $seller , 'not-an-identity' , new Person() ];

        $sellers = $user->identitiesBySubjectType( 'Seller' );

        $this->assertCount( 1 , $sellers );
        $this->assertSame( $seller , $sellers[ 0 ] );
    }

    public function testFirstIdentityBySubjectTypeReturnsFirst(): void
    {
        $user = new User();

        $seller  = new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'Seller' ]) ]);
        $seller2 = new BusinessIdentity([ BusinessIdentity::SUBJECT => new Person([ 'additionalType' => 'Seller' ]) ]);

        $user->identities = [ $seller , $seller2 ];

        $this->assertSame( $seller , $user->firstIdentityBySubjectType( 'Seller' ) );
    }

    public function testFirstIdentityBySubjectTypeReturnsNull(): void
    {
        $user = new User();

        $this->assertNull( $user->firstIdentityBySubjectType( 'Seller' ) );
    }

    public function testHoursAvailableDefaultsToNull(): void
    {
        $this->assertNull( new User()->hoursAvailable ?? null );
    }

    /**
     * The ordinary rhythm and the closures are written the same way : a
     * specification stating days and hours is when meetings are taken, one stating
     * a range of dates and no hours is a week away.
     *
     * They belong to the account rather than to a business role : a person may hold
     * more than one role over time and still keeps one diary, and one set of hours.
     *
     * @throws ReflectionException
     */
    public function testItStatesTheHoursItTakesAppointmentsIn(): void
    {
        $user = new Reflection()->hydrate
        (
            [
                Schema::HOURS_AVAILABLE =>
                [
                    [ Schema::DAY_OF_WEEK => [ 'Monday' , 'Tuesday' ] , Schema::OPENS => '08:30' , Schema::CLOSES => '18:00' ] ,
                    [ Schema::VALID_FROM  => '2026-08-10' , Schema::VALID_THROUGH => '2026-08-21' ] ,
                ],
            ],
            User::class
        );

        $this->assertIsArray( $user->hoursAvailable );
        $this->assertCount( 2 , $user->hoursAvailable );
        $this->assertInstanceOf( OpeningHoursSpecification::class , $user->hoursAvailable[ 0 ] );
        $this->assertSame( '08:30' , $user->hoursAvailable[ 0 ]->opens );

        $holiday = $user->hoursAvailable[ 1 ] ;

        $this->assertSame( '2026-08-10' , $holiday->validFrom    );
        $this->assertSame( '2026-08-21' , $holiday->validThrough );
        $this->assertNull( $holiday->opens ?? null );
    }

    /**
     * Saying nothing is the safe reading : whoever offers a slot has nothing to
     * offer from, rather than the whole clock.
     */
    public function testSayingNothingIsNotAnOpening(): void
    {
        $this->assertNull( new User([ Schema::NAME => 'Jane Doe' ] )->hoursAvailable ?? null );
    }

}
