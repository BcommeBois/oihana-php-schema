# `xyz\oihana\schema\medias` — Oihana media library

The `xyz\oihana\schema\medias` namespace describes a **media library managed as data** : its media and its folders, where the files are kept, how they are grouped, what the copies of the images look like, which properties of a resource hold media, who they are shared with, and what its journals say.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/medias.md).

---

## When to use it

- a *MediaStorage* for a place the files are kept in — a driver, a root, the room it keeps free and the room it reports,
- a *MediaCatalogue* for a collection of media sharing their rules — the types of file it takes, its limits, its storage, its trash, whether it is public, its copies,
- a *MediaSize* for one named size of the copies of a catalogue (`thumb`, `medium`…),
- a *MediaCapture* for a recording offered on the spot in a catalogue — a voice, a film, a photo,
- a *MediaConversion* for an image a catalogue keeps in another type — a PNG as a WebP,
- a *MediaResourceType* for a type of resource that holds media — the books, the albums —, with its label and its path,
- a *MediaProperty* for a property of a type of resource that holds media — the photos of a book, the cover of an album,
- an *ImageObject*, a *VideoObject*, an *AudioObject*, a *PdfObject*, a *DocumentObject*, an *ArchiveObject* or a *MediaObject* for a media, after its type of file,
- a *MediaFolder* for a folder, open or closed,
- a *MediaAttachment* for the link between a media and a resource — this photo is the second one of the book,
- a *MediaShare* for a share with someone who has an account, a *MediaShareLink* for a share link,
- a *MediaDeposit* for a file sent through a link, waiting to be examined,
- a *MediaShareEvent* for a line of the journal of the shares, a *MediaHistoryAction* for a line of the history of the room taken.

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

## One class per type of file

The class of a media follows its `additionalType`. A PDF may one day take a property of its own without the images carrying it.

```
org\schema\…\ImageObject  ◄── ImageObject
org\schema\…\VideoObject  ◄── VideoObject
org\schema\…\AudioObject  ◄── AudioObject
org\schema\…\MediaObject  ◄── MediaObject ◄── DocumentObject ◄── PdfObject
                                           ◄── ArchiveObject
```

```php
use org\schema\constants\Schema;
use org\schema\helpers\SchemaResolver;

$resolver = new SchemaResolver
(
    Schema::ADDITIONAL_TYPE ,
    [
        ArchiveObject::getSchemaType()  => ArchiveObject::class  , // https://schema.oihana.xyz/ArchiveObject
        AudioObject::getSchemaType()    => AudioObject::class    ,
        DocumentObject::getSchemaType() => DocumentObject::class ,
        ImageObject::getSchemaType()    => ImageObject::class    ,
        PdfObject::getSchemaType()      => PdfObject::class      ,
        VideoObject::getSchemaType()    => VideoObject::class    ,
    ] ,
    MediaObject::class // the other files, and a media read in part, without its type
);

$class = $resolver( $document );
$media = new $class( $document );
```

- **All these classes declare the same properties of the library**, through `HasMediaRecord` : `caption`, `exifData` and `thumbnail` included, which schema.org keeps for some types, and `numberOfPages`, `peaks` and `subtitles`, which tell something of a PDF, of a sound or of a video only. The constructor drops, in silence, a property the class does not declare : a media read in part, without its type, receives `MediaObject`, and must lose nothing.
- **An image, a video and a sound do not extend our `MediaObject`**, but the class of schema.org of the same name. To take any media, a property or a parameter is therefore typed with `org\schema\creativeWork\MediaObject`, their common ancestor.
- The `DigitalDocument` of schema.org is not used : it is not a media, it has neither an address nor a size for its file.

## `writes` and `can`

A storage and a catalogue carry two maps, served beside the resource, and kept as plain arrays :

