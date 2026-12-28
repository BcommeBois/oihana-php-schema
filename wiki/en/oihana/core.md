# `xyz\oihana\schema` — Cross-cutting Oihana types

The top of the `xyz\oihana\schema` namespace gathers the **cross-cutting Oihana extensions** that don't belong to a specialised sub-namespace: pagination metadata for collections, log entries, auditable action records, and the settings of the interface of an application.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/core.md).

---

## When to use it

| Need                                              | Class                                    |
|---------------------------------------------------|------------------------------------------|
| Describe pagination of a list endpoint or query.  | [`Pagination`](#pagination)              |
| Persist or transport a structured log entry.      | [`Log`](#log)                            |
| Record an auditable action (create / update / delete / login / logout). | [`AuditAction`](#auditaction) |
| Describe the logos of an application, chosen in its data. | [`InterfaceSettings`](#interfacesettings) |
| Enumerate audit action types.                     | [`AuditActionType`](../../../src/xyz/oihana/schema/enumerations/AuditActionType.php) |
| Enumerate contact channel types.                  | [`ContactType`](../../../src/xyz/oihana/schema/enumerations/ContactType.php) |
| Enumerate the lifecycle status of a business document. | [`BusinessDocumentStatus`](#businessdocumentstatus) |
| Enumerate the commercial direction of a business document (sale / purchase). | [`BusinessDocumentDirection`](#businessdocumentdirection) |

All entities share the `@context = 'https://schema.oihana.xyz'` distinguisher.

---

## <a id="pagination"></a> `Pagination`

`Pagination` extends `org\schema\Intangible` and models everything you typically need to describe a paginated collection: `page`, `limit`, `offset`, `numberOfPages`, plus optional `minLimit` and `maxLimit` bounds.

```php
use xyz\oihana\schema\Pagination;
use xyz\oihana\schema\constants\Oihana;

$pagination = new Pagination
([
    Oihana::PAGE            => 2  ,
    Oihana::LIMIT           => 50 ,
    Oihana::NUMBER_OF_PAGES => 10 ,
    Oihana::OFFSET          => 50 ,
]);

echo json_encode( $pagination , JSON_UNESCAPED_SLASHES );
// {"@type":"Pagination","@context":"https://schema.oihana.xyz","page":2,"limit":50,"numberOfPages":10,"offset":50}
```

Property constants are exposed via `Oihana::PAGE`, `Oihana::LIMIT`, `Oihana::OFFSET`, `Oihana::NUMBER_OF_PAGES`, `Oihana::MIN_LIMIT`, `Oihana::MAX_LIMIT`.

---

## <a id="log"></a> `Log`

`Log` extends `org\schema\Thing` and represents a single log entry with `date`, `time`, `level` and `message`. It is intentionally light — the goal is to *transport* a log record across system boundaries (queue, database row, structured JSON line), not to replace a fully-featured logger.

```php
use xyz\oihana\schema\Log;

$entry = new Log
([
    'date'    => '2026-05-18' ,
    'time'    => '14:32:10' ,
    'level'   => 'INFO' ,
    'message' => 'Application started successfully.' ,
]);

echo (string) $entry;
// 2026-05-18 14:32:10 INFO Application started successfully.
```

---

## <a id="auditaction"></a> `AuditAction`

`AuditAction` is the Oihana-flavoured **auditable action** — a structured record of *who did what, when, on which target, with which outcome*. It is designed to be persisted (for example in an `audit` collection or table) and consumed by admin dashboards, security investigations and RGPD-compliant audit trails.

It carries:

- the person and the request that triggered the action,
- an `actor` when no user of the application signed the action: the account of the server that launched a command, for example,
- a business `event` tag (created by the caller),
- a machine-readable `outcome` (success / denied / error / …),
- an `errorMessage`, the message of the error that stopped the action,
- the action `type` (`CREATE`, `UPDATE`, `DELETE`, `ADD`, `LOGIN`, `LOGOUT`, `REJECT`) — see the [`AuditActionType`](../../../src/xyz/oihana/schema/enumerations/AuditActionType.php) enumeration.

Constants for the `AuditAction` property keys are exposed via the [`AuditTrait`](../../../src/xyz/oihana/schema/constants/traits/AuditTrait.php) and reachable through the global `Oihana` aggregator.

---

## <a id="interfacesettings"></a> `InterfaceSettings`

`InterfaceSettings` extends `org\schema\Intangible` and holds the **images an application is known by**: `logo`, `logoDark` (on a dark background; `null` when `logo` serves for both) and `emailLogo` (at the head of the e-mails; few mail readers show an SVG). They are chosen in the data of the application, not written in its code.

An application has one. The sign-in page shows it before anyone is signed in: it holds only what everybody may read.

Each image is an [`ImageObject`](medias.md) of the media library, with its type of file and its size, not a mere address.

```php
use org\schema\constants\Schema;
use xyz\oihana\schema\InterfaceSettings;
use xyz\oihana\schema\medias\ImageObject;

$settings = new InterfaceSettings
([
    Schema::_KEY                  => 'interface' ,
    InterfaceSettings::LOGO       => new ImageObject([ 'name' => 'logo.svg' , 'encodingFormat' => 'image/svg+xml' ]) ,
    InterfaceSettings::LOGO_DARK  => null ,
    InterfaceSettings::EMAIL_LOGO => new ImageObject([ 'name' => 'logo.png' , 'encodingFormat' => 'image/png' ]) ,
]);
```

Property constants are exposed via `Oihana::LOGO`, `Oihana::LOGO_DARK` and `Oihana::EMAIL_LOGO`.

---

## <a id="businessdocumentstatus"></a> `BusinessDocumentStatus`

`BusinessDocumentStatus` enumerates the **lifecycle status** of a business document (quote, purchase order, invoice…): `DRAFT`, `SENT`, `RECEIVED`, `ACCEPTED`, `REJECTED`, `EXPIRED`, `CONVERTED`, `CANCELLED`. It extends `org\schema\enumerations\StatusEnumeration` and is distinct from Schema.org's `OrderStatus`, which tracks an order's *fulfillment* status (shipped, in transit…), not the document's own lifecycle.

It is consumed by [`BusinessDocument::$status`](business-documents.md#businessdocument) and the whole business-document hierarchy (`xyz\oihana\schema\business\documents`).

---

## <a id="businessdocumentdirection"></a> `BusinessDocumentDirection`

`BusinessDocumentDirection` enumerates the **commercial direction** of a business document from the point of view of the organization operating it: `SALE` (the operator is the seller — an outbound, sales document) and `PURCHASE` (the operator is the customer — an inbound, procurement document). It extends `org\schema\Enumeration`.

It is **orthogonal** to the document's type (quote, order, invoice…) and to its [`BusinessDocumentStatus`](#businessdocumentstatus) lifecycle: it only tells which party — the `seller` or the `customer` — is the operator's own organization. It is consumed by [`BusinessDocument::$direction`](business-documents.md#businessdocument).

---

## Related reading

- [`org\schema`](../schema-org/README.md) — base classes (`Intangible`, `Thing`, `Action`).
- [`xyz\oihana\schema\auth`](auth.md) — auth-related entities often referenced by audit records.
- [Getting started](../getting-started.md) — installation, hydration, JSON-LD basics.
- [API reference](../../../docs).
