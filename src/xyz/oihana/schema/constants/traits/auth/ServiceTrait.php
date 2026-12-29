<?php

namespace xyz\oihana\schema\constants\traits\auth;

/**
 * The enumeration of all Service properties.
 *
 * Properties already available via other traits:
 * - ACTIVE, OWNER, ADDITIONAL_TYPE, IDENTIFIER (Schema.org Properties)
 * - CLIENT_ID (ClientIdTrait)
 * - PERMISSIONS, PERMISSIONS_COUNT (PermissionsTrait)
 * - POLICIES, POLICIES_COUNT (PoliciesTrait)
 *
 * @package oihana\schema\constants\traits\auth
 * @author  Marc Alcaraz
 */
trait ServiceTrait
{
    use ClientIdTrait    ,
        PermissionsTrait ,
        PoliciesTrait    ;

    /**
     * The IP addresses the service may call from, as glob patterns.
     *
     * Related model property:
     *
     * ```php
     * public array|null $allowedIPs ;
     * ```
     */
    const string ALLOWED_IPS = 'allowedIPs' ;

    /**
     * The user, or the system, who created the service.
     *
     * Related model property:
     *
     * ```php
     * public null|array|string|Thing $createdBy ;
     * ```
     */
    const string CREATED_BY = 'createdBy' ;

    /**
     * The date the service was disabled (ISO 8601).
     *
     * Related model property:
     *
     * ```php
     * public string|null $disabledAt ;
     * ```
     */
    const string DISABLED_AT = 'disabledAt' ;

    /**
     * The user, or the system, who disabled the service.
     *
     * Related model property:
     *
     * ```php
     * public null|array|string|Thing $disabledBy ;
     * ```
     */
    const string DISABLED_BY = 'disabledBy' ;

    /**
     * The reason why the service was disabled.
     *
     * Related model property:
     *
     * ```php
     * public string|null $disabledReason ;
     * ```
     */
    const string DISABLED_REASON = 'disabledReason' ;

    /**
     * The identifier of the API the service belongs to.
     *
     * Related model property:
     *
     * ```php
     * public string|null $domain ;
     * ```
     */
    const string DOMAIN = 'domain' ;

    /**
     * The date the service expires (ISO 8601).
     *
     * Related model property:
     *
     * ```php
     * public string|null $expiresAt ;
     * ```
     */
    const string EXPIRES_AT = 'expiresAt' ;

    /**
     * The identifier of the active key of the service.
     *
     * Related model property:
     *
     * ```php
     * public ?string $keyId ;
     * ```
     */
    const string KEY_ID = 'keyId' ;

    /**
     * The full keyfile, told once when the key is created or replaced.
     *
     * Related model property:
     *
     * ```php
     * public null|array|Keyfile $keyfile ;
     * ```
     */
    const string KEYFILE = 'keyfile' ;

    /**
     * The last IP address the service was seen from.
     *
     * Related model property:
     *
     * ```php
     * public string|null $lastSeenIP ;
     * ```
     */
    const string LAST_SEEN_IP = 'lastSeenIP' ;

    /**
     * The last time the service was used (ISO 8601).
     *
     * Related model property:
     *
     * ```php
     * public string|null $lastUsedAt ;
     * ```
     */
    const string LAST_USED_AT = 'lastUsedAt' ;

    /**
     * The free-form metadata of the service.
     *
     * Related model property:
     *
     * ```php
     * public object|array|null $metadata ;
     * ```
     */
    const string METADATA = 'metadata' ;

    /**
     * The state of the account that owns the service, a value of `ServiceOwnerStatus`.
     *
     * Computed when the service is read, never stored.
     *
     * Related model property:
     *
     * ```php
     * public string|null $ownerStatus ;
     * ```
     */
    const string OWNER_STATUS = 'ownerStatus' ;

    /**
     * Whether the service is protected from deletion and deactivation.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $protected ;
     * ```
     */
    const string PROTECTED = 'protected' ;
}