- **`writes`** — *what* a write honors, the same for every caller : per HTTP verb, then per field, a descriptor whose keys are the constants of [`Write`](../../../src/xyz/oihana/schema/constants/Write.php) (`type`, `required`, `erasable`, `default`, and `property` for a field that takes a media). The map speaks through the presence of its keys : a verb on an empty value has no body, an absent verb is not exposed, an empty map is a read-only resource. This is the same contract as `ThesaurusScheme::$writes` ([thesaurus](thesaurus.md)).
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
| `MediaStorage`   | `Intangible`      | Where files are kept : `driver`, `root`, `cache`, `secret` (the **name** of the setting holding the credentials, never the credentials), `minFreeBytes`, `alertFreeBytes` ; `author` ; as measured, `totalBytes`, `freeBytes`, `usedBytes` (the trash included), `mediaCount` (out of the trash), `trashCount`, `trashBytes` ; `catalogues` ; `writes`, `can` ; `color`, `protected`, `system`. |
| `MediaCatalogue` | `Collection`      | A collection of media with shared rules : `mimeTypes`, `maxBytes`, `maxPixels`, `maxTotalBytes`, `duplicates`, `photoData`, `conversions` (the images kept in another type), `storage`, `trashDays`, `public`, `autoPublish` (true when a file is published as soon as it is sent, false by default ; it has a meaning in a `public` catalogue only), `security` (what someone who has no account may receive from the catalogue, or send to it : `canDownload`, true when a link may let download, true by default ; `closedFolders`, true when a folder may be closed, true by default ; `deposit`, true when a link may take files into a folder, false by default ; `external`, the kinds of link allowed — `link`, opened by anyone who has its address ; `code`, made for one person who opens it with a code received by email ; `closed`, the same personal link, but to a closed folder, which neither `link` nor `code` allows — ; `maxExpires`, the longest a share lasts, in days ; `notifyManagers`, true when the other people who manage a closed folder receive an email each time one of them creates or resumes a link to it, false by default ; `passwordRequired`, true when a link opened by anyone who has its address must have a password, false by default ; and `scan`, true when an antivirus examines the files sent by someone who has an account, true by default), `sizes`, `formats`, `quality`, `copies`, `order`, `captures` (what an application offers to make on the spot : a voice, a film, a photo ; the files it takes stay those of `mimeTypes`), `embeds` (the sites whose media the catalogue takes without their file, `youtube`, `vimeo`… ; none when the list is empty) ; as measured, `usedBytes` (the trash included), `mediaCount` (out of the trash), `trashCount`, `trashBytes`, `unadmittedCount` (the media the catalogue no longer takes) ; `writes`, `can` ; `color`, `icon`, `protected`, `system`. |
| `MediaCapture`   | `StructuredValue` | A recording offered on the spot : `additionalType` (`voice`, `video`, `photo`…), `maxDuration` (the longest one, in seconds ; absent for a photo). |
| `MediaConversion` | `StructuredValue` | An image kept in another type : `from` (the type received), `to` (the type kept), `lossless` (nothing is lost), `quality` (from 1 to 100, absent with `lossless`). |
| `MediaSize`      | `StructuredValue` | A named size of the copies : `name`, `width`, `height`, `fit`. |
| `MediaResourceType` | `Intangible`   | A type of resource that holds media, declared in the code of the application, never written in its data : `_key`, `alternateName`, `path` (the path of its resources in the API), `fields` (the properties its resources show : true for a list, false for a single media). |
| `MediaProperty`  | `Intangible`      | A property holding media : `resource`, `catalogues`, `max`, `mimeTypes`, `maxBytes`, `minWidth`, `minHeight`, `photoData` ; `onRemove` (what becomes of a media the property no longer holds : `keep`, it stays in the library, by default ; `trash`, it goes to the trash ; `purge`, it is erased at once) ; `required` (true when the property is never emptied, only replaced) ; `system` (true when the application needs it : it is neither removed nor made inactive) ; `author` ; computed when it is read, `declared` (false when no resource shows it), `mediaCount`, `trashCount`, `unadmittedCount` (the media it no longer takes since a rule changed ; they stay where they are), `unadmittedReasons` (how many, by reason), `issues` (what is wrong with the property itself). |
| `MediaObject`    | `MediaObject` of schema.org | A media of any type, and the default class. From `HasMediaRecord` : `nature` (`hosted`, a file kept by the library ; `remote`, a file at another address ; `embedded`, a media played on another site, at its `embedUrl`), `provenance` (`uploaded`, `deposited`, `harvested`, `generated`…), `depositedBy` (the email address of the person without an account who sent the file), `source` (where the file comes from and its identifier there ; for an `embedded` media, the site and the identifier of the media), `storage`, `caption`, `companions` (the files kept with the media, which are not media of their own : the picture of a PDF or of a video, the subtitles of a video…), `exifData`, `thumbnail` (its copies), `subtitles` (the subtitles of a video, each a `MediaObject` of schema.org, with its language `inLanguage`, its `name`, its type and its `contentUrl`), `numberOfPages` (the pages of a document), `peaks` (the waveform of a sound : numbers from 0 to 1, at equal steps), `trashed`, `trashedBy`, `purgeDate`, `publishedBy`, `publication` (what the publication gives now : `public`, `paused` or `none`). From `HasMediaPlace` : `catalogue`, `inCatalogue`, `ancestors`, `ancestorsTruncated`, `closedIn`, `service`, `can`, `linkRules`, `notifiesManagers`. |
| `ImageObject`, `VideoObject`, `AudioObject` | The class of schema.org of the same name | An image, a video, a sound : the same properties as `MediaObject`. `duration` takes a number, with or without decimals, an ISO 8601 text (`PT1M30S`) or a `Duration`. |
| `DocumentObject` | `MediaObject`     | A text, a spreadsheet, a presentation. |
| `PdfObject`      | `DocumentObject`  | A PDF. |
| `ArchiveObject`  | `MediaObject`     | A file that holds others (`zip`, `tar`…). |
| `MediaFolder`    | `Collection`      | A folder of a catalogue : `closed`, `closedDate`, `closing` (what closing it would do, computed when it is read), `pendingDeposits` (how many files sent through share links wait to be examined or let in, computed when it is read), `color` (a hint for a user interface), and the properties of `HasMediaPlace`. Its parent folder is `isPartOf`. |
| `MediaAttachment` | `Intangible`     | The link between a media and a resource, an edge from the resource to the media : `property`, `position`, `origin`, `own` (true when the file was sent for this resource, false when it was chosen in the library), `author`, `media`. Its `additionalType` is the type of the **resource**. Computed when it is read : `resource` and `resourceType` (where the media is used), `reasons` (why the property no longer takes the media). |
| `MediaShare`     | `Intangible`      | The share of a folder or a media with a user or a role : `recipient`, `allFiles`, `canShare`, `can` ; from `HasMediaShareTerms`, `object`, `catalogue`, `author`, `role`, `expires`, `status`, `mailAsked`, `mailStatus`, `notified`. |
| `MediaShareLink` | `Intangible`      | A share link, for someone without an account : `additionalType` (`folder` or `media`, what it opens), `email`, `canDownload`, `canResume`, `downloads`, `maxDownloads`, `opened`, `lastOpened`, `hasPassword`, `pauseReason`, `closedDate`, `vouchedBy`, `password`, `salt` ; and the properties of `HasMediaShareTerms`. With the `deposit` `role`, it opens nothing and takes files into a folder : `files`, `bytes`, `maxFiles`, `maxTotalBytes`. |
| `MediaDeposit`   | `MediaObject` of schema.org | A file sent through a link, waiting to be examined. **It is not a media yet** : `link`, `catalogue`, `depositedBy`, `status`, `reason` (what holds it back), `examined`, `threat` (what the examination found), `media` (the media it became), `notified`, `purgeDate`, `can`. Its folder is `isPartOf`, the future owner of the media `owner`, the date it was sent `created`. |
| `MediaShareEvent` | `Action`         | A line of the journal of the shares : `link`, `user`, `folder`, `media`, `deposit`, `catalogue`, `ancestors`, `bytes`, `files`, `attempts`, `reason` (why a deposited file is refused), `ip`, `purgeAt`. Its kind is its `additionalType`, its date its `startTime`. |
| `MediaHistoryAction` | `CheckAction` | A line of the history of the room taken : `object`, `result`, `startTime` from schema.org, and `purgeAt`. |

