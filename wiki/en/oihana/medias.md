# `xyz\oihana\schema\medias` — Oihana media library

The `xyz\oihana\schema\medias` namespace describes a **media library managed as data** : where its files are kept, how they are grouped, what the copies of the images look like, and which properties of a resource hold media.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/medias.md).

---

## When to use it

- a *MediaStorage* for a place the files are kept in — a driver, a root, the room it keeps free and the room it reports,
- a *MediaCatalogue* for a collection of media sharing their rules — the types of file it takes, its limits, its storage, its trash, whether it is public, its copies,
- a *MediaSize* for one named size of the copies of a catalogue (`thumb`, `medium`…),
- a *MediaProperty* for a property of a type of resource that holds media — the photos of a book, the cover of an album.

The classes describe the resources ; they do not move a byte. Reading, writing and measuring the files is the work of the application that serves them.

## Quick example

```php
use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaProperty;
use xyz\oihana\schema\medias\MediaSize;
use xyz\oihana\schema\medias\MediaStorage;

$storage = new MediaStorage
([
    'name'                         => 'archive' ,
    MediaStorage::DRIVER           => 'disk' ,
    MediaStorage::ROOT             => '/srv/archive/files' ,
    MediaStorage::MIN_FREE_BYTES   => 10737418240 , // never fill the last 10 GiB
    MediaStorage::ALERT_FREE_BYTES => 26843545600 , // warn under 25 GiB
]);

$catalogue = new MediaCatalogue
([
    'name'                     => 'posters' ,
    'alternateName'            => [ 'en' => 'Posters' , 'fr' => 'Affiches' ] ,
    MediaCatalogue::MIME_TYPES => [ 'image/*' ] ,
    MediaCatalogue::STORAGE    => 'archive' ,                 // a bare storage key
    MediaCatalogue::PUBLIC     => true ,
    MediaCatalogue::SIZES      =>
    [
        new MediaSize([ 'name' => 'thumb' , MediaSize::WIDTH => 160 , MediaSize::HEIGHT => 160 , MediaSize::FIT => 'cover' ]) ,
    ],
]);

$property = new MediaProperty
([
    'name'                    => 'photos' ,
    MediaProperty::RESOURCE   => 'books' ,
    MediaProperty::CATALOGUES => [ 'posters' ] ,
    MediaProperty::MAX        => 12 ,
]);
```

## `writes` and `can`

A storage and a catalogue carry two maps, served beside the resource, and kept as plain arrays :

- **`writes`** — *what* a write honors, the same for every caller : per HTTP verb, then per field, a descriptor whose keys are the constants of [`Write`](../../../src/xyz/oihana/schema/constants/Write.php) (`type`, `required`, `erasable`, `default`). The map speaks through the presence of its keys : a verb on an empty value has no body, an absent verb is not exposed, an empty map is a read-only resource. This is the same contract as `ThesaurusScheme::$writes` ([thesaurus](thesaurus.md)).
- **`can`** — *what this caller* may do, a map of booleans computed from its rights.

```php
[
    'writes' =>
    [
        'patch'  => [ 'alternateName' => [ Write::TYPE => 'i18n' , Write::ERASABLE => true ] ] ,
        'delete' => [] ,
    ],
    'can' => [ 'upload' => true , 'manage' => false ] ,
]
```

## Class catalog

| Class | Parent | Role |
|---|---|---|
| `MediaStorage`   | `Intangible`      | Where files are kept : `driver`, `root`, `cache`, `secret` (the **name** of the setting holding the credentials, never the credentials), `minFreeBytes`, `alertFreeBytes` ; as measured, `totalBytes`, `freeBytes`, `usedBytes` (the trash included), `mediaCount` (out of the trash), `trashCount`, `trashBytes` ; `catalogues` ; `writes`, `can` ; `color`, `protected`, `system`. |
| `MediaCatalogue` | `Collection`      | A collection of media with shared rules : `mimeTypes`, `maxBytes`, `maxPixels`, `maxTotalBytes`, `duplicates`, `photoData`, `storage`, `trashDays`, `public`, `security` (what the catalogue lets be shared with someone who has no account : `external`, the kinds of link allowed — `link`, opened by anyone who has its address ; `code`, made for one person who opens it with a code received by email ; `closed`, the same personal link, but to a closed folder, which neither `link` nor `code` allows — ; `maxExpires`, the longest a share lasts, in days ; `notifyManagers`, true when the other people who manage a closed folder receive an email each time one of them creates or resumes a link to it, false by default), `sizes`, `formats`, `quality`, `copies`, `order` ; as measured, `usedBytes` (the trash included), `mediaCount` (out of the trash), `trashCount`, `trashBytes`, `unadmittedCount` ; `writes`, `can` ; `color`, `protected`, `system`. |
| `MediaSize`      | `StructuredValue` | A named size of the copies : `name`, `width`, `height`, `fit`. |
| `MediaProperty`  | `Intangible`      | A property holding media : `resource`, `catalogues`, `max`, `mimeTypes`, `maxBytes`, `minWidth`, `minHeight`, `photoData`. |

`MediaCatalogue::$storage` is a bare key, a projected array or a hydrated `MediaStorage` ; `$sizes` hydrates into `MediaSize` and the `catalogues` of a storage or a property into `MediaCatalogue` (`#[HydrateWith]`, reflection path only).

## Related constants

Property keys are exposed by the constant traits under [`constants/traits/medias/`](../../../src/xyz/oihana/schema/constants/traits/medias) — `MediaStorageTrait`, `MediaCatalogueTrait`, `MediaSizeTrait`, `MediaPropertyTrait` — gathered in `MediasTrait` and in [`Oihana`](../../../src/xyz/oihana/schema/constants/Oihana.php). The protection flags come from `ProtectedResourceTrait` ([auth](auth.md)).

## Related reading

- [Thesaurus](thesaurus.md) — `ThesaurusScheme`, the first registry resource serving a `writes` map.
- [Authentication & RBAC](auth.md) — `HasProtectedResource`, shared by roles, permissions, storages and catalogues.
