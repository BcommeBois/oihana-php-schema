<?php

namespace xyz\oihana\schema\auth;

use oihana\reflect\attributes\HydrateAs;

use xyz\oihana\schema\constants\traits\auth\SessionTrait;

use org\schema\Thing;

use xyz\oihana\schema\constants\Oihana;

/**
 * Represents a user session stored in ArangoDB.
 *
 * Sessions track active connections (IP, user-agent, device) and are created
 * at PKCE login, validated on each authenticated request, and revoked at logout.
 *
 * Thing provides: name, description, identifier, active, owner, url, created, modified.
 *
 * Constants can be referenced directly: Session::USER_ID, Session::TOKEN_HASH, etc.
 *
 * @package oihana\schema\auth
 * @author  Marc Alcaraz
 */
class Session extends Thing
{
    use SessionTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    // ------- Properties

    /**
     * The Zitadel OIDC client that emitted the access token (`azp` claim).
     * Discriminates sessions when the same user logs in from several apps
     * sharing the same Zitadel project (e.g. API /login vs external NextJS).
     * @var string|null
     */
    public string|null $clientId ;

    /**
     * Whether this is the current session (set dynamically, not stored).
     * @var bool|null
     */
    public bool|null $current ;

    /**
     * The session expiration date (ISO 8601).
     * @var string|null
     */
    public string|null $expiresAt ;

    /**
     * The client IP address (canonicalized).
     * @var string|null
     */
    public string|null $ip ;

    /**
     * Free-form metadata for this session.
     * @var object|array|null
     */
    public object|array|null $metadata ;

    /**
     * Whether the session was opened from a device its user had never used : see {@see KnownDevice} for what a device is.
     *
     * Told once, when the session is created. The first sign-in of a user is not one from a new device. Null when nothing was
     * told : the devices are not remembered, or the session is older.
     *
     * @var bool|null
     * @since 1.6.0
     */
    public bool|null $newDevice ;

    /**
     * The date when this session was revoked (ISO 8601).
     * @var string|null
     */
    public string|null $revokedAt ;

    /**
     * Why this session was revoked.
     *
     * Free-form string; recommended values: `'user_disabled'` (admin flipped
     * `user.status` to `disabled`), `'admin_revoked'` (manual revoke by an
     * admin), `'logout'` (explicit user logout). `null` means the session
     * was not revoked, or was revoked for an unspecified reason (legacy
     * data before this field was introduced).
     *
     * @var string|null
     */
    public string|null $revocationReason ;

    /**
     * The SHA-256 hash of the access token.
     * @var string|null
     */
    public string|null $tokenHash ;

    /**
     * The user who owns this session, when it is read with it : who they are, to show their name beside the session.
     *
     * Read from {@see self::$userId}, never stored. Null when the session no longer tells whose it is, or when the
     * account is gone.
     *
     * @var User|array|null
     * @since 1.6.0
     */
    #[HydrateAs( User::class )]
    public User|array|null $user ;

    /**
     * The browser/client User-Agent string.
     * @var string|null
     */
    public string|null $userAgent ;

    /**
     * The ArangoDB _key of the user who owns this session.
     * @var string|null
     */
    public string|null $userId ;
}
