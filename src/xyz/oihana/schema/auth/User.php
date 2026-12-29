<?php

namespace xyz\oihana\schema\auth;

use oihana\reflect\attributes\HydrateWith;

use org\schema\OpeningHoursSpecification;
use org\schema\Person;

use xyz\oihana\schema\auth\traits\HasProtectedResource;
use xyz\oihana\schema\business\BusinessIdentity;
use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\auth\UserTrait;
use xyz\oihana\schema\constants\UserStatus;

/**
 * Represents a User resource within an OAuth2 and RBAC (Role-Based Access Control) context.
 *
 * @package xyz\oihana\schema\auth
 * @since 1.0.2
 * @author Marc Alcaraz
 */
class User extends Person
{
    use HasProtectedResource ,
        UserTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * The address of the photo the identity provider holds for this account.
     *
     * A copy of the address, never of the photo : it is what {@see \org\schema\Thing::$image} may show when the
     * application holds no photo of its own for the person. Null when the provider holds none.
     *
     * @var string|null
     * @since 1.6.0
     */
    public string|null $accountImage ;

    /**
     * Whether the person wants the photo of {@see self::$accountImage} left aside.
     *
     * Without it, taking out the photo held by the application would bring back that of the identity provider : a
     * person could never be shown without a photo. Null and false say the same thing, the photo may be shown.
     *
     * @var bool|null
     * @since 1.6.0
     */
    public bool|null $accountImageHidden ;

    /**
     * Data that the user has read-only access to (e.g. roles, permissions, vip, etc)
     * @var array|object|null
     */
    public array|object|null $appMetadata ;

    /**
     * Whether the user has completed their first successful login.
     * Defaults to false on creation; set to true by CallbackController
     * on the first OIDC callback (password init or external IdP).
     * @var bool|null
     */
    public bool|null $activated ;

    /**
     * The authorized applications of this particular user.
     * @var array|null
     */
    public array|null $applications ;

    /**
     * The number of applications referencing this policy.
     * @var int|null
     */
    public int|null $applicationsCount ;

    /**
     * Indicates if the User is blocked for specific API, Applications, etc.
     * @var array|string|null
     */
    public array|null|string $blockedFor ;

    /**
     * The devices being used by this particular user.
     * This list is used to unlink the User, the refresh token will be revoked, forcing the user to re-login on the application.
     * @var array|null
     */
    public array|null $devices ;

    /**
     * The date the account was disabled (ISO 8601).
     *
     * It dates {@see self::$status}, which only says that the account is disabled : without it, nothing tells since when.
     * Null for an active account, a disabled one that is enabled again included.
     *
     * @see UserStatus::DISABLED
     * @var string|null
     * @since 1.6.0
     */
    public string|null $disabledAt ;

    /**
     * The timestamp of the first successful login (ISO 8601).
     * Immutable once set. Audit/analytics value only — do not use for
     * "last seen" checks (use vendor lastLogin instead).
     * @var string|null
     */
    public string|null $firstLoginAt ;

    /**
     * When this user is available for events or appointments.
     *
     * The weekly hours they take meetings in, and the periods they take none : a
     * specification stating a range of dates and no hours is a closure — a holiday,
     * a training week — and one stating days and hours is the ordinary rhythm.
     *
     * 🔑 **Silence is not an opening.** Whoever offers a slot needs a positive
     * statement of when it may be offered ; without one, three in the morning is
     * bookable. Saying nothing here means no slot can be proposed, which is the
     * safe reading rather than the permissive one.
     *
     * Reuses the name, the shape and the meaning
     * {@see \org\schema\Service::$hoursAvailable} already carries. schema.org
     * publishes the property on a contact point and on a service, never on a
     * person ; the term is borrowed rather than invented, because a person taking
     * appointments states exactly the same thing.
     *
     * @var null|array|OpeningHoursSpecification
     * @since 1.5.0
     */
    #[HydrateWith(OpeningHoursSpecification::class)]
    public null|array|OpeningHoursSpecification $hoursAvailable ;

    /**
     * The business identities this user is linked to (e.g. a seller, a
     * customer contact). Each entry ties the account to a business entity
     * without merging their data. Resolved from the account's identity
     * relationships; an account may hold more than one.
     *
     * Entries are `BusinessIdentity` instances once hydrated, but the raw
     * arrays a base read hands back survive the constructor untouched — so
     * consumers must check before they dereference, as
     * {@see User::identitiesBySubjectType()} does.
     *
     * @see BusinessIdentity
     * @var array<BusinessIdentity|array>|null
     */
    #[HydrateWith( BusinessIdentity::class ) ]
    public array|null $identities ;

    /**
     * The permissions this user receives through the inheritance of his roles
     * — a role every other role inherits from, for example — and that neither
     * his roles nor himself hold on their own : {@see User::$permissions} and
     * the permissions of {@see User::$roles} do not show them.
     *
     * Computed when the user is read, never stored. Null when the reader does
     * not tell them, empty when nothing is inherited.
     *
     * @var array<Permission>|null
     */
    #[HydrateWith( Permission::class ) ]
    public array|null $inheritedPermissions ;

    /**
     * The materialized status of the latest invitation associated with this
     * user. Used by the admin UI to filter and display lifecycle state
     * without querying the `invitations` collection. Maintained by the
     * controllers at every transition (create, resend, cancel, accept, expire).
     *
     * @see \xyz\oihana\schema\constants\InvitationStatus
     * @var string|null
     */
    public string|null $invitationStatus ;