> ⚠️ `MediaShareLink::$password` (the hash of the password) and `MediaShareLink::$salt` are **secrets**. They are declared because the application reads them to check a visitor ; it must never serve them. Take them out before a link is serialized.

> ⚠️ `depositedBy`, on a deposit and on a media, is **personal data** : the application never shows it to a visitor.

> 🔑 `onRemove` only lets go a file sent for the resource (`MediaAttachment::$own`) which nothing else uses. A file chosen in the library always stays there.

`MediaCatalogue::$storage` is a bare key, a projected array or a hydrated `MediaStorage` ; `$sizes` hydrates into `MediaSize`, `$captures` into `MediaCapture`, `$conversions` into `MediaConversion` and the `catalogues` of a storage or a property into `MediaCatalogue`, the `resourceType` of an attachment into `MediaResourceType` (`#[HydrateWith]`, reflection path only). So do the `catalogue`, the `storage`, the `service` and the folders (`ancestors`, `closedIn`) of a media ; a bare key stays a key.

## Related constants

Property keys are exposed by the constant traits under [`constants/traits/medias/`](../../../src/xyz/oihana/schema/constants/traits/medias) — `MediaStorageTrait`, `MediaCatalogueTrait`, `MediaSizeTrait`, `MediaCaptureTrait`, `MediaConversionTrait`, `MediaPropertyTrait`, `MediaResourceTypeTrait`, `MediaRecordTrait` (the media), `MediaPlaceTrait` (the media and the folders), `MediaFolderTrait`, `MediaAttachmentTrait`, `MediaShareTrait`, `MediaShareLinkTrait`, `MediaShareTermsTrait` (both shares), `MediaDepositTrait`, `MediaShareEventTrait`, `MediaHistoryActionTrait` — gathered in `MediasTrait` and in [`Oihana`](../../../src/xyz/oihana/schema/constants/Oihana.php). The protection flags come from `ProtectedResourceTrait` ([auth](auth.md)).

## Related reading

- [Thesaurus](thesaurus.md) — `ThesaurusScheme`, the first registry resource serving a `writes` map.
- [Authentication & RBAC](auth.md) — `HasProtectedResource`, shared by roles, permissions, storages and catalogues.
