<?php

namespace xyz\oihana\schema;

use org\schema\Action;
use org\schema\Organization;
use org\schema\Person;

use xyz\oihana\schema\constants\Oihana;

/**
 * Represents an auditable action performed by an authenticated user.
 *
 * Extends the Schema.org Action type with audit-specific properties
 * for request tracking and RGPD-compliant logging.
 *
 * The `additionalType` property identifies the specific action type
 * using Schema.org URLs (e.g. https://schema.org/CreateAction).
 *
 * The `agent` property stores the ArangoDB _key of the user (not PII).
 * A join with the users collection resolves the user identity at display time.
 *
 * The `actor` property tells who ran an action that no user of the application
 * signed, a command of the server for one : `agent` is then empty.
 *
 * ### Example
 *
 * ```json
 * {
 *     "@type": "AuditAction",
 *     "@context": "https://schema.oihana.xyz",
 *     "additionalType": "https://schema.org/CreateAction",
 *     "agent": "72488862",
 *     "identifier": "364646423545321675",
 *     "description": "Created role",
 *     "target": "/roles",
 *     "instrument": "POST",
 *     "actionStatus": "CompletedActionStatus",
 *     "resource": "roles",
 *     "resourceId": "42",
 *     "statusCode": 201,
 *     "ip": "192.168.1.1",
 *     "method": "POST",
 *     "path": "/roles"
 * }
 * ```
 *
 * @package xyz\oihana\schema\auth
 * @author  Marc Alcaraz
 *
 * @see https://schema.org/Action
 */
class AuditAction extends Action
{
    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * Who ran the action when no user of the application did : the account
     * of the server that launched a command, for one. The user is in `agent`.
     *
     * @var Person|Organization|array|string|null
     */
    public null|Person|Organization|array|string $actor ;

    /**
     * The message of the error that stopped the action, null when none did.
     *
     * @var string|null
     */
    public string|null $errorMessage ;

    /**
     * The audit event tag, identifying the business action performed
     * (e.g. `role.created`, `user.deleted`, `auth.login`).
     *
     * @var string|null
     */
    public string|null $event ;

    /**
     * The IP address of the client that performed the action.
     *
     * @var string|null
     */
    public string|null $ip ;

    /**
     * The HTTP method used (POST, PATCH, PUT, DELETE).
     *
     * @var string|null
     */
    public string|null $method ;

    /**
     * The machine-readable outcome of the action
     * (e.g. `success`, `denied`, `error`, `not_found`).
     *
     * @var string|null
     */
    public string|null $outcome ;

    /**
     * The full request path (e.g. /roles/42).
     *
     * @var string|null
     */
    public string|null $path ;

    /**
     * The resource collection name (e.g. roles, users, permissions).
     *
     * @var string|null
     */
    public string|null $resource ;

    /**
     * The _key of the targeted document in the resource collection.
     *
     * @var string|null
     */
    public string|null $resourceId ;

    /**
     * The HTTP status code of the response.
     *
     * @var int|null
     */
    public int|null $statusCode ;
}