    /**
     * Date of the latest login.
     * @var string|null
     */
    public string|null $lastLogin ;

    /**
     * The number of logins of the User.
     * @var int|null
     */
    public int|null $loginsCount ;

    /**
     * The maximum role level held by this user across all of their roles.
     * Materialized field used by the admin UI to enforce client-side
     * level-hierarchy hints (e.g. disable destructive actions on users
     * whose level is greater than or equal to the current actor's level).
     * The authoritative check is always performed server-side; this value
     * is provided for UX only.
     *
     * Defaults to 0 when the user has no role.
     *
     * @var int|null
     */
    public int|null $maxLevel ;

    /**
     * Data that the user has read/write access to (e.g. color_preference, blog_url, etc.)
     * @var array|object|null
     */
    public array|object|null $metadata ;

    /**
     * Email address pending verification (Zitadel-side).
     * Set when the user requested an email change; cleared once Zitadel
     * confirms verification (claim email_verified=true on next login or webhook).
     * The official `email` remains the previously verified address until then.
     * @var string|null
     */
    public string|null $pendingEmail ;

    /**
     * Expiration timestamp (ISO 8601) of the verification code sent to
     * `pendingEmail`. Used to refuse stale codes and to drive UI countdowns.
     * Cleared once the email change is verified or cancelled.
     * @var string|null
     */
    public string|null $pendingEmailCodeExpiresAt ;

    /**
     * Hash of the verification code sent to `pendingEmail`. The plaintext
     * code is never persisted; verification compares the user-supplied code
     * against this hash. Cleared once the email change is verified or cancelled.
     * @var string|null
     */
    public string|null $pendingEmailCodeHash ;

    /**
     * Timestamp (ISO 8601) when `pendingEmail` was requested.
     * Used by the UI to display "verification pending since …".
     * @var string|null
     */
    public string|null $pendingEmailSince ;

    /**
     * Define the permissions (scopes) that this particular User.
     * @var array<Permission>|null
     */
    #[HydrateWith( Permission::class ) ]
    public array|null $permissions ;

    /**
     * The number of permissions attached on this particular User.
     * @var int|null
     */
    public int|null $permissionsCount ;

    /**
     * The date from which a disabled account may be removed (ISO 8601).
     *
     * An application that keeps the disabled accounts for a time tells here when that time ends. The account is
     * removed the next time the application cleans up, not at this very moment.
     *
     * Computed when the user is read, never stored : it follows {@see self::$disabledAt} and the retention period of
     * the application. Null when no removal is planned, for an active account or a protected one for example.
     *
     * @var string|null
     * @since 1.6.0
     */
    public string|null $purgeAt ;

    /**
     * Define the roles (scopes) that this particular User.
     * @var array<Role>|null
     */
    #[HydrateWith( Role::class ) ]
    public array|null $roles ;

    /**
     * The number of roles attached on this particular User.
     * @var int|null
     */
    public int|null $rolesCount ;

    /**
     * Date of the signed-up of the User.
     * @var string|null
     */
    public string|null $signedUp ;

    /**
     * The lifecycle status of this user account, gating authentication.
     * Distinct from `activated` (which is the immutable record of the first
     * successful login). Defaults to `active` on creation, can be set to
     * `disabled` by an administrator to refuse further logins.
     *
     * @see UserStatus
     * @var string|null
     */
    public string|null $status ;

    /**
     * Epoch-seconds timestamp marking the cut-off below which any access
     * token issued for this user is considered invalid by the API.
     *
     * Stamped by the bulk session revocation flow (admin "revoke all"
     * or self-service "log me out everywhere"). Compared against the
     * JWT `iat` claim by the authentication middleware : a token whose
     * `iat < tokensInvalidBefore` is rejected with `401` and the
     * `tokens_revoked` reason, even if it is still cryptographically
     * valid.
     *
     * Stored as **epoch seconds (int)** rather than ISO 8601 so the
     * middleware comparison against the JWT `iat` claim is a direct
     * integer compare, with no parsing on every authenticated request.
     *
     * `null` means no revocation in effect — every cryptographically valid access token is accepted.
     *
     * @var int|null|string
     */
    public int|null|string $tokensInvalidBefore ;

    /**
     * Returns the first business identity whose subject carries the given type.
     *
     * @param string $type The subject type to filter on (compared against the
     * subject's Schema.org `additionalType`).
     *
     * @return BusinessIdentity|null The first matching identity, or `null`.
     */
    public function firstIdentityBySubjectType( string $type ) : ?BusinessIdentity
    {
        return $this->identitiesBySubjectType( $type )[ 0 ] ?? null ;
    }

    /**
     * Returns the business identities whose subject carries the given type.
     *
     * Entries that are not {@see BusinessIdentity} instances are ignored. The
     * result is reindexed and empty when the user holds no matching identity.
     *
     * @param string $type The subject type to filter on (compared against the
     * subject's Schema.org `additionalType`).
     *
     * @return array<BusinessIdentity> The matching identities, reindexed.
     */
    public function identitiesBySubjectType( string $type ) : array
    {
        return array_values( array_filter
        (
            $this->identities ?? [] ,
            fn( $identity ) => $identity instanceof BusinessIdentity && $identity->isType( $type )
        ) ) ;
    }
}