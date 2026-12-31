# `xyz\oihana\schema\legal` — Texts to read or to accept

The `xyz\oihana\schema\legal` namespace describes **the texts an application or a site puts before its users**: the information on personal data, terms of use, a security rule. It also keeps **each of their versions**, **what people answered** and **the reminders** sent.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/legal.md).

---

## When to use it

Reach for these classes when a text changes over time and you must be able to tell **what it said on a given day**:

- publish a new version without losing the one before;
- prepare a draft its readers do not see;
- publish today a text that comes into force next month;
- cancel a version published by mistake, and say why;
- keep who read or accepted a version, and when;
- see who has not answered yet, and send them a reminder.

Every entity exposes `@context = 'https://schema.oihana.xyz'` in the JSON-LD output.

---

## The text, its versions and the answers

| Class | What it tells |
|---|---|
| [`LegalDocument`](../../../src/xyz/oihana/schema/legal/LegalDocument.php) | **What stays the same** from one version to the next: the short name, the title, what is asked, and of whom. |
| [`LegalDocumentVersion`](../../../src/xyz/oihana/schema/legal/LegalDocumentVersion.php) | **What the text says**, at a given time, and how it is put before its readers. |
| [`LegalAgreement`](../../../src/xyz/oihana/schema/legal/LegalAgreement.php) | **What a person answered**: they have read a version, or they accept it. |
| [`LegalRecipient`](../../../src/xyz/oihana/schema/legal/LegalRecipient.php) | **Where a person is** with a text: up to date, or waited for. |
| [`LegalReminder`](../../../src/xyz/oihana/schema/legal/LegalReminder.php) | **A reminder**: the mail that tells a person which texts wait for them. |

`LegalDocument` and `LegalDocumentVersion` extend `org\schema\creativeWork\DigitalDocument`, `LegalAgreement` extends `org\schema\Action`, `LegalRecipient` extends [`User`](auth.md) and `LegalReminder` extends `org\schema\actions\InformAction`.

---

## Quick example

```php
use org\schema\constants\Schema;

use xyz\oihana\schema\constants\LegalAgreementType;
use xyz\oihana\schema\constants\LegalDocumentType;
use xyz\oihana\schema\constants\LegalStrategy;
use xyz\oihana\schema\enumerations\LegalDocumentStatus;
use xyz\oihana\schema\legal\LegalAgreement;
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

$agreement = new LegalAgreement
([
    Schema::AGENT               => '4242' ,
    Schema::ADDITIONAL_TYPE     => LegalAgreementType::READ ,
    Schema::START_TIME          => '2030-03-17T08:12:00Z' ,
    LegalAgreement::DOCUMENT    => 'personal-data' ,
    LegalAgreement::OBJECT      => 'personal-data-2' ,
    LegalAgreement::VERSION     => 2 ,
    LegalAgreement::IN_LANGUAGE => 'en' ,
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
| `color`, `icon` | Its color (`#RRGGBB`) and its icon, an image of a media library. They belong to the text, not to its versions: changing them asks nobody to read again. |
| `agreementType` | What the text asks: to have read it, or to accept it. A value of [`LegalAgreementType`](#lists). |
| `roles`, `users` | The roles and the people it is for. When nothing is chosen, the text is for everybody. |
| `restricted` | Whether the text is kept for these people. It stays so when the last of them is gone: it is for nobody then. |
| `currentVersion` | The version in force, or nothing when none is. |
| `upcomingVersion` | The version published for a later date. |
| `draft` | The version being written. |
| `retiredAt`, `retiredBy` | When the text was withdrawn, and by whom. |
| `agreement` | The last answer of the person who reads, when they gave one that still counts. |
| `pending` | Whether the text waits for an answer of this person. |
| `blocking` | Whether the application must not be used before they answer. |

The last three are computed when the text is read for somebody. They are never stored.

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
| `fullReadRequired` | Whether the text must be gone through in full before answering. The application chooses how to check it: the end of the text reached, every page of a file seen. It does not prove that the text was read. |
| `reviewRequired` | Whether those who read the version before must read this one. False for a corrected mistake. |
| `validFrom`, `validThrough` | When it comes into force, and when it stops being so. |
| `sha256` | The fingerprint of what it says: it shows that the text read is the text kept. |
| `cancelledAt`, `cancelledBy`, `cancelledReason` | When it was cancelled, by whom, and why. |

---

## <a id="legalagreement"></a> `LegalAgreement`

An answer is a fact with its date: **it is never changed**. A new version may ask for another answer. A choice that can be taken back, such as letting a site measure its audience, is something else.

| Property | What it holds |
|---|---|
| `agent` *(inherited)* | The account of the person who answered. |
| `startTime` *(inherited)* | When they answered. |
| `additionalType` *(inherited)* | What they answered, a value of [`LegalAgreementType`](#lists). |
| `instrument` *(inherited)* | The application they used. |
| `document` | The text. |
| `object`, `version` | The version they answered to, and its number. |
| `inLanguage` | The language the text was shown in. |
| `sha256` | The fingerprint of the version, copied at that moment. |

---

## <a id="legalrecipient"></a> `LegalRecipient`

A person a text is for, seen by who follows this text. It is an account, with what is computed for **one** text when the list is read. Nothing is stored here.

| Property | What it holds |
|---|---|
| `givenName`, `familyName` *(inherited)* | Their name. |
| `activated` *(inherited)* | False for a person who never came. |
| `pending` | Whether the text waits for an answer of this person. |
| `agreement` | Their last answer to this text, when they gave one that still counts. |
| `reminder` | Their last reminder, whatever the text. |
| `remindable` | Whether a reminder may be sent to them now. |

---

## <a id="legalreminder"></a> `LegalReminder`

A reminder names **every** text that waits for the person: they receive a single mail.

| Property | What it holds |
|---|---|
| `agent` *(inherited)* | Who asked for the reminder. |
| `startTime` *(inherited)* | When it was asked for. |
| `actionStatus` *(inherited)* | What became of the mail, a value of [`LegalReminderStatus`](#lists). |
| `object` | The versions that waited for the person. |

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
| [`LegalReminderStatus`](../../../src/xyz/oihana/schema/constants/LegalReminderStatus.php) | `pending` (the mail is about to leave), `sent` (it left, which does not tell that it was read), `failed` (it did not leave). |
| [`LegalStrategy`](../../../src/xyz/oihana/schema/constants/LegalStrategy.php) | `available` (nothing is shown), `reminder` (a reminder that can be closed), `deadline` (a reminder, which no longer closes after the date limit), `immediate` (before anything else). |

These classes describe the values. Applying them is up to the application.

---

## See also

- [Authentication & RBAC](auth.md) — the roles and the users a text names.
- [Cross-cutting types](core.md) — the other enumerations.
