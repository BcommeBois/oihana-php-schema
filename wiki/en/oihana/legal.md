# `xyz\oihana\schema\legal` — Texts to read or to accept

The `xyz\oihana\schema\legal` namespace describes **the texts an application or a site puts before its users**: the information on personal data, terms of use, a security rule. It also keeps **each of their versions**.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/legal.md).

---

## When to use it

Reach for these classes when a text changes over time and you must be able to tell **what it said on a given day**:

- publish a new version without losing the one before;
- prepare a draft its readers do not see;
- publish today a text that comes into force next month;
- cancel a version published by mistake, and say why.

Both classes describe the texts. They do not record who read or accepted them.

Every entity exposes `@context = 'https://schema.oihana.xyz'` in the JSON-LD output.

---

## The text and its versions

| Class | What it tells |
|---|---|
| [`LegalDocument`](../../../src/xyz/oihana/schema/legal/LegalDocument.php) | **What stays the same** from one version to the next: the short name, the title, what is asked, and of whom. |
| [`LegalDocumentVersion`](../../../src/xyz/oihana/schema/legal/LegalDocumentVersion.php) | **What the text says**, at a given time, and how it is put before its readers. |

Both extend `org\schema\creativeWork\DigitalDocument`.

---

## Quick example

```php
use org\schema\constants\Schema;

use xyz\oihana\schema\constants\LegalAgreementType;
use xyz\oihana\schema\constants\LegalDocumentType;
use xyz\oihana\schema\constants\LegalStrategy;
use xyz\oihana\schema\enumerations\LegalDocumentStatus;
use xyz\oihana\schema\legal\LegalDocument;
use xyz\oihana\schema\legal\LegalDocumentVersion;

$document = new LegalDocument
([
    Schema::NAME                  => 'personal-data' ,
    Schema::ALTERNATE_NAME        => [ 'en' => 'Your data' , 'fr' => 'Vos données' ] ,
    Schema::ADDITIONAL_TYPE       => LegalDocumentType::PRIVACY ,
    LegalDocument::AGREEMENT_TYPE => LegalAgreementType::READ ,
]);

$version = new LegalDocumentVersion
([
    Schema::IS_PART_OF                    => 'personal-data' ,
    Schema::VERSION                       => 2 ,
    Schema::CREATIVE_WORK_STATUS          => LegalDocumentStatus::PUBLISHED ,
    Schema::HEADLINE                      => [ 'en' => 'Your data' , 'fr' => 'Vos données' ] ,
    Schema::TEXT                          => [ 'en' => '## What is kept' , 'fr' => '## Ce qui est gardé' ] ,
    LegalDocumentVersion::CHANGE_SUMMARY  => [ 'en' => 'Shorter periods' , 'fr' => 'Des durées plus courtes' ] ,
    LegalDocumentVersion::STRATEGY        => LegalStrategy::REMINDER ,
    LegalDocumentVersion::REVIEW_REQUIRED => true ,
    LegalDocumentVersion::VALID_FROM      => '2030-03-16T00:00:00Z' ,
]);
```

---

## <a id="legaldocument"></a> `LegalDocument`

| Property | What it holds |
|---|---|
| `name` *(inherited)* | The short name of the text, which never changes: a page asks for the text by this name. |
| `alternateName`, `description` *(inherited)* | Its title and a sentence: a text, or one by language. |
| `additionalType` *(inherited)* | Its kind, a value of [`LegalDocumentType`](#lists). |
| `creativeWorkStatus` *(inherited)* | Its state, a value of [`LegalDocumentStatus`](#legaldocumentstatus). |
| `agreementType` | What the text asks: to have read it, or to accept it. A value of [`LegalAgreementType`](#lists). |
| `roles` | The roles it is for. Empty, the text is for everybody. |
| `currentVersion` | The version in force, or nothing when none is. |
| `upcomingVersion` | The version published for a later date. |
| `draft` | The version being written. |
| `retiredAt`, `retiredBy` | When the text was withdrawn, and by whom. |

---

## <a id="legaldocumentversion"></a> `LegalDocumentVersion`

A published version **is never changed again**: what somebody read must still be there. A mistake is corrected by the next version, or by cancelling this one.

| Property | What it holds |
|---|---|
| `isPartOf` *(inherited)* | The text it is a version of. |
| `version` *(inherited)* | Its number, given when it is published. |
| `headline`, `text` *(inherited)* | Its title and its content: a text, or one by language. |
| `inLanguage` *(inherited)* | The languages it is written in. |
| `creativeWorkStatus` *(inherited)* | Its state, a value of [`LegalDocumentStatus`](#legaldocumentstatus). |
| `author`, `datePublished` *(inherited)* | Who wrote it, and the date it was published. |
| `publishedBy` | Who published it. |
| `changeSummary` | What changes since the version before, in a few lines: a text, or one by language. |
| `strategy` | How it is put before its readers, a value of [`LegalStrategy`](#lists). |
| `deadline` | The date limit, with the `deadline` strategy. |
| `reviewRequired` | Whether those who read the version before must read this one. False for a corrected mistake. |
| `validFrom`, `validThrough` | When it comes into force, and when it stops being so. |
| `sha256` | The fingerprint of what it says: it shows that the text read is the text kept. |
| `cancelledAt`, `cancelledBy`, `cancelledReason` | When it was cancelled, by whom, and why. |

---

## <a id="legaldocumentstatus"></a> `LegalDocumentStatus`

[`LegalDocumentStatus`](../../../src/xyz/oihana/schema/enumerations/LegalDocumentStatus.php) is a status enumeration (`StatusEnumeration`). Each value is an address, `https://schema.oihana.xyz/LegalDocumentStatus#…`.

| Constant | Value | What it means |
|---|---|---|
| `DRAFT` | `…#Draft` | Being written: its readers do not see it. |
| `PUBLISHED` | `…#Published` | Published: in force, or waiting for its date. |
| `REPLACED` | `…#Replaced` | A later version is in force. It stays readable in the history. |
| `CANCELLED` | `…#Cancelled` | Published by mistake, then cancelled: it counts no more. |
| `RETIRED` | `…#Retired` | The text itself is no longer used. It is the state of a text, never of a version. |

---

## <a id="lists"></a> The lists of values

| Class | Values |
|---|---|
| [`LegalAgreementType`](../../../src/xyz/oihana/schema/constants/LegalAgreementType.php) | `read` (to say one has read it: a fact, not a consent), `accept` (to accept it: a contract, without which there is no access). |
| [`LegalDocumentType`](../../../src/xyz/oihana/schema/constants/LegalDocumentType.php) | `cookies`, `privacy` (personal data), `security` (a security rule), `terms` (terms of use or of sale). |
| [`LegalStrategy`](../../../src/xyz/oihana/schema/constants/LegalStrategy.php) | `available` (nothing is shown), `reminder` (a reminder that can be closed), `deadline` (a reminder, which no longer closes after the date limit), `immediate` (before anything else). |

These classes describe the values. Applying them is up to the application.

---

## See also

- [Authentication & RBAC](auth.md) — the roles and the users a text names.
- [Cross-cutting types](core.md) — the other enumerations.
