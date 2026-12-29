# `xyz\oihana\schema\auth` — Authentication, identity & RBAC

The `xyz\oihana\schema\auth` namespace models everything Oihana applications need around **identity, sessions, OAuth2/OIDC clients and Role-Based Access Control** (RBAC). It is designed around an IdP-agnostic core (Zitadel, Auth0, Keycloak, …) and ships with Casbin-friendly helpers.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/auth.md).

---

## When to use it

Reach for this namespace when you need to:

- represent users, roles, permissions and policies for an admin UI or an API,
- describe OAuth2 client applications and the keyfiles issued for them,
- track sessions and revocations across providers,
- bridge to [Casbin](https://casbin.org/) via `toPolicy()` / `toCasbinPolicy()` helpers,
- expose a Service Account (machine identity) backed by a JWT private-key authentication flow (RFC 7523).

The `@context` of every entity in this namespace is `https://schema.oihana.xyz` to distinguish it from pure Schema.org payloads.

---

## Quick example

```php
use xyz\oihana\schema\auth\Application;
use xyz\oihana\schema\auth\Keyfile;
use xyz\oihana\schema\auth\User;
use xyz\oihana\schema\constants\Oihana;

$user = new User
([
    Oihana::NAME    => 'Alice' ,
    Oihana::EMAIL   => 'alice@example.com' ,
    Oihana::STATUS  => 'active' ,
    Oihana::ROLES   => [ 'admin' , 'auditor' ] ,
]);

$application = new Application
([
    Oihana::NAME      => 'Mobile companion' ,
    Oihana::CLIENT_ID => 'app-mobile-01' ,
    Oihana::OWNER     => $user ,
    Oihana::KEYFILE   => new Keyfile([ /* one-shot PRIVATE_KEY_JWT payload */ ]),
]);

echo json_encode( $application , JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
```

---

## Core classes

### Identity & lifecycle

| Class            | Role                                                                                                  |
|------------------|-------------------------------------------------------------------------------------------------------|
| `User`           | Authenticated user — extends `org\schema\Person`, adds activation, login counters, pending-email workflow, blocked-for scope, tokens-invalid-before cutoff, the date the account was disabled (`disabledAt`), the one from which it may be removed (`purgeAt`, computed when it is read), metadata, devices, the permissions it inherits through its roles (`inheritedPermissions`), the photo held by the identity provider (`accountImage`) and its **availability** (see below). |
| `Invitation`     | Extends Schema.org `InviteAction` — email invitation lifecycle (pending / accepted / cancelled / expired / revoked). |
| `PasswordReset`  | Extends Schema.org `UpdateAction` — password-reset workflow (token hash, redirect URL, sent timestamp, status). |
| `Session`        | Active connection record — IP, user-agent, token hash, expiration, revocation reason. `$user` holds the person it belongs to, when the session is read with them ; only their key, `$userId`, is stored. `$newDevice` tells whether the session comes from a device this person had never used. |
| `KnownDevice`    | Device a person already signed in from — browser, system and type of device, without any version nor IP address. `$expiresAt` tells when it is forgotten. |

#### `User::$hoursAvailable` — when the person takes appointments

The weekly rhythm and the closures are written the same way: a specification stating **days and hours** is the ordinary rhythm; one stating a **range of dates and no hours** is a closure — a holiday, a training week.

```php
use xyz\oihana\schema\auth\User;

$user = new User
([
    'name'           => 'Jane Doe' ,
    'hoursAvailable' =>
    [
        [ 'dayOfWeek' => [ 'Monday' , 'Tuesday' , 'Thursday' ] , 'opens' => '08:30' , 'closes' => '18:00' ] ,
        [ 'validFrom' => '2026-08-10' , 'validThrough' => '2026-08-21' ] ,   // a closure
    ],
]);
```

🔑 **Silence is not an opening.** Whoever offers a slot needs a **positive** statement of when it may be offered; saying nothing means no slot can be proposed — the safe reading rather than the permissive one.

🔑 **On the account, never on a business role.** A person may hold several roles over time and still keeps **one diary** and **one set of hours**; hanging them on the role would mean merging two sets the day the second is granted. See [Appointments](appointments.md).

ℹ️ **The term is borrowed, not invented.** Schema.org publishes `hoursAvailable` on a `ContactPoint` and on a `Service`, never on a person — but a person taking appointments states exactly the same thing.

#### `User::$accountImage` — the photo of the identity provider

Two photos may exist for the same person: the one the application keeps, and the one of their account at the identity provider.

| Property | What it tells |
|---|---|
| `image` | the photo to show |
| `accountImage` | the address of the photo at the identity provider, when there is one. The application keeps its address, never a copy |
| `accountImageHidden` | `true` when the person does not want this photo |

```php
$user = new User
([
    'accountImage'       => 'https://id.example.com/avatars/12' ,
    'accountImageHidden' => true ,
]) ;
```

Without `accountImageHidden`, a person who takes out the photo of the application would see the one of the identity provider come back: they could never be shown without a photo. `null` and `false` say the same thing: the photo may be shown.

### OAuth2 / OIDC clients

| Class             | Role                                                                                                |
|-------------------|-----------------------------------------------------------------------------------------------------|
| `Application`     | OAuth2 client (PKCE, M2M, public) — owner, scopes, IP whitelist, expiration, disabled-* audit fields, embedded `Keyfile`. |
| `Keyfile`         | Self-sufficient PRIVATE_KEY_JWT keyfile (RFC 7523) — `key`, `keyId`, `userId`, `clientId`, `type`, plus connection metadata (`issuer`, `audience`, `scope`, `apiBaseUrl`). |
| `OAuthClient`     | Mirror of an IdP client (e.g. Zitadel) — resolves an opaque `clientId` to a human-readable label. |
| `WebApplication`  | Browser-facing OAuth2 application (extends Schema.org `WebApplication`). |
| `WebAPI`          | Backend API consumed by applications (audience target of the access tokens). |
| `Service`         | Machine identity / Service Account backed by a Zitadel Machine User — JWT private_key_jwt RFC 7523. `domain` names the API it belongs to. `ownerStatus` tells the state of the account that owns it, a value of `ServiceOwnerStatus`, computed when it is read. |

### Authorization (RBAC)

| Class            | Role                                                                                                  |
|------------------|-------------------------------------------------------------------------------------------------------|
| `Permission`     | Casbin-compatible rule — `subject`, `domain`, `object`, `action`, `effect`. |
| `Role`           | Grouping of permissions and policies — extends `WebAPI`; ships `toPolicy()` / `toCasbinPolicy()`. For a user interface, a `color` and an `icon` ([`HasIcon`](thesaurus.md)). |
| `Policy`         | RBAC authorization bundle for M2M applications — collects applications, permissions, roles. For a user interface, a `color` and an `icon`. |
| `PendingRevocation` | Provider-agnostic deferred revocation queue (Zitadel, Magento, Auth0) with retry tracking. |

---

## Constants and enumerations

| Constants class                                 | Purpose                                                                 |
|-------------------------------------------------|-------------------------------------------------------------------------|
| `xyz\oihana\schema\constants\Oihana`            | Aggregator — every Oihana property key reachable via traits (`Oihana::ROLES`, `Oihana::CLIENT_ID`, …). |
| `xyz\oihana\schema\constants\ApplicationType`   | Application type discriminator. |
| `xyz\oihana\schema\constants\CasbinPolicy`      | Field names used by Casbin policy entries. |
| `xyz\oihana\schema\constants\Effect`            | Casbin effect values (`allow` / `deny`). |
| `xyz\oihana\schema\constants\InvitationStatus`  | Invitation lifecycle states (`none`, `pending`, `accepted`, `expired`, `canceled`). |
| `xyz\oihana\schema\constants\JWTAlgorithm`      | JWT signing algorithms (`RS256`, `ES256`, `HS256`, …). |
| `xyz\oihana\schema\constants\JwtClaim`          | Full IANA JWT Claims registry (RFC 7519, OIDC, OAuth2, RFC 7800, RFC 8693). |
| `xyz\oihana\schema\constants\ServiceOwnerStatus` | State of the account that owns a service (`active`, `disabled`, `deleted`). |
| `xyz\oihana\schema\constants\SessionRevocationReason` | Session revocation taxonomy (`ADMIN_REVOKED`, `EMERGENCY_REVOKE`, `LOGOUT`, `ORPHANED`, `PASSWORD_CHANGED`, `TOKENS_REVOKED`, `USER_DELETED`, `USER_DISABLED`, `USER_REVOKED`). |
| `xyz\oihana\schema\constants\UserStatus`        | Account lifecycle (`active`, `disabled`). |
| `xyz\oihana\schema\constants\auth\KeyfileType`  | IdP-emitted keyfile types (`application`, `serviceaccount`). |
| `xyz\oihana\schema\constants\auth\TokenRequestField` / `TokenRequestValue` | OAuth2 token endpoint form fields and canonical values. |
| `xyz\oihana\schema\constants\auth\TokenResponseField` | RFC 6749 §5.1 token response field names. |

The trait library under [`xyz\oihana\schema\constants\traits\auth/`](../../../src/xyz/oihana/schema/constants/traits/auth) composes per-resource property keys (`ApplicationTrait`, `KeyfileTrait`, `PolicyTrait`, `SessionTrait`, `UserTrait`, …) into the global `AuthTrait`, which is itself composed into [`Oihana`](../../../src/xyz/oihana/schema/constants/Oihana.php).

---

## Casbin integration

`Permission`, `Role` and `Policy` all expose a `toPolicy()` method that emits ready-to-load Casbin policy entries:

```php
use xyz\oihana\schema\auth\Permission;
use xyz\oihana\schema\auth\Role;

$role = new Role();
$role->permissions =
[
    new Permission([ 'subject' => 'role:admin' , 'domain' => 'api' , 'object' => '/users' , 'action' => 'GET'  ]),
    new Permission([ 'subject' => 'role:admin' , 'domain' => 'api' , 'object' => '/users' , 'action' => 'POST' ]),
];

$rules = $role->toCasbinPolicy(); // alias of toPolicy()
```

---

## Related reading

- [Getting started](../getting-started.md) — installation, hydration, JSON-LD basics.
- [`org\schema`](../schema-org/README.md) — base vocabulary that `User`, `Application`, `WebAPI`, etc. extend.
- [Casbin documentation](https://casbin.org/) — policy/effect/matcher fundamentals.
- [RFC 7523 — JWT Profile for OAuth 2.0 Client Authentication](https://www.rfc-editor.org/rfc/rfc7523) — backs `Keyfile` and `Service`.
- [API reference](../../../docs).
