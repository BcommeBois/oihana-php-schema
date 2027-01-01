# Oihana PHP Schema library - Change Log

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/) and this project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]

### Added

- **2027-01-01** — **The profiles that read a help guide** — feat(help): tell the profiles a guide is for.
  A guide was kept for roles and people. A role alone does not tell those who hold it and are linked to a seller, for instance.

  - **`help\HelpGuide`** — `$profiles`, the profiles of accounts that read it, beside `$roles` and `$users`.

  The wiki (`wiki/{fr,en}/oihana/help.md`) says it.

- **2026-12-31** — **The buttons a help guide shows** — feat(help): tell the buttons a guide shows.
  The text of a guide shows buttons of the application. When one of them left the application, nothing told which guides still showed it.

  - **`help\HelpGuide`** — `$buttons`, the names of the buttons that what is online shows.

  The wiki (`wiki/{fr,en}/oihana/help.md`) says it.

- **2026-12-31** — **Who reads a help guide or a legal text** — feat(help,legal): tell who a guide or a text is for.
  A help guide was for everybody, a legal text for some roles only, and nothing kept one closed once its last reader was gone.

  - **`help\HelpGuide`** — `$roles` and `$users`, its readers ; `$restricted`, whether it is kept for them ;
  - **`legal\LegalDocument`** — `$users`, beside `$roles`, and `$restricted`.

  `$restricted` stays true when both lists become empty : the guide, or the text, is for nobody then, never for everybody.
  The wiki (`wiki/{fr,en}/oihana/help.md` and `legal.md`) says it.

- **2026-12-31** — **A search that no help guide answers** — feat(help): describe a search that no guide answers.
  Someone searched the help, found nothing, and nobody else knew : nothing told which guide to write next.

  - **`help\HelpUnansweredSearch`** (new, a `Thing`) — `$search`, the words ; `$count`, how many times they were searched ; `$lastSearched`, the
    day of the last time ; `$expiresAt`, when it is forgotten. It tells neither who searched nor at what time.

  The wiki (`wiki/{fr,en}/oihana/help.md`) says it.

- **2026-12-30** — **A translation of a help guide that is behind** — feat(help): tell which translations of a help guide are behind.
  A guide was corrected in its first language, and nothing told that the others still said what it said before.

  - **`help\HelpGuide`** — `$outdated`, the languages to read again.

  The wiki (`wiki/{fr,en}/oihana/help.md`) says it.

- **2026-12-30** — **Where a search found its words in a help guide** — feat(help): tell where a search found its words.
  The result of a search gave the guide, and nothing told a page which step to open it at, nor which words to show.

  - **`help\HelpGuideMatch`** (new, a `StructuredValue`) — `$heading`, the step ; `$text`, a plain extract ; `$marks`, where the words are in
    it, counted as JavaScript does ;
  - **`help\HelpGuide`** — `$match`, worked out when the guides are searched, never stored.

  The wiki (`wiki/{fr,en}/oihana/help.md`) says it.

- **2026-12-30** — **The images of a help guide** — feat(help): tell the media a help guide shows.
  The content of a guide names an image by its key, and nothing told a page where to find it.

  - **`help\HelpGuide`** and **`help\HelpGuideRevision`** — `$medias`, the media the content shows, each with its key and its addresses.
    They may be of any class of media : what was read of them stays as it is.

  The wiki (`wiki/{fr,en}/oihana/help.md`) says it.

- **2026-12-30** — **The help guides of an application** — feat(help): describe the help guides and their subjects.
  An application shows its users how to do something, and nothing described these guides, nor what is being written while they are read.

  - **`help\HelpGuide`** (new, a `DigitalDocument`) — what is online, by language, with `$draft` beside it ; `$about`, `$places`, `$color` and
    `$icon` ; `$status`, `$pending`, `$modifiedBy`, `$publishedBy` ;
  - **`help\HelpGuideRevision`** (new, a `DigitalDocument`) — what a guide says at a given moment : its draft, or a content published before ;
  - **`enumerations\HelpGuideStatus`** (new) — draft, published, unpublished ;
  - **`thesaurus\HelpSubjectTerm`** (new, a `ThesaurusTerm`) — `$position`, the place of a subject among the others.

  The `$keywords` of the first two are told by language, and are read back from a base as they were written.

  The wiki (`wiki/{fr,en}/oihana/help.md`, `thesaurus.md`) says it.

- **2026-12-29** — **A text to go through in full before answering** — feat(legal): let a version ask to be read in full.
  A person could answer to a long text as soon as it opened.

  - **`legal\LegalDocumentVersion`** — `$fullReadRequired`, next to `$reviewRequired`. How it is checked is up to the application : the end of
    the text reached, every page of a file seen. It does not prove that the text was read.

  The wiki (`wiki/{fr,en}/oihana/legal.md`) says it.

- **2026-12-29** — **The icon and the color of a text to read** — feat(legal): give a text an icon and a color.
  A user interface shows several texts side by side, and could only tell them apart by their title.

  - **`legal\LegalDocument`** — `$color` and `$icon`, from the `HasColor` and `HasIcon` traits. They belong to the text, not to its versions :
    changing them asks nobody to read again.

  The wiki (`wiki/{fr,en}/oihana/legal.md`, `thesaurus.md`) says it.

- **2026-12-29** — **Who has not answered to a text yet, and the reminder they are sent** — feat(legal): describe who a text waits for, and the reminders.
  The answers were kept, but nothing told who had given none : who follows a text could neither see it, nor remind them.

  - **`legal\LegalRecipient`** (new, a `User`) — `$pending`, `$agreement`, `$reminder`, `$remindable` : where a person is with one text. They
    are computed when the list is read, never stored ;
  - **`legal\LegalReminder`** (new, an `InformAction`) — `$object`, the versions that waited. Who asked for it, when, and what became of the
    mail are the `agent`, `startTime` and `actionStatus` of an action ;
  - **`constants\LegalReminderStatus`** (new) — failed, pending, sent.

  The wiki (`wiki/{fr,en}/oihana/legal.md`) says it. Its table of the classes, cut in two by an empty line, is whole again.

- **2026-12-29** — **What a person answered to a text** — feat(legal): keep who read or accepted a text.
  The texts and their versions were described, but not who read them : an application could neither ask, nor stop asking.

  - **`legal\LegalAgreement`** (new, an `Action`) — `$document`, `$object` (the version, hydrated as a `LegalDocumentVersion`), `$version`,
    `$inLanguage`, `$sha256`. Who, when, what and with which application are the `agent`, `startTime`, `additionalType` and `instrument` of
    an action ;
  - **`legal\LegalDocument`** — `$agreement`, `$pending`, `$blocking` : what the text is for the person who reads. They are computed when it
    is read, never stored, and absent of the JSON when it was read for nobody.

  The wiki (`wiki/{fr,en}/oihana/legal.md`) says it.

- **2026-12-29** — **An account tells when it may be removed, a service the state of its owner, a session that the password changed** — feat(auth): tell what becomes of an account and of its services.
  Three things a person could not be told : when a disabled account goes away, why a service that looks active is refused, and why their
  other sessions were closed after they changed their password.

  - **`auth\User`** — `$purgeAt` (`PURGE_AT`), the date from which a disabled account may be removed, null when no removal is planned ;
  - **`auth\Service`** — `$ownerStatus` (`OWNER_STATUS`), the state of the account that owns it ;
  - **`constants\ServiceOwnerStatus`** (new) — active, disabled, deleted. `UserStatus` stays what an account keeps : a removed one keeps nothing ;
  - **`constants\SessionRevocationReason`** — `PASSWORD_CHANGED`, whatever the way the password changed.

  Both properties are computed when they are read, never stored, optional, and absent of the JSON when they were not read. The wiki
  (`wiki/{fr,en}/oihana/auth.md`) says it.

- **2026-12-29** — **A text to read or to accept, and each of its versions** — feat(legal): describe the texts people read or accept.
  An application had nothing to tell the information on personal data or the terms of use it shows, nor what they said before.

  - **`legal\LegalDocument`** (new) — what stays the same : `$agreementType`, `$roles`, `$currentVersion`, `$upcomingVersion`, `$draft`,
    `$retiredAt`, `$retiredBy` ;
  - **`legal\LegalDocumentVersion`** (new) — what the text says at a given time : `$changeSummary`, `$strategy`, `$deadline`,
    `$reviewRequired`, `$validFrom`, `$validThrough`, `$publishedBy`, `$sha256`, `$cancelledAt`, `$cancelledBy`, `$cancelledReason` ;
  - **`enumerations\LegalDocumentStatus`** (new) — draft, published, replaced, cancelled, retired ;
  - **`constants\LegalAgreementType`**, **`LegalDocumentType`**, **`LegalStrategy`** (new) — the values of their fields ;
  - **`CreativeWork`** — `$headline` and `$text` take an array too : a text by language could not be read back from a base.

  They describe the texts, not who read them. The wiki (`wiki/{fr,en}/oihana/legal.md`) says it.

- **2026-12-29** — **An account tells since when it is disabled** — feat(auth): date the disabling of a user.
  `$status` said that an account is disabled, and nothing said since when : an application could not remove an account disabled long ago.

  - **`auth\User`** — `$disabledAt` (`DISABLED_AT`), the date the account was disabled, null for an active one. `Service` and
    `Application` already date theirs by the same name.

  It is optional, and absent of the JSON when it was not read. The wiki (`wiki/{fr,en}/oihana/auth.md`) says it.

- **2026-12-29** — **A session tells whether it comes from a device never seen** — feat(auth): remember the devices of a user.
  A list of sessions showed the browser of each one, and left the reader to find the one that person had never used.

  - **`auth\Session`** — `$newDevice` (`NEW_DEVICE`), told once, when the session is created ;
  - **`auth\KnownDevice`** (new) — a device a user already signed in from : `$browser`, `$os` and `$deviceType` without any version,
    `$userId`, and `$expiresAt`, the date it is forgotten. It holds neither the IP address nor the whole `User-Agent`.

  Everything is optional, and absent of the JSON when it was not read. The wiki (`wiki/{fr,en}/oihana/auth.md`) says it.

- **2026-12-29** — **A session may be read with the user it belongs to** — feat(auth): let a session carry its user.
  A list of the sessions of several people showed the key of each account, and nothing to tell who it is.

  - **`auth\Session`** — `$user` (`USER`), the user who owns the session, a `User` once hydrated. It is read from `$userId`,
    and never stored.

  It is optional, and absent of the JSON when it was not read. The wiki (`wiki/{fr,en}/oihana/auth.md`) says it.

- **2026-12-28** — **An audited action tells who ran a command, and the error that stopped it** — feat(audit): tell who ran a command.
  A command of the server writes a trace that no user signs : `AuditAction` could not hold the account that ran it, nor its error.

  - **`AuditAction`** — `$actor` (`ACTOR`), who ran the action when no user of the application did, and `$errorMessage`
    (`ERROR_MESSAGE`), the message of the error that stopped it. The user stays in `$agent`.

  Both are optional, and absent of the JSON when they were not read. The wiki (`wiki/{fr,en}/oihana/core.md`) says it.

- **2026-12-28** — **A catalogue tells whether its files are examined** — docs(medias): tell whether the files of a catalogue are examined.
  An antivirus may examine the files sent by someone who has an account, and a catalogue may do without it.

  - **`medias\MediaCatalogue`** — `$security` holds one more key, `scan`, true by default. Only its description changes, and the wiki
    (`wiki/{fr,en}/oihana/medias.md`).

- **2026-12-28** — **A catalogue may keep an image in another type** — feat(medias): tell the images a catalogue converts.
  An application that shows logos wants one light format, whatever the one people have : it could not say that a PNG is kept as a WebP.

  - **`medias\MediaConversion`** (a `StructuredValue`) — the type received (`FROM`), the type kept (`TO`), and how : `LOSSLESS`, with
    every point of the image, or a `QUALITY`.
  - **`medias\MediaCatalogue`** — `$conversions` (`CONVERSIONS`), the list of them, none when it is empty.

  It is optional, and absent of the JSON when it was not read. The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-28** — **A company has a logo for a dark background** — feat(schema): give companies a logo for a dark background.
  An application could show the logo of a customer or of a provider, but not another one where the first cannot be read.

  - **`traits\HasLogoDark`** — `$logoDark` (`LOGO_DARK`), an image of a media library, null when the logo serves for both. Composed by
    `organizations\Company` — hence by `Customer`, `Provider`, `Subsidiary` and `Affiliate` — and by `InterfaceSettings`, that had
    this property of its own.
  - **`org\schema\Organization`** and **`org\schema\Place`** — `$logo` takes an associative array too, as `org\schema\Product` does : the
    image a query projects. Some types, a school for one, are both : the two declare the same property.

  It is optional, and absent of the JSON when it was not read. The wiki (`wiki/{fr,en}/oihana/organizations.md`) says it.

- **2026-12-27** — **A user tells the photo of the identity provider** — feat(auth): tell the photo of the identity provider.
  An application that holds no photo of a person could not say that the identity provider has one, nor that the person does not want it.

  - **`auth\User`** — `$accountImage` (`ACCOUNT_IMAGE`), the address of that photo, never a copy of it, and `$accountImageHidden`
    (`ACCOUNT_IMAGE_HIDDEN`), the choice to leave it aside. The photo to show stays in `$image`.

  Both are optional, and absent of the JSON when they were not read. The wiki (`wiki/{fr,en}/oihana/auth.md`) says it.

- **2026-12-26** — **A role, a policy, a user profile and a catalogue have an icon, a folder has a color** —
  feat(schema): give roles and catalogues an icon, folders a color.
  A user interface drew the same icon for every role, and could not tell two folders of a media library apart.

  - **`auth\Role`**, **`auth\Policy`**, **`business\UserProfile`** and **`medias\MediaCatalogue`** — `$icon` (`ICON`), beside the
    color they had. A permission, which shares the flags of a role, has none.
  - **`medias\MediaFolder`** — `$color` (`COLOR`).

  Each is optional, and absent of the JSON when it was not read. The wiki
  (`wiki/{fr,en}/oihana/{auth,business,medias,thesaurus}.md`) says it.

- **2026-12-26** — **A certification, a tax rate and a price segmentation have a color and an icon** —
  feat(products): give three more classes a color and an icon.
  A user interface that lists them had nothing to draw beside their names, as it does for a product type or a term.

  - **`products\Certification`** — the certification of Schema.org, with `$color` and `$icon`. It is accepted wherever the one of
    Schema.org is, `Product::$hasCertification` among others.
  - **`products\TaxRate`** and **`products\PriceSegmentation`** — `$color` and `$icon`.

  Both are optional, and absent of the JSON when they were not read. The wiki (`wiki/{fr,en}/oihana/{products,thesaurus}.md`) says it.

- **2026-12-26** — **An application tells its logos** — feat(interface): tell the logos of an application.
  A logo written in the code of an application changes only with a release. Nothing could hold the one chosen in its data.

  - **`InterfaceSettings`** — `$logo` (`LOGO`), `$logoDark` (`LOGO_DARK`), the one shown on a dark background, and `$emailLogo`
    (`EMAIL_LOGO`), the one at the head of the e-mails. Each is an `ImageObject` of the media library.

  Each is optional. The wiki (`wiki/{fr,en}/oihana/core.md`) says it.

- **2026-12-26** — **A field that takes a media names the rule it follows** — feat(medias): name the property of a field that takes a media.
  A write surface told that a field holds a text or a boolean. For an icon it could say `media`, not which media may be chosen :
  the catalogues, the types of file and the weight are the rule of a property.

  - **`constants\Write::PROPERTY`** (`property`) — the key of that property, `categories.icon`. Absent when the field takes no media.
  - `ThesaurusScheme::$writes` documents it, and the value `media` of `type`.

  The wiki (`wiki/{fr,en}/oihana/{medias,thesaurus}.md`) says it.

- **2026-12-26** — **A property tells what it holds, and which of its media it no longer takes** —
  feat(medias): tell what a property holds and which types have one.
  The rules of a property may be narrowed while resources use it : the media already linked stay. Nothing could say how many,
  nor why, nor that a property is shown by no resource at all.

  - **`MediaProperty`** — `$mediaCount` (`MEDIA_COUNT`), `$trashCount` (`TRASH_COUNT`), `$unadmittedCount` (`UNADMITTED_COUNT`),
    `$unadmittedReasons` (`UNADMITTED_REASONS`), how many by reason, and `$declared` (`DECLARED`), whether a resource shows it.
  - **`MediaResourceType`** — a type of resource that holds media : its key, its labels, its `path` (`PATH`), and its `fields`
    (`FIELDS`), the properties its resources show. An application declares it in its code.
  - **`MediaAttachment`** — `$reasons` (`REASONS`), why the property no longer takes the media ; `$resource` (`RESOURCE`) and
    `$resourceType` (`RESOURCE_TYPE`), where the media is used.
  - `issues` tells what is wrong with the property itself, no longer with its catalogues alone.

  All are worked out when they are read, never stored. The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-26** — **A thesaurus term has an icon** — feat(thesaurus): give the terms an icon.
  A term had a color to be drawn with, and nothing else. `image` of schema.org is a picture of the thing itself, not the sign
  a list draws beside its name.

  - **`HasIcon`** (`icon`, `ICON`) — an `ImageObject` of the media library, with its type of file, its size and its copies.
    The same image may be the icon of several terms.
  - On `ThesaurusTerm`, so on `DeliveryMethodTerm` and `DeliveryRouteTerm` too, on `ProductCategoryTerm`,
    `ProductPriceCategoryTerm`, `ThesaurusScheme`, `ThesaurusDomain` and `ProductType`. The line of a document keeps its
    color alone.

  It is optional : a term read without it does not show it. The wiki (`wiki/{fr,en}/oihana/{thesaurus,products}.md`) says it.

- **2026-12-25** — **A media library tells what is published at once, and what leaves with its resource** —
  feat(medias): tell what is published at once and what leaves with its resource.
  Three things could not be said : that the files of a catalogue are public as soon as they are sent, what becomes of the
  photos of a book once the book is removed, and which of them were sent for that book.

  - **`MediaCatalogue::$autoPublish`** (`AUTO_PUBLISH`) — a file is published as soon as it is sent.
  - **`MediaProperty::$onRemove`** (`ON_REMOVE`) — what becomes of a media the property lets go : `keep`, `trash` or `purge` ;
    **`$required`** (`REQUIRED`) — it is never emptied, only replaced ; **`$system`** (`SYSTEM`) — the application needs it.
  - **`MediaAttachment::$own`** (`OWN`) — the file was sent for this resource, rather than chosen among those of the library.

  Each is optional : a record written before does not have it. The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-25** — **A video tells its subtitles** — feat(medias): tell the subtitles of a video.
  A library may keep a text track beside a video, one for each language. `companions` says where these files are, not how a
  player gets them, and `caption` is a text of schema.org.

  - **`subtitles`** (`SUBTITLES`) on every type of media — a list of `MediaObject` of schema.org, each with `inLanguage`, `name`,
    `encodingFormat` and `contentUrl`. Worked out when the media is served, never stored.
  - `companions` documents the `inLanguage` and the `name` of a text track.

  The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-25** — **A catalogue tells the sites whose media it takes** — feat(medias): tell the sites whose media a catalogue takes.
  A video published on another site may be a media of a library without its file : `nature` says `embedded`, `embedUrl` where
  it is. `mimeTypes` cannot tell which sites a catalogue takes, since such a media has no type of file.

  - **`MediaCatalogue::$embeds`** (`EMBEDS`) — the names of these sites, none when the list is empty.
  - `unadmittedCount` counts the media of a site the catalogue no longer takes too, and `source` holds the site of an
    `embedded` media with its identifier there. Neither changes its type.

  The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-25** — **A folder tells how many files wait for it** — feat(medias): tell how many files wait for a folder.
  A file sent through a share link waits apart until it is examined, or until someone lets it in. To show which folders have
  some, an application had to ask for the files of each folder.

  - **`MediaFolder::$pendingDeposits`** (`PENDING_DEPOSITS`) — how many wait or are held ; one refused is not counted. Worked
    out when the folder is served, never stored.

  The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-24** — **A file deposited through a share link** — feat(medias): tell a file deposited through a share link.
  Someone without an account may send files to a folder of a library. Their file is not a media yet : it waits apart until
  it is examined, so that nothing shows it by mistake.

  - **`MediaDeposit`** — the file, its link, its folder, where it stands (`status`, `reason`, `examined`, `threat`) and the
    `media` it became. It extends the `MediaObject` of schema.org, not the one of the library : it is not taken for a media.
  - **`MediaShareLink`** — `files`, `bytes`, `maxFiles` and `maxTotalBytes` : what a link of deposit took, and its caps.
  - **`role`** (`ROLE`) moves from `MediaShare` to `HasMediaShareTerms` : a link has one too, `view` or `deposit`.
    `MediaShare::ROLE` stays.
  - **`depositedBy`** (`DEPOSITED_BY`) on every type of media — the email address of who sent it, which is personal ;
    `provenance` is then `deposited`.
  - **`MediaShareEvent::$deposit`** — the deposit a line of the journal is about — and **`MediaShareEvent::$reason`**, why
    it was refused : the line lasts longer than the deposit.
  - The `security` of a catalogue documents `deposit`, and three keys it did not name : `canDownload`, `closedFolders`,
    `passwordRequired`.

  The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-24** — **A catalogue tells what is made on the spot in it** — feat(medias): tell what a catalogue offers to record.
  Taking sounds does not mean offering a microphone : a catalogue of music takes sound files and records none. An
  application had nothing to read to tell them apart, nor to know when to stop a recording.

  - **`MediaCapture`** (a `StructuredValue`) — a recording offered on the spot : its `additionalType` (a voice, a film, a
    photo) and **`maxDuration`** (`MAX_DURATION`), the longest one, in seconds.
  - **`MediaCatalogue::$captures`** (`CAPTURES`) — the list of them, none when it is empty. It says what to show, never what
    is taken : the types of file and their weight stay those of `mimeTypes` and `maxBytes`.

  The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-24** — **A media tells what its publication gives** — feat(medias): tell what the publication of a media gives.
  `datePublished` says when a media was published, not whether it is still read without an account : its catalogue, its
  folder, the trash or the end of its rights may stop it. An application that wrote the answer on a media lost it : a
  property the class does not declare is not in its JSON.

  - **`publication`** (`PUBLICATION`) — `public`, `paused` or `none`. Worked out when the media is served, never stored. No
    property of schema.org tells it.

  Declared by `HasMediaRecord`, for every type of file. The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-23** — **A media tells the files kept with it** — feat(medias): tell the files kept with a media.
  A PDF, a video or a sound has no picture of its own. A library may keep one beside the file, without making it a media :
  the record of the media then says where it is. An application that wrote this list on a media lost it : a property the
  class does not declare is not in its JSON.

  - **`companions`** (`COMPANIONS`) — a list of maps, each with its `role`, its checksum, its type, its size and, for an
    image, its dimensions. No property of schema.org tells it : `associatedMedia` names media of their own.

  Declared by `HasMediaRecord`, for every type of file. The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-23** — **A media tells its pages and its waveform** — feat(medias): tell the pages, the waveform and the exact length of a media.
  An application that wrote them on a media lost them : a property the class does not declare is not in its JSON.

  - **`numberOfPages`** (`NUMBER_OF_PAGES`) — the number of pages of a document, as schema.org names it on a `Book`.
  - **`peaks`** (`PEAKS`) — the waveform of a sound : numbers from 0 to 1, at equal steps from its start to its end. No
    property of schema.org tells it.
  - **`duration`** of the `MediaObject` of schema.org takes a decimal number too : `192.4` became `192`, with a warning of PHP.

  Both properties are declared by `HasMediaRecord`, for every type of file : a media read in part, without its type, loses
  nothing. The wiki (`wiki/{fr,en}/oihana/medias.md`) says them.

- **2026-12-23** — **A service account tells the API it belongs to** — feat(auth): tell the API a service belongs to.
  `Service::$domain`, the identifier of the API, as on a `Permission`. An application that read it on a `Service` lost it :
  a property the class does not declare is not in its JSON. The constant is `Service::DOMAIN`.

- **2026-12-23** — **A folder of a media library tells what closing it would do** — feat(medias): tell what closing a folder would do.
  `MediaFolder::$closing`, a map of numbers : how many media the closing would hide, how many shares it would pause…
  Computed for a reader who asks for it, never stored. An application that wrote it on a `MediaFolder` lost it : a property
  the class does not declare is not in its JSON. The constant is `MediaFolder::CLOSING`.

- **2026-12-23** — **A class for each resource of a media library** — feat(medias): a class for each resource of a media library.
  The storages, the catalogues and the properties of a library had their class ; its media, its folders, its links, its
  shares and its journals had none, and their property names were left to each application.

  - **One class per type of file** — `ImageObject`, `VideoObject`, `AudioObject`, each after the class of schema.org of the
    same name ; `MediaObject`, the default one ; `DocumentObject`, `PdfObject`, `ArchiveObject`. A `SchemaResolver` chooses
    it by `additionalType`. All of them take every property of a media (`HasMediaRecord`) : a media read in part, without
    its type, loses nothing.
  - **`MediaFolder`** (a `Collection`), **`MediaAttachment`** (the link between a resource and a media), **`MediaShare`**,
    **`MediaShareLink`**, **`MediaShareEvent`** (an `Action`), **`MediaHistoryAction`** (a `CheckAction`).
    ⚠️ `MediaShareLink::$password` and `$salt` are secrets : an application reads them, and never serves them.
  - **`HasMediaPlace`**, **`HasMediaRecord`**, **`HasMediaShareTerms`** (`xyz\oihana\schema\medias\traits`) — what several
    of these classes share, written once.
  - **`MediaProperty::$author`, `$issues`** and **`MediaStorage::$author`** — read by an application, dropped by the
    constructor until now.
  - The property names, in the traits of `constants/traits/medias/`, gathered in `Oihana`.

  The wiki (`wiki/{fr,en}/oihana/medias.md`) lists the classes, and says how to choose the one of a media.

- **2026-12-21** — **A catalogue may let a link out to a closed folder** — docs(medias): tell the links a catalogue lets out to a closed folder.
  A closed folder is read only by the people it is shared with. A catalogue may now let a personal link open one.

  - **`MediaCatalogue::$security`** — `external` takes a third value, `closed` : a share link made for one person, to a closed
    folder. Neither `link` nor `code` lets such a link out.
  - A third key, `notifyManagers` : whether the other people who manage the folder receive an email when one of them makes a
    link to it, or resumes one. It is false by default.

  Only the documentation and the type of the property change ; the wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-21** — **A catalogue may let a link out to one person only** — docs(medias): tell the two kinds of link a catalogue lets out.
  `MediaCatalogue::$security` named one way out, `link`. Its documentation now names `code` too : a share link made for one
  person, who opens it with a code sent to his email address. Only the documentation changes ; the wiki
  (`wiki/{fr,en}/oihana/medias.md`) says what each one opens.

- **2026-12-21** — **A catalogue tells what of it may leave** — feat(medias): a catalogue tells what may reach someone without an account.
  A media library may share a folder or a file with someone who has no account, catalogue by catalogue : nothing told a
  client which ones let it.

  - **`MediaCatalogue::$security`** (`SECURITY`) — a map : `external`, the ways out the catalogue lets (`link`), and
    `maxExpires`, the most days such a share lasts. The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-21** — **A user tells the permissions he inherits** — feat(auth): a user tells the permissions he inherits.
  When a role inherits from another one, the permissions of the latter appear neither in the `permissions` of the user nor
  in those of his roles : a client that builds its menu from them hid what the user may in fact open.

  - **`User::$inheritedPermissions`** (`INHERITED_PERMISSIONS`) — a list of `Permission`, apart from `permissions` :
    computed when the user is read, never stored ; null when the reader does not tell them.
    The wiki (`wiki/{fr,en}/oihana/auth.md`) says it.

- **2026-12-19** — **A catalogue and a storage count their trash** — feat(medias): a catalogue and a storage count their trash.
  A media thrown away stays in its catalogue until it is purged : a count that took it in announced media a listing
  of the catalogue no longer shows, and nothing told what purging the trash would free.

  - **`trashCount`** (`TRASH_COUNT`) and **`trashBytes`** (`TRASH_BYTES`) on `MediaCatalogue` and `MediaStorage` — as
    measured : the media in the trash, and the bytes their files take.
  - **`HasMediaUsage`** (`xyz\oihana\schema\medias\traits`) and **`MediaUsageTrait`** (its constants) — the four
    measures of the room of a catalogue or a storage, `mediaCount`, `trashCount`, `trashBytes`, `usedBytes`, are written
    once and shared by the two classes. `MediaCatalogueTrait` and `MediaStorageTrait` use `MediaUsageTrait` : their
    constants, and those of `Oihana`, answer as before.
  - **`mediaCount`** is now read out of the trash, on both : the media a listing shows. **`usedBytes`** keeps the trash,
    the room the files take until they are purged. Only the documentation of the two fields changes ; the wiki
    (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-18** — **A catalogue counts the media its types no longer take** — feat(medias): a catalogue tells how many of its media it no longer takes.
  A type removed from the rules of a catalogue leaves its media there : they are still read and still linked, but a
  client could not tell how many are left to move, throw away, or take again.

  - **`MediaCatalogue::$unadmittedCount`** (`UNADMITTED_COUNT`) — as measured, beside `mediaCount` : the media of the
    catalogue whose type it no longer takes, out of the trash.

### Changed

- **2026-12-24** — **A share link says what it opens with its `additionalType`** — refactor(medias): name what a share link opens with its additionalType.
  Every other resource of a media library names its kind with the `additionalType` of `Thing` ; a link alone had a `type`.

  - ⚠️ **`MediaShareLink::$type`** and **`MediaShareLink::TYPE`** are removed : write `additionalType`
    (`Schema::ADDITIONAL_TYPE`). The values stay `folder` and `media`. A link stored with a `type` loses it when it is
    read : rename the property in the database first. No released version holds this class.
  - `Oihana::TYPE` stays, for the other classes that have a `type`.

  The wiki (`wiki/{fr,en}/oihana/medias.md`) says it.

- **2026-12-23** — **A media keeps its whole numbers, and takes raw projections** — feat(medias): a class for each resource of a media library.
  The types only widen : what was accepted still is.

  - **`MediaObject::$bitrate`, `$contentSize`, `$height`, `$width`** — `null|int|float` instead of `?float`. A size read as
    `1200` became `1200.0`, and a reader that asked for a whole number did not find it. ⚠️ A whole number given to them now
    comes back as an `int`.
  - **`MediaObject::$duration`** — takes a text in the ISO 8601 format (`PT1M30S`) and a `Duration`, as well as a number.
    ⚠️ A number written as a text (`'90'`) now stays a text.
  - **`Thing::$owner`** — takes an array, the raw projection of a join, as `author` already did.
  - **`CreativeWork::$copyrightHolder`** — takes a text, the name of the holder.
  - **`ImageObject::$exifData`** — takes a `PropertyValue` or a list of them.
  - **`$thumbnail`** of `ImageObject`, `VideoObject` and `AudioObject` — takes a list ; the three have the same type.

## [1.5.0] - 2026-12-18

What this version brings, in short :

- **A media library described as data** — the new `xyz\oihana\schema\medias` namespace : `MediaStorage`,
  `MediaCatalogue`, `MediaSize`, `MediaProperty`, and `constants\Write`, the keys of a write surface.
- **The write surface of a registry** — `ThesaurusScheme` gains `writes` (per verb, then per field) and `termType`.
- **Business documents that say more about their lines** — the delivery note and the order of a line, its cost and
  purchase prices, the price components the document prints, what is left to pay on an invoice, what became of a
  mirrored document in its source, `datePublished`, the `RECEIVED` status, `QuantityOrigin`.
- **Buying prices in the unit of the selling tariff** — `PriceType::BUYING_NET`, `BUYING_DISCOUNTED_CONVERTED`.
- **Meetings** — the `xyz\oihana\schema\appointments` namespace (`Appointment`, `MeetingReport`, `FollowUp`), the
  availability of an account, `PlanAction::$scheduledTime`.
- **Statistics** — `StatisticsSummary`, `SellerStatistics`, `SalesObjectives`, the receivables of a customer, the
  cost of what was delivered and not invoiced.
- **Products** — `ApplicableResource` and `Product::$hasApplicableResource`.
- **Hydration** — every class union also accepts `array`, a list of bare references survives the way back in, each
  party of a document is read back as the class that names it, `termClassOf()`.

⚠️ **Breaking** — read the entries marked so before upgrading : a meeting is one `Appointment` (`CustomerAppointment`
and `InternalMeeting` removed, its counterpart keyed `about`, `assignedCompany` removed), `choise` is spelled `choice`
without an alias, and `CreativeWork::$author` changed its declared type.

### Added

- **2026-12-18** — **The media library as data: storages, catalogues, sizes, media properties** — feat(medias): the resources of a media library managed as data.
  A media library whose storages and catalogues are written in a configuration file can only be changed by editing that
  file and deploying it. Kept as documents instead, they are created, labelled, tuned and archived by a command or
  through an API — and a client needs their shape, their write surface and what its caller may do with them.

  - **`MediaStorage`** (`Intangible`) — where files are kept: `driver`, `root`, `cache`, `secret` (the name of the
    setting holding the credentials, never the credentials), `minFreeBytes`, `alertFreeBytes`; as measured,
    `totalBytes`, `freeBytes`, `usedBytes`, `mediaCount`; `catalogues`; `writes`, `can`.
  - **`MediaCatalogue`** (`Collection`) — a collection of media sharing their rules: `mimeTypes`, `maxBytes`,
    `maxPixels`, `maxTotalBytes`, `duplicates`, `photoData`, `storage` (a key, a projected array or a hydrated
    `MediaStorage`), `trashDays`, `public`, `sizes`, `formats`, `quality`, `copies`, `order`; as measured, `usedBytes`,
    `mediaCount`; `writes`, `can`.
  - **`MediaSize`** (`StructuredValue`) — a named size of the copies: `name`, `width`, `height`, `fit`.
  - **`MediaProperty`** (`Intangible`) — a property of a type of resource holding media: `resource`, `catalogues`,
    `max`, `mimeTypes`, `maxBytes`, `minWidth`, `minHeight`, `photoData`.
  - Storages and catalogues carry `color`, `protected` and `system` through `HasProtectedResource`, like the roles and
    the permissions.
  - **`writes` and `can` stay plain arrays**: `writes` (what a write honors, per verb then per field, the same for
    everyone) speaks through the presence of its keys — an empty verb has no body, an empty map is a read-only
    resource —, a meaning an object dropping its empty fields would lose; `can` (what this caller may do) is a map of
    booleans. Same contract as `ThesaurusScheme::$writes`.
  - **`constants\Write`** — the keys of a write descriptor (`TYPE`, `REQUIRED`, `ERASABLE`, `DEFAULT`), so a library
    building a `writes` map needs no constant of its own.
  - **Constants:** `constants\traits\medias\{MediaStorageTrait,MediaCatalogueTrait,MediaSizeTrait,MediaPropertyTrait}`,
    gathered in `MediasTrait` and in `Oihana`.
  - **Docs:** `wiki/{en,fr}/oihana/medias.md`, and the namespace in the indexes.
  - **Tests:** `MediaStorageTest`, `MediaCatalogueTest`, `MediaSizeTest`, `MediaPropertyTest`, `WriteTest` — defaults,
    constants and their aggregation, constructor, hydration of the storage, the sizes and the catalogues, an empty
    `writes` kept, a `writes` map kept verbatim through `jsonSerialize()`.

- **2026-11-06** — **The net buying price, in the buying unit** — feat(prices): the net buying price joins the buying chain.
  The net buying price was stated converted only (`BUYING_NET_CONVERTED`), while the buying chain that computes it —
  next to the discounted price, from the same supplier variations — speaks the buying unit, and hands its prices to
  the step that converts them as components. Without a type of its own in the buying unit, the net price could not
  travel from one to the other.

  - **`PriceType::BUYING_NET`** (`https://schema.oihana.xyz/BuyingPriceNet`) — the net buying price (supplier
    variations applied, before any buying margin), in the buying unit, like `BUYING_REFERENCE` and
    `BUYING_DISCOUNTED`. `BUYING_NET_CONVERTED` is the same price in the unit of the selling tariff.
  - ⚠️ Beside the discounted price it reveals the buying margin — the guard belongs to the consumer.
  - **Tests:** `PriceTypeTest` — the value, `includes()`, distinct from its converted twin.

- **2026-11-06** — **Two buying prices in the unit of the selling tariff** — feat(prices): the discounted and the net buying prices, converted.
  An offer stated its buying prices in the buying unit — a cubic metre, a package — while a line of a document is
  priced in the unit of the selling tariff, a metre or a square metre. A reader wanting the purchase price or the
  cost of a line had to redo the unit conversion the offer had already done, and the net buying price — the
  supplier discounts applied, before any buying margin — was stated nowhere.

  - **`PriceType::BUYING_DISCOUNTED_CONVERTED`** (`https://schema.oihana.xyz/BuyingPriceDiscountedConverted`) — the
    discounted buying price (buying margin and supplier variations applied), in the unit of the selling tariff.
  - **`PriceType::BUYING_NET_CONVERTED`** (`https://schema.oihana.xyz/BuyingPriceNetConverted`) — the net buying
    price (supplier variations applied, before any buying margin), in the unit of the selling tariff.
  - 🔑 No fee in either : the fees keep their own components. ⚠️ Beside one another the two reveal the buying
    margin — the guard belongs to the consumer.
  - **Tests:** `PriceTypeTest` — the two values and `includes()`.

- **2026-11-05** — **A document line says what its goods cost** — feat(documents): a line states its cost price and its purchase price.
  A line stated its selling price and its amount, but nothing of what its goods cost the operator selling them :
  the margin of a line, of a document, could not be read from it.

  - **`HasLineCosts`** (new trait) — **`costPrice`** (→ `MonetaryAmount`), the cost of the whole line ;
    **`unitCostPrice`** and **`unitPurchasePrice`** (→ `UnitPriceSpecification`), the cost price and the purchase
    price of one unit, in the unit the selling price of the line is stated in. A reader works out the margin —
    `subtotal − costPrice` —, its rate and its coefficient, and sums the lines for the document.
  - 🔑 The cost of the whole line is stated, never left to unit price × quantity : goods sold by the package, a
    flat fee, a cost corrected at invoicing all break the product. Named as in `HasTradingMeasures` : `costPrice`
    is an amount wherever it is met.
  - 🔑 Absent unless stated, and absent is not zero : a zero is a cost the source states, an absent key says no
    cost is known or disclosed. ⚠️ Confidential by nature — the guard belongs to the consumer.
  - **`BusinessDocumentLine`** composes the trait ; **`HasLineCostsTrait`** (new) carries the `COST_PRICE`,
    `UNIT_COST_PRICE` and `UNIT_PURCHASE_PRICE` constants, composed by the line and by `DocumentsTrait`.
  - **Docs:** `wiki/{fr,en}/oihana/business-documents.md` — the three properties in the `BusinessDocumentLine` entry.
  - **Tests:** `BusinessDocumentLineTest` — the constants and their match with the trading measures, a raw row, the
    resolved classes, the keys absent from a line that does not state them, a zero cost kept.

- **2026-11-04** — **A document line says which delivery note shipped it and which order it comes from** — feat(documents): a line names its delivery note and its order.
  An invoice settling several delivery notes is commonly printed note by note, each block under the heading of
  its note, then order by order within a note. The invoice listed its notes and its orders, but a line could not
  say which of them it belongs to : sorted in the printed order, an invoice still left a reader unable to tell
  where a block begins.

  - **`BusinessDocumentLine::$referencesDeliveryNote`** (→ `DeliveryNote`) and **`$referencesOrder`**
    (→ `PurchaseOrder`) — the note that shipped the line, and the order it comes from. A reader groups the
    consecutive lines sharing a note, and reads the heading of each block from `Invoice::$referencesDeliveryNote`.
  - ⚠️ The two are read together : one order can be delivered by two notes, and one note can deliver two orders.
  - 🔑 Absent unless stated — a quote line or an order line has no note, and serializes without the keys. A bare
    key is left as read, a joined row resolves into its class, as on `DeliveryLine`.
  - **`BusinessDocumentLineTrait`** — the `REFERENCES_DELIVERY_NOTE` and `REFERENCES_ORDER` constants, with the
    same values as on `InvoiceTrait`.
  - **Docs:** `wiki/{fr,en}/oihana/business-documents.md` — the two properties in the `BusinessDocumentLine` entry.
  - **Tests:** `BusinessDocumentLineTest` — the constants and their match with `Invoice`, a bare key, a raw row,
    the resolved classes, the keys absent from a line that does not state them.

- **2026-11-04** — **A line price says which of its components the document prints** — feat(documents): a line price says which of its components the document prints.
  A source may fold a discount into the price it prints : the customer reads a single net price, while the list
  price and the discount it was reached from stay on record. A line could carry both truths, but not tell them
  apart : its price hydrated into the schema.org classes, which have no room for the difference and dropped any
  key saying it.

  - **`xyz\oihana\schema\business\documents\UnitPriceSpecification`** — the schema.org class plus **`printed`** :
    whether the document the customer receives prints the component. 🔑 **Its absence means it is printed** ; only
    a component left out says so, with `false`, and an unmarked component serializes without the key.
  - **`xyz\oihana\schema\business\documents\CompoundPriceSpecification`** — the schema.org class, its
    `priceComponent` hydrated into the class above. `BusinessDocumentLine::$price` now hydrates into it.
  - 🔑 Both keep their parents' short names : a line price and its components serialize with the same `@type` as
    before. Their `@context` becomes `https://schema.oihana.xyz`, as for every class of the namespace.
  - **`UnitPriceSpecificationTrait`** — the `PRINTED` constant, also reachable as `Oihana::PRINTED`.
  - **Docs:** `wiki/{fr,en}/oihana/business-documents.md` — the two classes in the catalog, and the price of
    `BusinessDocumentLine`.
  - **Tests:** `UnitPriceSpecificationTest`, `CompoundPriceSpecificationTest` (new) — the flag, its absence when
    printed, the `@type` kept ; `BusinessDocumentLineTest` — a line keeps its unprinted components.

- **2026-11-03** — **An invoice says how much is left to pay, and the day it was read** — feat(documents): an invoice says how much is left to pay, and when it was read.
  An `Invoice` could say whether it was paid (`paymentStatus`) and when it was due (`paymentDueDate`), but not
  how much was still owed, nor when that was true. The invoice does not change once issued ; its payment does,
  and an amount left to pay without the day it was read cannot tell a reader whether it still holds.

  - **`Invoice::$totalPaymentDue`** (`MonetaryAmount`, the schema.org name) — what is left to pay, as the source
    stated it. 🔑 Not `DocumentTotals::$balanceDue`, a figure of the document (the total less the prepaid
    amount) that does not move once issued : this one moves with every payment, and may be negative.
  - **`Invoice::$paymentStatusDate`** — the day the state of payment was read at its source, dating
    `paymentStatus`, `paymentDueDate` and `totalPaymentDue` together. Named after `sourceState` /
    `sourceStateDate`.
  - **`PaymentStatusType` carries its five terms as constants** — `PAYMENT_AUTOMATICALLY_APPLIED`,
    `PAYMENT_COMPLETE`, `PAYMENT_DECLINED`, `PAYMENT_DUE`, `PAYMENT_PAST_DUE`, the schema.org URL of each term,
    as `ReservationStatusType` and `EventStatusType` do. A status was written until now with the name of a
    member class (`org\schema\enumerations\status\PaymentComplete`), a value a consumer outside PHP could only
    read as a PHP namespace. The member classes stay.
  - **Docs:** `wiki/{fr,en}/oihana/business-documents.md` — the two properties on `Invoice`, and the example
    written with the constant. Its output is now the one the exporter writes : it also carries the four
    properties declared `= null` by default (`authority`, `sourceState`, `sourceStateDate`,
    `totalsAccuracy`), which the comment had left out.
  - **Tests:** `PaymentStatusTypeTest` (new) — each member serializes to the term its constant names ;
    `InvoiceTest` — the two constants, hydration of `totalPaymentDue`, the four properties of payment serialized
    together or not at all.

- **2026-10-15** — **A mirrored order can say it was settled at the counter, or returned** — feat(documents): an order a source settled at the counter or returned says so.
  Two cases the four first reasons could not tell, and filed under `REMOVED` : an order the source turned into a
  counter sale — the goods left with the buyer, with a delivery note number but no delivery note to cite — and an
  order the source turned into a return — the goods came back, or a credit note was issued against it. `REMOVED`
  said « gone » of documents that had only changed their kind.

  - **`BusinessDocumentSourceState::COUNTER_SALE`** and **`::RETURNED`**. 🔑 `COUNTER_SALE` is kept apart from
    `DELIVERED` on purpose : `DELIVERED` promises a delivery note citing the order, `COUNTER_SALE` says there is
    none to look for. « Delivered, one way or another » reads both.
  - **Docs:** `wiki/{fr,en}/oihana/business-documents.md` — the two reasons beside the four.
  - **Tests:** `BusinessDocumentSourceStateTest` — the six values and `includes()`.

- **2026-10-15** — **A mirrored document can say what became of it in its source** — feat(documents): a mirror says why it stopped being refreshed.
  A mirror (`authority = MIRRORED`) is refreshed by reading its source again. When the source moves the document
  elsewhere — an order delivered and archived, a quote turned into an order, a row recreated under another
  identity — the copy is no longer read, and nothing in it says so : it keeps telling the state of its last
  reading. A list of orders then shows an order delivered last week as one still in progress.

  - **`BusinessDocumentSourceState`**, a new enumeration of the four reasons a harvester can observe :
    `DELIVERED` (a delivery note cites the order), `CONVERTED` (an order cites the quote), `REPLACED` (another copy
    carries the same number), `REMOVED` (nothing else tells). 🔑 No value says « current » : **the absence does**,
    for a copy read on the last refresh as for a document of ours.
  - **`BusinessDocument::$sourceState`** and **`$sourceStateDate`** — the reason, and the day the harvester noticed
    it (not the day the source moved the document, which the copy cannot know). Both default to `null`, so a
    document read before they existed is current.
  - Orthogonal to `status`, the lifecycle the document states about itself, and to `authority` : only a mirror has
    a source to leave.
  - **Docs:** `wiki/{fr,en}/oihana/business-documents.md` — the property and its enumeration.
  - **Tests:** `BusinessDocumentSourceStateTest` (the four values, `includes()`), `BusinessDocumentTest` (the two
    constants, absent on a current document, hydrated with its date beside the status). Three mutations — either
    default removed, a constant misspelt — each turn the suite red.

- **2026-10-14** — **A delivery line can be hydrated** — feat(documents): a delivery line can be hydrated.
  `hydrateDeliveryLine()` joins the family of `hydrateDocumentLine()`,
  `hydrateAdjustment()` and `hydrateDocumentTotals()` : it takes a single
  `DeliveryLine` payload or a list of them, and builds each through
  `Reflection::hydrate()` so the attributes the class declares are honored — the three
  quantities it reconciles (`orderedQuantity`, `deliveredQuantity`,
  `backorderQuantity`) and the `weight` and `volume` it takes from
  `HasPhysicalMeasures` come out as `QuantitativeValue` instead of staying raw arrays.

  🚨 **The list shape is the whole reason it exists.** `DeliveryLine` descends from
  `Thing`, so a constructor-based hydration folds a whole list into a **single**
  object : `$lines[0]->position` then answers nothing, and nothing is raised anywhere.
  A consumer had no way out — chaining an array alteration with a hydration is read as
  two steps applied one after the other to the whole value, not as one applied to each
  element.

  🔑 An **empty list stays an empty list**, where the rest of the family answers
  `null` : « this note has no line » is an answer, and a consumer mapping over the
  value deserves the empty list it can map over. A **bare reference survives** inside a
  list, and the keys stay gap-free — a filtered list left with holes serializes as a
  JSON object.

  🔑 **The `item` union needs no help, and that was measured rather than assumed** :
  `Reflection::hydrate()` resolves `Product|Service` from the payload's `@type` on its
  own. The function first delegated it to `hydrateDocumentLineItem()`, like its
  neighbour ; a mutation removing that delegation changed nothing, so it was left out
  rather than kept as a line that looks load-bearing and is not.

  ⚠️ **Nothing else moved.** No class is touched, no existing helper is modified : the
  function is added beside its siblings, so no consumer behaves differently until it
  calls it.

### Changed

- **The quality choice of a product is spelled `choice`, not `choise`** —
  fix(products): the quality choice is spelled choice, not choise (2026-09-21).
  `choise` is not an English word : the noun is *choice*, and *choose* is the verb. The constant
  `ProductAdditionalProperty::CHOISE = 'choise'` becomes `ProductAdditionalProperty::CHOICE =
  'choice'`, and the property `ProductProperty::$choise` becomes `ProductProperty::$choice`.

  ⚠️ **Renamed without an alias.** An alias keeping `'choise'` would leave the typo valid —
  `ProductAdditionalProperty::includes( 'choise' )` would still answer `true`, and `Product::__set()`
  would still accept it — while an alias taking `'choice'` would no longer be an alias. A consumer
  that stored `choise` as a `propertyID` has to rewrite it.

### Fixed

- **The `@since` annotations of the unreleased work name 1.5.0**, not 1.4.0 — that version was
  tagged on 2026-08-19 and none of this is in it. Corrected on `ApplicableResource` (the class, its
  constants trait and its hydration helper), on `Product::$hasApplicableResource` which named no
  version at all, and on `StatisticsSummary` and its constants trait.

  ⚠️ **Nine other annotations were checked and left alone** : the properties `BusinessDocument`
  and `BusinessDocumentLine` gained — `assignedSeller`, `authority`, `totalsAccuracy`, `volume`,
  `weight`, `freeReason`, `includedInTotal`, `section`, `technicalNote` — were all introduced
  before the tag, and their `1.4.0` is right.

### Added

- **What was delivered and not invoiced has its purchase cost** —
  feat(statistics): what was delivered and not invoiced carries its purchase cost (2026-09-25).
  `HasUninvoicedTrade` gains `uninvoicedPurchaseCost` (constant `UNINVOICED_PURCHASE_COST`, hence
  `Oihana::UNINVOICED_PURCHASE_COST`) : the purchase cost of `uninvoicedRevenue`, under the same
  month. It is to `uninvoicedRevenue` what `purchaseCost` is to `revenue`, so the margin on the
  purchase cost over what was delivered reads from four runs a reader already has — `( revenue +
  uninvoicedRevenue ) − ( purchaseCost + uninvoicedPurchaseCost )` —, beside the margin on the cost
  price and never mixed with it ; no margin series comes with it. Transitional and a run only, like
  the three series beside it ; `SellerStatistics` and `StatisticsSummary` carry it through the trait.

  ⚠️ **Absent is not zero**, as for `uninvoicedCostPrice` : a record may carry `uninvoicedRevenue`
  without its purchase cost, when its source cannot price what was delivered or when its reader may
  not see a purchase cost, and a summary adding records with and without it falls short on the cost
  — said on the property, on `StatisticsSummary` and in the wiki.

- **A customer carries what it owes overdue** —
  feat(organizations): a customer carries what it owes overdue (2026-09-25).
  `Customer` gains `receivables` (constant `RECEIVABLES` in the customer constants trait, hence
  `Oihana::RECEIVABLES`) : a `StatisticsSummary` of the customer's receivables records, summed over
  the companies that invoice it, carried on the record itself so a list of customers can mark the
  ones in arrears without reading the statistics. Written by whoever reads the receivables, removed
  when the customer is settled — absent means nothing overdue, and an unset property is not
  serialized. `hydrateCustomer()` hydrates the block into a `StatisticsSummary`, as it does the
  address and the contact points. Wiki FR and EN updated.

- **A summary says which day it was read on** —
  feat(statistics): a summary says which day it was read on (2026-09-25).
  `StatisticsSummary` gains `observationDate` (constant `OBSERVATION_DATE` in `StatisticsSummaryTrait`),
  the date the records it adds up were read on, as an ISO 8601 date. A sum of `CustomerReceivables`
  records is a snapshot like them — true on that day and on no other — and could not say so : the
  constructor keeps only the properties a class declares, so the date was dropped without a word.
  Set on a summary of snapshots, which then carries no `year` ; left unset on a summary of a year of
  trade, which carries no reading date. Neither is serialized when unset. Wiki FR and EN updated.

  ⚠️ `OBSERVATION_DATE` already exists in `CustomerReceivablesTrait` and on the Schema.org observation
  with the same value ; a test asserts the equality, as it does for the receivables record.

- **What was delivered and not invoiced has its cost price** —
  feat(statistics): what was delivered and not invoiced carries its cost price (2026-09-24).
  `HasUninvoicedTrade` gains `uninvoicedCostPrice` (constant `UNINVOICED_COST_PRICE`, hence
  `Oihana::UNINVOICED_COST_PRICE`) : the cost price of `uninvoicedRevenue`, under the same month.
  It is to `uninvoicedRevenue` what `costPrice` is to `revenue`, so the margin over what was
  delivered reads from four runs a reader already has — `( revenue + uninvoicedRevenue ) −
  ( costPrice + uninvoicedCostPrice )` — and no margin series comes with it. Transitional and a
  run only, like the two series beside it ; `SellerStatistics` and `StatisticsSummary` carry it
  through the trait.

  ⚠️ **Absent is not zero.** A record may carry `uninvoicedRevenue` without its cost, when its
  source cannot price what was delivered : a reader then has no margin to show for it, and a
  summary adding records with and without a cost falls short on the cost — both documented on the
  property, on `StatisticsSummary` and in the wiki. `orderBacklog` gets no cost : nothing of it is
  delivered, and its cost can still move before it is.

- **A customer's record of what it owes overdue** —
  feat(statistics): a customer's record of what it owes overdue, by age of the delay (2026-09-24).
  `CustomerReceivables`, a fifth family of statistics records : one record per customer and
  company, dated by `observationDate`, carrying totals and no monthly run — a snapshot, not a year.
  Its measures live in a new trait, `HasReceivables`, with its constants trait `HasReceivablesTrait`
  (composed by `StatisticsTrait`, hence `Oihana::OVERDUE`, `Oihana::DAYS_LATE`…) : `overdue`, its
  four age buckets (`overdue1To30` to `overdueOver90`, which add up to it), `doubtful` (the part of
  it booked on doubtful accounts) and `daysLate`, the last in days (`DAY`), the others in the
  currency, tax included as the books state them — plus `numberOfDocuments`, a plain count of the
  overdue pieces. Nothing not yet due, nothing settled : the record says what is late, and a
  customer with nothing late has no record. It copies the customer's salesperson, point of sale and
  category (`CustomerReceivablesTrait` adds `CATEGORY` and `OBSERVATION_DATE` ; the two assignment
  constants come from `CustomerStatisticsTrait`, reused), so a reader groups a portfolio, a branch
  or a kind of customer without walking back to the customer. `StatisticsSummary` composes the
  trait too, for the reason it composes `HasUninvoicedTrade` — and its documentation says that
  `daysLate` is a maximum, never a sum. Wiki FR and EN gain a section with a worked example ; the
  architecture figures are regenerated.

  ⚠️ `CATEGORY` and `OBSERVATION_DATE` already exist in other constants traits with the same values ;
  PHP keeps them compatible, and a test asserts the equality so that a drift would fail loudly
  rather than at class loading.

- **A sales target carries the margin rate it is set at** —
  feat(statistics): a sales target carries the margin rate it is set at (2026-09-23).
  `SalesObjectives` gains `marginRate`, with its constant in `SalesObjectivesTrait` (hence
  `Oihana::MARGIN_RATE`). It is a `QuantitativeValue` — a value and the UN/CEFACT percent code `P1` —
  the shape `HasPricingMarkup::$pricingMarkup` already uses for a markup band, because a bare `25`
  reads as well as 25 %, 2 500 % or 0.25 and the reader has no way to tell.

  🚨 **It is deliberately not one of the ten measures.** Those are amounts : they hold a run of twelve
  values, they carry a total, and a summary adds them up term by term. A rate does none of that —
  adding the rates of a hundred records answers a number that is both wrong and entirely plausible.
  So it is a property of its own, and `StatisticsSummary` does **not** declare it : the same
  mechanism that keeps the two uninvoiced series on a summary keeps this one off it, since the
  constructor drops what the class does not declare. A reader who needs the rate of a salesperson
  reads it off one of their targets.

  What the rate is a percentage *of* stays the publisher's to state — a margin on the selling price
  and a margin on the cost describe the same sale with different numbers — and a target with no rate
  leaves the property absent rather than `0`, which would read as aiming at no margin at all. Wiki FR
  and EN updated.

- **A salesperson's record carries the trade that is not invoiced yet** —
  feat(statistics): a salesperson's record carries what is delivered and not invoiced, and what is
  ordered and not delivered (2026-09-22).
  `revenue` counts what was invoiced, so the month in progress reads short of what was actually
  delivered until its invoices are all out. Two series say how that month stands before then, in a
  new trait, `HasUninvoicedTrade`, with its constants trait `HasUninvoicedTradeTrait` (composed by
  `StatisticsTrait`, hence `Oihana::UNINVOICED_REVENUE` and `Oihana::ORDER_BACKLOG`) :
  `uninvoicedRevenue`, what was delivered and not yet invoiced, under the month of the delivery ; and
  `orderBacklog`, what is ordered and not yet delivered, under the month the delivery is planned for.
  With `revenue`, the three never overlap : a sale sits in one of them at a time, and `revenue` plus
  `uninvoicedRevenue` is what was delivered. Both are transitional — a record whose trade is all
  invoiced carries neither, absent rather than twelve zeros — and runs only, with no yearly `value`.

  `SellerStatistics` composes the trait, and so does `StatisticsSummary` : the constructor keeps only
  the properties a class declares, so a summary of salespeople's records built without them would
  have dropped both series without a word. The other families do not carry them — they are stages of
  a sale, and a sale belongs to the record of whoever made it —, nor does `SalesObjectives` : a target
  is set on what is sold, not on a stage along the way.

  The rule on `CompanyStatistics` about the ordered / delivered / invoiced variants of a period is
  rewritten to make room for them : a source publishing one variant per record still qualifies its
  series through `measurementQualifier`, while a record holding several stages at once needs a
  property for each. Wiki FR and EN updated — a section of their own, with a worked example —, and
  the architecture figures regenerated (one more constants trait, one more mixin).

  ⚠️ **The « Related constants » sentence of the wiki named neither `StatisticsSummaryTrait` nor,
  now, the new trait** ; both are added, and the French version gets the comma it was missing.

- **`BusinessDocumentStatus::RECEIVED` — the step between `SENT` and the recipient's verdict.** A
  document transmitted to its recipient is not yet known to the recipient's system ; once that
  system has received and registered it under a reference of its own, whatever happens to the
  document next happens there. `SENT` could not say that, and a consumer showing the two
  situations under one badge had to cross the status with another field to tell them apart.
  The step may be skipped : a verdict (`ACCEPTED`, `REJECTED`) observed before the reception takes
  the document from `SENT` straight to the verdict. Wiki FR and EN updated.

- **An architecture page in the wiki, drawn from the code.** `wiki/fr/architecture.md` and
  `wiki/en/architecture.md` show the library in three figures — the layers, the Schema.org types
  the Oihana layer extends (with the bridge class when there is one), the couplings between the
  Oihana domains — as SVG files under `assets/images/`, in both languages.

  The figures are not drawn by hand : `tools/generate-architecture-diagrams.php`
  (`composer schema:diagrams`) measures `src/` — class counts per namespace, `extends` clauses,
  `use` statements between sub-namespaces — and declares only the layout. A new domain or a new
  anchor shows up on the next run, in a fallback position, with a notice on `stderr` saying where
  to place it ; a file of `org\schema` importing `xyz\oihana\schema` would show on figure 1 and be
  reported. The output is deterministic, so a diff on the SVG files means the code moved.

  ⚠️ **`com\progress\schema` is left out of the figures on purpose.** The namespace is still part
  of the library today, and the README still lists it — but it is to leave `oihana/php-schema` in a
  coming version, and a figure that draws it would have to be redrawn the day it goes. The two
  storeys the page describes are `org\schema` and `xyz\oihana\schema`, and nothing else.

- **`QuantityOrigin` and `BusinessDocumentLine::$quantityOrigin`** — where the quantity of a line
  comes from : worked out by the system, or typed by someone.

  Most lines are typed, and the question does not arise. It arises the moment a line is written **as
  the consequence of another** — a treatment that comes with the timber, a service an article
  carries : its quantity is then worked out from the line it serves, and the two are bound. Four
  boards of `0.019` cubic metres each make `0.076` cubic metres of treatment, and nothing else.

  🚨 **Two rules are right, and they exclude each other.** A bound quantity that stops following
  under-bills in silence — raise the boards from four to a hundred and leave the treatment at
  `0.076`, and the document charges twenty-five times less work than will be done, with nothing on
  screen to say so. A typed quantity that gets overwritten erases a decision just as quietly :
  whoever typed the figure had measured, or agreed a lump sum. The line therefore has to remember
  which of the two it is under.

  A line is born `CALCULATED` and turns `ENTERED` on the first figure typed into it, and **does not
  come back on its own** : returning to the computed value is a gesture in its own right, and
  clearing the quantity is the usual way to ask for it.

  ⚠️ **An absent value states nothing**, and must not be read as `ENTERED` : a line written before
  the property existed says nothing about where its number came from.

  🔑 **Two values today, and the wording leaves room for a third** — a line mirrored from another
  system carries a quantity that was neither worked out nor typed here. A yes-or-no flag would have
  had to be renamed the day it has to say so.

  🔑 **It states a provenance, never a relation.** The line a computed quantity follows is named by
  the inherited `isPartOf` : the two answer different questions, and keeping them apart is what lets
  a line be bound to another without its quantity being bound to it.

- **`ApplicableResource` and `Product::$hasApplicableResource`** — what an item may **receive** : a
  service, a treatment, an option. Each possibility is a link carrying the resource (`item`), its
  rank (`position`) and whether it applies **by default** (`appliedByDefault`).

  🚨 **The flag belongs to the link, never to the resource.** The same service can apply by default
  to one item and be merely offered on another — a treatment included in the price of one board is
  an option on the next. Put on the resource itself it would read « I apply everywhere », which is
  false, and false in a way nothing shows since the resource looks perfectly ordinary. A bare list
  of resources could not say it ; that is the whole reason the class exists.

  🔑 **`item` carries a reference, not a copy of the record.** The price, the unit and the
  availability of a resource live on its own record, and a price depends on who is buying : copying
  them into the link would freeze, at the moment it is written, figures that belong to the moment it
  is read.

  ⚠️ **An absent `appliedByDefault` is not a `false`** — absent says « the source does not tell »,
  `false` says « the source says no ».

  🚨 **It does not extend `ListItem`**, which names `item` and `position` already : that class types
  `item` as `?Thing`, and PHP forbids widening the type of an inherited property to
  `null|array|Thing`. Every class here is built from an array, so an `item` unable to hold one would
  throw on the constructor path while working through reflection — the worst of both. The property
  names are identical, so the JSON-LD is unchanged ; only the inheritance differs.

- **`hydrateApplicableResource()`** — types the `item` of a link down to a `Product` on the
  **constructor** path, an already typed resource being left alone. The attribute on
  `Product::$hasApplicableResource` covers `Reflection::hydrate()` ; the two doors have to agree,
  and an essay compares them.

- **`BusinessDocument::$datePublished`** — reuses [schema.org's own `datePublished`](https://schema.org/datePublished) 
  (« date of first broadcast/publication ») for the one date a business document did not yet have a name for : 
  when a draft first left our own base and reached the outside world.

  🔑 **Not `$issueDate`, and never the same property.** `issueDate` is the date printed on the
  document — chosen at creation, editable like any other header field of a draft.
  `datePublished` is a system fact, set once by whatever publishes the document, never by a
  caller : a document back-dated to match a paper original still publishes today. Silence means
  the document never left draft, the same reading `$authority` and `$totalsAccuracy` already
  give their own absence.

- **`Appointment` — one class for every meeting, and the counterpart carries the type.**
  A visit to a customer, a meeting between colleagues, a plain diary note : one stored
  shape. What tells a customer meeting apart is not a subclass — it is the stored type of
  its counterpart : `about` holds a frozen copy that carries its own `additionalType`,
  which is what filters, facets and guards read. The class carries everything a meeting
  may need — the two axes of state, the kind, the qualifiers, the diary, the report, and
  `makesOffer` for what one means to present — and a case is simply absent when the
  meeting has no use for it.

  🚨 **`customer` is gone : the counterpart is `about`.** The property `Event` already
  published, and which this library had never used. A facet and a grouping aim at **one**
  property and one only. ⚠️ **Breaking** : a payload keyed `customer` is keyed `about`
  from now on. Same pattern `Statistics::$about` has carried since 1.4.0.

  🔑 **`hydrateAppointment()` resolves every polymorphic case on the stored type of the
  value itself** — never on a class imposed from the outside. The counterpart : a value
  announcing a customer is read back as one, anything else falls back on its `@type`, an
  organization or a person, and a bare reference survives as it stands. The attendees,
  entry by entry : an account, a customer contact, a plain person or organization — one
  table may seat them together. The offers. And the report, on **its** stored type : a
  visit's write-up comes back with its richer class, any other with the common one, both
  resolved in depth. The class it builds stays a parameter, for a consumer's own
  subclass.

### Changed

- **`Event::$about` accepts an `array`.** It was the only `about` of the library that did
  not, where the sibling declaration of `CreativeWorkTrait::$about` already read
  `string|object|array|null` : a raw row is assigned before anything hydrates it, so an
  `Event` could not have carried one. A widening — nothing that used to pass stops passing.

- **`MeetingReport` — a report belongs to every meeting, not only to a visit.**
  What a report actually stores — a text, its promises, what was covered, who came —
  has nothing to do with who the meeting was with : an appointment of any kind writes
  the same things afterwards. `MeetingReport` carries those, and **`VisitReport`
  becomes its subclass**, keeping only what a visit brings back : how it felt
  (`mood`) and what it produced (`outcome`), the pair a sales review reads.

  ⚠️ **`attendee` is redeclared rather than moved.** The parent leaves the union wide
  on purpose — who sits at a table depends on the kind of meeting — and a visit
  narrows it back to the customer's staff. A parent naming one kind of person would
  read every report back as the wrong one.

  🔑 **`hydrateMeetingReport()` takes the class it builds as a parameter**, in the
  same spirit as the term class it already took. `hydrateVisitReport()` asks it for a
  `VisitReport` and then resolves what only a visit carries, instead of copying forty
  lines of body. A second family of report costs one call, not one copy.

  ⚠️ It deliberately **leaves `attendee` alone** : it cannot know which kind of person
  a row is, so whoever knows resolves it afterwards.

  `VisitReportTrait` keeps `MOOD` and `OUTCOME` and composes the new
  `MeetingReportTrait`, which holds `TAGS` and `TOPICS`.

- **`ThesaurusScheme` gains its write surface : the `writes` map, and `termType`.**
  A registry entry could say where a family lives (`path`), where it comes from
  (`harvested`, `system`) and how to show it (`color`, `order`) — but nothing said
  **what a write on the family honors**. Permissions answer *who* may write ; no
  answer existed for *what the resource accepts*, and the two are different axes :
  a harvested term's `name` is not forbidden to a caller, it is forbidden to
  everyone, always, because the source owns it.

  `writes` states that surface **per HTTP verb, then per field** — and every field
  describes itself, so a consumer draws its form without knowing the family
  beforehand :

  ```php
  [
      'post'  => [ 'name'  => [ 'type' => 'string' , 'required' => true ] ] ,
      'patch' => [ 'color' => [ 'type' => 'string' , 'erasable' => true ] ] ,
  ]
  ```

  - `type` — what the field holds (`string`, `i18n`, `bool`, `int`…). It picks the
    widget, and on an `i18n` field it also says one language may be cleared alone ;
  - `required` — present only when the field may not be omitted ;
  - `erasable` — present only when an explicit `null` **takes the value back**.
    Writing a value and taking it back are two different permissions of the data :
    a partial edit drops the nulls it receives, which is what keeps an unmentioned
    field untouched, so a field without this key answers a `null` by doing nothing
    at all and without an error. It never appears on a creation — clearing supposes
    something is already there ;
  - `default` — what the server poses when the caller stays silent.

  An absent key is an answer of its own. An empty map reads as read-only — and it
  **survives serialization as an empty map** (measured), distinct from the `null`
  of « unknown ». A missing verb key means the verb is not exposed at all, so the
  absence of `delete` is itself an answer.

  🚨 **The validation constraints are deliberately absent** — no length, no
  pattern, no range. Whoever serves the scheme validates and answers per field ;
  carrying them here too would open a second source of truth, free to drift from
  the one that decides. `required` is the exception because it shapes the form
  rather than validating it.

- **`termType` says what the terms are, before any of them is read.** A full URI —
  `https://schema.oihana.xyz/ProductCategoryTerm`, `https://schema.org/DefinedTerm` —
  so a consumer picks its rendering from the registry instead of fetching a family's
  terms just to learn what it will be handed. The full URI rather than the bare name,
  because the families do not share one vocabulary.

  ⚠️ **It types the members, never the set.** `additionalType` would be the wrong
  slot : that property adds a type to *the item carrying it*, and a scheme is not
  one of its own terms.

- The whole surface is meant to be **derived from the family's own declarations** by
  the registry maintainer, never written by hand : anything restated would drift the
  day the declaration moves.

  - `ThesaurusSchemeTrait::WRITES` and `::TERM_TYPE` constants, aggregated into
    `Oihana` as usual.
  - **Tests:** defaults, constants, constructor copy, empty-map round trip through
    `jsonSerialize()`, and the per-field descriptor with its four keys.
  - **Wiki:** the thesaurus page (EN/FR) documents both properties, the four
    descriptor keys, the absent-key readings and the derivation doctrine.

- **The appointment classes gain their `hydrateXxx()` helpers** — four of them, plus two
  the status axes needed and one they share.

  A consumer reads a stored document back through a class constructor, and **a constructor
  assigns flat** : the `#[HydrateAs]` / `#[HydrateWith]` attributes the classes carry are
  honored only by `Reflection::hydrate()`, a path it does not take. Every nested object
  therefore comes back a raw array, and a list comes back one object. The library already
  answers that with a family of helpers — `hydrateCustomer()`, `hydrateCustomerEmployee()`,
  `hydrateCustomerSite()`, `hydrateDocumentLine()`… The appointment classes shipped in
  1.5.0 had none.

  - `hydrateCustomerAppointment()` — the head, mirroring `hydrateBusinessDocument()` : the
    meeting is built through `Reflection::hydrate()`, then `customer`, `attendee`,
    `assignedSeller`, `appointmentType`, `tags`, `makesOffer`, `report` and both statuses
    are re-read from the raw payload. One call, and the whole meeting is typed.
  - `hydrateVisitReport()` — `attendee`, `followUp`, `mood`, `outcome`, `tags`, `topics`,
    `author`.
  - `hydrateFollowUp()` — `followUpType`, `agent`, `result`.
  - `hydrateOffer()`, in `org\schema` — the first helper for a **bare** `Offer` :
    `hydrateOfferPurchase()` only ever builds an `OfferForPurchase` and
    `hydrateAggregateOffer()` an aggregate. Serves `Organization::$makesOffer` and every
    property carrying a list of bare offers.

  🚨 **The meeting a follow-up names is typed one level and no further.**
  `FollowUp::$result` names a meeting, whose report carries follow-ups, which name meetings
  in turn : going down through the deep helper opens a cycle only the data would stop. It
  is a **reference**, not a document to unfold — so it is built flat, and whoever needs
  what it carries asks for that meeting on its own.

  🔑 **An empty follow-up list stays an empty list**, the `hydrateAdjustment()` rule.
  « This report has no follow-up » is an answer worth serving, and a reader walking the
  value deserves a list to walk. A non-empty list that resolves to nothing keeps the
  family's `null` — there, nothing usable was found, which is a different statement.

  🔑 **Three properties are left to their attribute, on purpose.** `organizer`,
  `assignedCompany` and `location` are already settled exactly by reflection, from the
  payload's `@type`. Forcing a class over them would do worse than nothing : a plain
  `Organization` read back as a `Subsidiary`, a `VirtualLocation` as a `CustomerSite`.
  `assignedSeller` is the one that needs the helper's hand — it declares no attribute and
  its union names a plain `Person`, where the property means a `Seller`.

  🔑 **`hydrateOffer()` stays in `org\schema` because the product class is a parameter.**
  The commerce-enriched `Product` lives in `xyz\oihana\schema\products` and `org` knows
  nothing of `xyz` : `$productClass` defaults to the plain Schema.org class, and
  `hydrateCustomerAppointment()` passes this package's own — so the layering holds and
  nothing is lost on the business side.

  - **Tests:** 4 new helper test classes — single value, list, empty list, non-array input,
    string reference, and the nested case that justifies each helper. `HydrateOfferTest`
    covers the `Product|Service` split and the product-class parameter ;
    `HydrateCustomerAppointmentTest` holds the three attribute-settled properties, the
    `Seller` re-read, and that a follow-up's meeting is **not** unfolded.
  - FR/EN wiki `oihana/appointments.md` gain a « reading an appointment back » section ;
    `oihana/helpers.md` gains a catalogue section for the namespace and three rows for the
    pure hydrators.

- **A status states itself two ways, and both now filter alike.**

  `Event::$eventStatus` and `CustomerAppointment::$appointmentStatus` accept the bare
  constant **or** the member class when there is a reason to give
  (`new EventCancelled([ 'description' => '…' ])`). Measured : the object form serializes
  `{"@type":"EventCancelled","@context":"https://schema.org","description":"…"}` — the
  `@type` carries the **short name**, never the URI. The two spellings compared to nothing
  in common, and a consumer filing meetings in a store could no longer filter « the
  cancelled meetings » without giving up one of the two forms.

  Two additions close it, and neither adds a property :

  - **The member states its own URI.** A constructor on `EventStatusType` and on
    `AppointmentStatus` fills in the `additionalType` that `Thing` already declares. `??=` :
    a caller stays free to impose something else, and a value read back from a store is
    never overwritten.
  - **`hydrateEventStatus()` and `hydrateAppointmentStatus()`** read that URI back — then,
    failing that, the `@type` — and answer the right member class. The bare string comes
    back untouched, an array becomes the object carrying its reason again. Both are called
    by `hydrateCustomerAppointment()`, and both resolve through the shared
    `findEnumerationMember()`, the two vocabularies asking the same question.

  - `AppointmentStatus` gains its four member classes — `AppointmentCancelled`,
    `AppointmentDone`, `AppointmentNoShow`, `AppointmentPlanned` — which `EventStatusType`
    already had and this axis did not, so the object form had nowhere to be read back into.

  🚨 **The URI is stated by the member, not derived from its class name.** On the
  Schema.org side the two coincide — `EventCancelled` against
  `https://schema.org/EventCancelled` — and `getSchemaType()` would have been enough. On
  this side they never do : the vocabulary spells `…/AppointmentStatus#NoShow` where the
  class is named `AppointmentNoShow`, in the fragment style every enumeration of this
  package uses. Each member therefore declares its URI **towards the enumeration's own
  constant**, never towards a literal : the two forms cannot drift apart, and renaming one
  is a compile-time matter rather than a silent change of identifier.

  🚨 **The slot holding it is a static property, not a class constant.** `Enumeration` uses
  `ConstantsTrait`, which enumerates *every* constant of the class : a `TYPE` constant
  holding `null` on the enumeration head would join `enums()` and make `includes( null )`
  answer true — in the very enumeration whose point is to say what a valid status is.

  ⚠️ **`AppointmentStatus` now declares its `CONTEXT`.** It is instantiated for the first
  time, so it publishes itself : without the declaration its members would serialize under
  the Schema.org context inherited from `Thing`, which is not the vocabulary they belong
  to. The bare constants are untouched.

  - **Tests:** `EventStatusTypeTest` and `AppointmentStatusTest` gain the member/constant
    agreement, the head stating no URI, a stated type never being overwritten, and the
    `TYPE` slot staying out of the enumeration. Both status helpers hold the round trip :
    the bare constant and the member class answer the **same identifier** before and after
    `json_encode()` and hydration. `SchemaCoverageTest` lists `TYPE` among the
    machinery a `Schema` constant must not name — it holds no schema.org term, like
    `DEFAULT_JSON_SERIALIZE_OPTIONS` and `ALL` beside it.

- `StatisticsSummary` — **several records, added together**, which no existing class could carry.

  🔑 **Every concrete family of `Statistics` redeclares `$about` towards its subject** — a
  `Customer`, a `Provider`, a `Company`, a `Seller`, a `Product`. A summary has no subject: it is
  the sum of a selection, and what it adds up is none of those. The two available fallbacks were
  both wrong. `Statistics` alone does not use `HasTradingMeasures`, so it has no measure to carry —
  it is the head of a record, not a record. And borrowing a family's class would make its `@type`
  assert that the line *is* one counterparty's record, which is precisely the untruth a `@type` on
  an aggregated row amounts to.

  🔑 **One class for all six families, because a summary loses the only thing that told them
  apart.** They differ by their subject and by the dimensions a subject carries; the ten measures
  are the same on every side, and three of the six add nothing at all — one summary class per
  family would produce classes identical down to the last property. The reader still knows which
  side of the trade is being read: `direction` is inherited and stays true, a sum of sales being a
  sale.

  🚨 **`about` has two states, and the difference is the whole contract.** **Absent** when the
  summary answers for a plain selection — it is about no one, and `null` would claim the subject is
  unknown where the truth is that the question does not apply; the inherited property is simply
  never assigned, so it stays uninitialized and the serialization skips it. **Set to the grouping
  key** when the selection was grouped by a dimension — a summary grouped by point of sale *is* the
  figures of that point of sale, and the inherited union already accepts a `Warehouse`, a `Seller`
  or a `Company`. Nothing had to be added for the second state, which is what keeps the class
  generic as consumers start grouping by more than a year.

  ⚠️ **There is only one `about`**, so a grouping over two dimensions at once has nowhere to say so.
  Written down as a design question for the day it is needed, rather than discovered as an
  oversight.

  🚨 **`numberOfItems` counts records, not counterparties.** A source that writes one record per
  counterparty **per year and per operating company** makes a counterparty traded with by two
  companies weigh two records, and this property counts it twice. It reuses the name schema.org
  gives the same idea on `ItemList` — the name only, not `ItemListTrait`, which would drag
  `itemListElement` along: a summary has melted its members, it does not enumerate them.

  ⚠️ **The class stores a result; it computes nothing** — the summing belongs to whoever reads the
  records, in the same spirit as `AgingSummary`.

  - **Tests:** 10 new `StatisticsSummaryTest` cases — the inheritance, the context, the constant
    matching `Schema::NUMBER_OF_ITEMS`, the ten measures, the inherited head, the count, both states
    of `about`, hydration of every measure as an `ObservationSeries`, and a series keeping its
    twelve positions beside its total. The one that holds the contract asserts that a plain summary
    **serializes neither `about` nor `assignedCompany`** — it turns red the day either is
    redeclared with a default.
  - New `StatisticsSummaryTrait`, added to the `StatisticsTrait` aggregator beside its five
    neighbours. FR/EN wiki `oihana/statistics.md` gain a catalogue row and a section of their own.

- `SellerStatistics` and `SalesObjectives` — the outcome and the target, written
  in the same shape so that one can be read against the other.

  🔑 **Both take the salesperson as their subject, and narrow with a dimension.**
  A record attributed customer by customer names the customer in
  `assignedCustomer` ; a target set on a range of goods names it in
  `assignedCategory`, which reuses the shape `Product::$category` already carries
  — a single code, or the ordered codes of a path through a classification. The
  two narrowings of a target are alternatives, never both at once, and a figure
  set on the salesperson alone leaves them unset. Keeping the salesperson as the
  subject on both sides is the whole point : a target and its outcome line up key
  for key, with nothing to translate between them.

  ⚠️ **Attribution is a choice, and two defensible ones disagree.** A source that
  attributes at the moment of the sale credits whoever made it, for good ; a
  portfolio read from `CustomerStatistics::$assignedSeller` credits whoever holds
  the account *now*, and moves a whole history along with the account. Both are
  true sentences about different things, and they part company at every transfer.

  ⚠️ **A target is rarely as detailed as it looks.** Sources commonly publish one
  measure — a revenue figure — and leave the nine others empty ; and where a
  yearly target does carry a value per month, that detail is often the yearly
  figure spread over a seasonal curve rather than twelve decisions. Neither is
  visible in the record once written, so a reader who needs to know which one is
  in front of them has to be told by whoever published it.

- `SalesObjectivesTrait` and `SellerStatisticsTrait` carry the property name
  constants of the two classes, and join the `StatisticsTrait` aggregator.

- The **statistics guide** (FR canonical + EN mirror) gains the two classes in
  its catalogue, a property table for each, and the note that a target is not an
  observation even though it reads like one.

- `PlanAction::$scheduledTime` — the moment a planned thing is due, which every
  subtype that schedules something now reads from one place : `ScheduleAction`,
  `CancelAction`, `ReserveAction`.

  🔑 **A plan states two different moments.** `startTime` and `endTime`, inherited
  from `Action`, bound the act of planning itself — done in a minute, this morning.
  `scheduledTime` is the thing planned — the call to make next Thursday. Collapsing
  them loses the only reason to write a plan down.

- `org\schema\constants\traits\PlanAction` carries the property name constant
  and joins the `Properties` aggregator, so `Schema::SCHEDULED_TIME` names it like
  every other term.

- The **`xyz\oihana\schema\appointments` namespace** — a meeting arranged with a
  customer, and what was written after it took place : `CustomerAppointment`,
  `VisitReport`, and the `AppointmentStatus` enumeration.

  🔑 **A meeting is an `Event`, which is what every diary already reads.** Its
  place, its hours, the people expected and the one whose diary holds it are
  schema.org's own properties ; what the vocabulary has no word for is added
  beside them — the customer it is with, what kind of meeting it is, what one
  means to put in front of them, and the report.

  🔑 **Two axes of state, and they answer different questions.** `Event::$eventStatus`
  says what became of the *slot* — scheduled, moved, postponed, called off — and
  publishes no member for « it happened ». `CustomerAppointment::$appointmentStatus` says
  what became of the *meeting* : planned, done, nobody there, cancelled. A diary
  reads the first, a report reads the second, and one axis could not carry both.

  🔑 **What one means to show is wrapped in offers**, one per product :
  `CustomerAppointment::$makesOffer` reuses the name and the meaning `Organization::$makesOffer`
  already carries, so an intention can gain a price, a discount or a quantity the
  day it becomes a figure — without a property having to be invented for it.

  ⚠️ **The report's attendees are not the meeting's.** One lists who was expected,
  the other who came ; they disagree often enough that folding them together would
  rewrite a plan into a record of fact.

- `FollowUp` — what comes next after a meeting, and when, with `VisitReport::$followUp`
  to carry them.

  🔑 **A promise is not an appointment.** « Call them back in a fortnight » is owed
  by someone and has no slot ; the meeting booked to honour it, when there is one,
  is named in `result`. Writing the promise as a meeting would put a placeholder in
  a diary and lose the distinction between what is agreed and what is booked.

  It is a `ScheduleAction`, so everything a promise needs is already published :
  `scheduledTime` says when it is due, `actionStatus` whether it is still owed,
  `agent` who owes it. Only the kind of step — call back, send the quote, visit
  again — had to be added.

- `EventStatusType` carries the URI of each of its members, and the five member
  classes now extend it — `EventCancelled` among them, which had been sitting in a
  folder of its own away from its four siblings.

  🔑 **A status can now be stated two ways, and both answer the same string.** The
  bare constant when there is nothing more to say ; the member class when there is —
  `new EventCancelled([ 'description' => '…' ])` says *why* an event was called off,
  which the constant cannot. `EventCancelled::getSchemaType()` and
  `EventStatusType::CANCELLED` spell the same URI, so a consumer comparing strings
  never has to know which was used, and a test now holds that promise.

- `CustomerAppointment::$assignedCompany` — the company a meeting was arranged for,
  frozen at creation.

  🔑 **It is there so that a perimeter can be a filter rather than a walk.** Reading
  « the meetings of my branch » from the organizer would mean joining back to the
  account, then to its company, for every row ; frozen on the meeting it is one
  clause — and it says what was true the day the meeting was arranged, which a later
  transfer does not rewrite.

- `User::$hoursAvailable` — when a person takes appointments, and when they
  take none.

  The weekly rhythm and the closures are written the same way : a specification
  stating days and hours is when meetings are taken, one stating a range of dates
  and no hours is a week away. The term is borrowed from `Service::$hoursAvailable`
  rather than invented — schema.org publishes it on a contact point and on a
  service, never on a person, and a person taking appointments states exactly the
  same thing.

  🔑 **They belong to the account, not to a business role.** A person may hold more
  than one role over time — a salesperson who also becomes a sales manager — and
  still keeps one diary and one set of hours. Hanging them on the role would mean
  merging two sets the day the second is granted.

  🔑 **Silence is not an opening.** Whoever offers a slot needs a positive statement
  of when it may be offered ; saying nothing means no slot can be proposed, which is
  the safe reading rather than the permissive one.

- `CustomerAppointmentTrait`, `FollowUpTrait`, `VisitReportTrait` and the `AppointmentsTrait`
  aggregator carry the property name constants and join `constants\Oihana`.

- **The fixtures of the appointments and business-document tests, and the examples
  of both guides, are generic.** They named a real cast — salesperson codes, a
  customer, a depot — and were written half in French. A library's examples belong
  to no one's data and read in one language ; the cast is now fictional and the
  prose English, the French guide aside.

- The **appointments guide** (FR canonical + EN mirror) : when to reach for these
  classes, why a meeting is an `Event` rather than an `Action`, the two axes of
  state and why one could not carry both, the customer as the only thing a meeting
  cannot do without, `makesOffer` as an intention rather than a quote, and a whole
  document read from the wire. The people guide gains the availability of a
  salesperson ; both indexes gain the namespace.

- `Event::$location` also accepts `array`, for the same hydration reason as the
  rest : a place arrives as an array before it becomes a `Place`.

- The **guides follow** : `auth.md` gains the availability of an account, where the
  people guide used to carry it for a salesperson ; `appointments.md` names the
  account as the diary's owner, adds `assignedCompany` to its property table, and
  says that a status may state why.

- **`termClassOf()`** — a new helper of `xyz\oihana\schema\helpers\hydrate` that answers
  the class one term property is read back into, so a hydrator resolving several
  vocabularies takes **one** parameter rather than one per property. It reads two forms :

  ```php
  hydrateCustomerAppointment( $raw ) ;                      // the house term, everywhere
  hydrateCustomerAppointment( $raw , DefinedTerm::class ) ; // one named class, everywhere

  hydrateCustomerAppointment( $raw ,
  [
      Prop::DEFAULT                         => ThesaurusTerm::class ,
      CustomerAppointment::APPOINTMENT_TYPE => AppointmentTypeTerm::class ,
      CustomerAppointment::REPORT           => [ VisitReport::MOOD => MoodTerm::class ] ,
  ]) ;
  ```

  The two forms are the same statement at two levels of detail, so a caller only writes
  a map the day one family stops answering what the others answer. What a map does not
  name falls back on `Prop::DEFAULT`, then on `ThesaurusTerm`.

  ⚠️ **A map is keyed by property, not by family.** `tags` is declared on the meeting
  **and** on its report, over two different families — a meeting's quick qualifiers are
  not the qualifiers of the text written about it — and one flat key cannot tell them
  apart. The `CustomerAppointment::REPORT` branch is what separates them : without it the
  report **inherits the meeting's map**, which is right as long as the two families agree,
  and is what the branch exists to undo the day they diverge.

  🔑 **A nested branch is never answered as a class.** It is a map, not a class name, and
  it belongs to the hydrator owning that property, which reads it and hands it down itself.

- **`Prop::DEFAULT` and `VisitReportTrait::TAGS`** — the two constants a `$termClass`
  map is keyed with, so it is written without a magic string. `Prop::DEFAULT` names the
  fallback key ; `TAGS` is the property name `VisitReport` declared without its constants
  trait ever naming it, next to `MOOD`, `OUTCOME` and `TOPICS`.

### Changed

- **`CustomerAppointment::$organizer` is read back as a `User`**, not as a `Seller`.

  A diary belongs to a person, not to a role. The union did not have to move —
  `User` extends `org\schema\Person`, which `Event::$organizer` already accepts —
  so only the class named for hydration changed.

- **`Event::$eventStatus` and `CustomerAppointment::$appointmentStatus` also accept
  `array`.** A status stated as an object is stored as one, and comes back as an
  array before anything types it : without `array` in the union the object form
  could be written in PHP and never read back from a document.

### Removed

- **`CustomerAppointment` and `InternalMeeting`, with their helpers, their constants trait
  and their tests.** ⚠️ **Breaking.** A meeting is stored as `Appointment`, and the stored
  type of its counterpart is what tells a customer meeting apart — a subclass per
  counterpart restated what the value already says, and nothing had ever consumed either
  class. `assignedSeller` was a fact of the customer and travels inside the frozen copy
  `about` holds ; `makesOffer` moved up to `Appointment` ; `FollowUp::$result` builds an
  `Appointment` accordingly.

- **`Appointment::$assignedCompany`.** ⚠️ **Breaking.** Frozen at creation, nullable by
  design — an account without a business identity, or with several pointing at different
  companies, answered `null` — and consumed by nobody.

### Fixed

- **A meeting's thesaurus terms keep the properties their family serves.** The four
  vocabularies a meeting carries — `appointmentType` and `tags` at the root, `report.mood`
  and `report.outcome` inside the report — come from **business** families, administered
  rather than harvested. Those families carry properties `org\schema\DefinedTerm` does not
  declare, `color` first among them.

  `hydrateVisitReport()` and `hydrateCustomerAppointment()` hydrated them into the plain
  `DefinedTerm`, and a constructor only assigns the properties its class declares : the key
  fell **without an error and without a trace**. A term read on its own family kept its
  color, the same term read inside a report did not, and the only remedy on the reader's
  side was to re-read both families on every screen that showed a report.

  Both helpers now take a `$termClass` parameter, defaulting to
  `xyz\oihana\schema\thesaurus\ThesaurusTerm` — the class the families actually serve —
  exactly as `hydrateParcelDelivery()` already takes its two travel terms. Nothing new is
  invented : a pattern already established is applied to the two helpers that missed it.

  ⚠️ **The served `@type` changes**, from `DefinedTerm` to `ThesaurusTerm`, and the
  `@context` from `https://schema.org` to `https://schema.oihana.xyz`. It is listed as
  **fixed** rather than breaking because `ThesaurusTerm` **extends** `DefinedTerm` : every
  type test keeps passing, no declared property type moves, nothing disappears and one
  property is added. A reader comparing `@type` to the exact string `"DefinedTerm"` is the
  one case that sees a difference.

  🔑 **`hydrateFollowUp()` and `hydrateCustomerEmployee()` are deliberately untouched.** No
  business family answers `followUpType` yet, and the job-title family is **harvested** and
  served as a plain `DefinedTerm` on its own route : it is already consistent with itself,
  and typing it here would move the disagreement rather than close it.

- **The namespace table of the helpers guide counts what is actually there.** It announced
  7 pure hydrators for 9, 7 business ones for 10, 3 account pivots for 4, and left the
  `hydrate\appointments` namespace out altogether — a reader looking for the appointment
  helpers found no namespace holding them and could reasonably conclude there was none.
  What is not a hydrator is now named rather than counted in.

- **A list of bare references no longer disappears on the way back in** — every helper of
  the `hydrateXxx()` family, twenty-four list branches.

  Each of them states the same rule in its header : *anything that is not an array — an
  unresolved string reference, an already typed instance — is left untouched*. The rule was
  applied to the **whole value** and never to the **entries of a list** : in the list
  branch, an entry that stayed a string was thrown away by the `array_filter` on
  `instanceof`. Measured, on the whole family :

  ```
  hydrateDefinedTerm( 'MEAL' )                       →  'MEAL'                ✅
  hydrateDefinedTerm( [ 'MEAL' , 'DEMO' ] )          →  null                  ❌
  hydrateDefinedTerm( [ 'MEAL' , [ 'name' => '…' ] ] ) →  [ DefinedTerm ]     ❌  'MEAL' gone
  ```

  It never fires where a stored list holds objects, which is why nothing was red. It bites
  the moment a property stores **handles** — a published code, a vocabulary identifier —
  rather than resolved terms : exactly what `CustomerAppointment::$tags`,
  `VisitReport::$tags` and `VisitReport::$topics` carry, and they read back `null`.

  🚨 **The filtering also left gaps in the keys, and `json_encode` then switches to an
  object.** `{"1":{…}}` where a consumer walks an array. Half the family already closed the
  gaps with `array_values()` ; eight helpers did not, and they do now.

  The rule is one line, written the same way at every site : an entry is kept when it
  resolved **or** when it is a scalar. `is_scalar`, never `!is_array` — `null` is not an
  array either, and keeping it would reopen the very gaps just closed.

  - **Two helpers did worse than lose the value : they threw.**
    `hydrateAdditionalProperty()` and `hydrateContactPoint()` map their constructor over
    every entry, and `PropertyValue`/`ContactPoint` take an array or an object, never a
    string — so a single handle in the list raised a `TypeError`. The guard belongs to
    their map, there being no filter to fix.
  - **`hydrateAggregateOffer()` loses its references in the map too**, for another reason :
    `hydrateOfferPurchase()` answers `null` for anything it cannot build, so a handle was
    gone before the filter ever saw it.
  - **Four of the branches are nested**, invisible to a sweep of function signatures :
    `hydrateOffer()`'s `itemOffered`, `hydrateFollowUp()`'s `result`,
    `hydrateCustomerAppointment()`'s `assignedSeller`, `hydrateAggregateOffer()`'s `offers`.
    Without them, a meeting fixed at the top level would lose a reference one level down.

  ⚠️ **The contract of « a list that resolves to nothing answers `null` » narrows**, and
  says what it always meant : a list of **arrays** that gave nothing. A list of handles is
  not nothing — it is the answer. Fifteen existing assertions stated the defect
  (`hydrateCustomer( [ 'raw' ] )` → `null`) and now state the rule.

  - **Tests:** 24 new cases, one per corrected branch — a list of bare references comes
    back intact, a mixed list keeps both shapes, and `array_keys( … ) === [ 0 , 1 ]` catches
    the switch to a JSON object, which the contents alone cannot. Both `TypeError`s have
    their non-regression case, and `hydrateDefinedTerm` holds the serialized shape itself.
  - FR/EN wiki `oihana/helpers.md` : « the rule for nested references » says it holds entry
    by entry, and the example that stated the defect — `hydrateDocumentLine( [ 'raw' ] )` →
    `null` — is corrected.

- **Every party of a `BusinessDocument` is read back as the class that names it** —
  `assignedSeller` and `author` as a `Seller`, `contact` as a `CustomerEmployee`,
  `pointOfSale` as a `Warehouse`, `seller` and `publisher` as a `Subsidiary`.

  The same defect as the customer's, in the six slots beside it : the subclasses
  are not decoration — a subsidiary carries ten properties an organization does
  not, a warehouse six a place does not, a salesperson and a customer contact three
  a person does not — and read back as their parent, those were dropped on the way
  in. `publisher` is redeclared for the purpose, with the union it inherits.

  🔑 **A bare key is still left as read.** Naming a class says how to read a joined
  row, never that one has to be there.

- **`BusinessDocument::$customer` is read back as a `Customer`.** The candidate list
  named `Organization` and `Person` only, and the hydration cannot pick a class it
  is not given : a stored customer came back as a bare organization, and the
  seventeen properties only a customer declares — its salesperson, its point of
  sale, its credit status, its price segment — were dropped on the way in, without
  an error and without a trace.

  *(Consumers that hydrate the slot themselves, naming the class as they read it,
  were never affected.)*

- **Hydration** — every property union that names a class also accepts `array`,
  across `CreativeWork` and `Product`.

  🔑 **A joined value arrives as an array before it becomes an object.** The
  constructor assigns what it is given and the hydration converts afterwards, so a
  union that names only the class rejects the very shape the data comes in — and
  the failure is a type error on the way in, not a wrong value on the way out.
  Unions are written `null|array|<Class>` from here on.

- **Breaking** — `CreativeWork::$author` is typed `null|string|array|Organization|Person`
  instead of `null|string|AudioObject`.

  The union named the class of the property *beside* it — `audio`, an embedded audio
  object — which is a copy-and-paste an author never recovers from : assigning the
  person or the organization who wrote the work raised a type error, so the one
  thing `author` exists to hold was the one thing it refused. Nothing could have
  been storing an `AudioObject` there and meant it, which is why the widening is
  safe in practice ; it is still listed as breaking because the declared type of a
  public property changed.

- The **statistics guide** now covers every class of the namespace. `CompanyStatistics`
  and `ProductStatistics` were added to the library after the guide was written,
  and the catalogue had gone on listing four classes out of six — a reader looking
  for either one found nothing and could reasonably conclude it did not exist.

## [1.4.0] - 2026-08-19

### Changed

- **Breaking** — `measurementMethod` and `measurementTechnique` are declared
  once, in `org\schema\traits\MeasurementTechniqueTrait`, and composed by the
  six types that carry them : `Dataset`, `DataCatalog`, `DataDownload`,
  `PropertyValue`, `Observation` and `StatisticalVariable`.

  The pair was written by hand on each of them, and **had already drifted** :
  five declarations for three different types. `Dataset` and `DataCatalog`
  accepted the raw row a store hands back, `DataDownload` did not — the very same
  payload went in on the dataset and **threw a TypeError on its download** — and
  `PropertyValue` typed both as `mixed`, which reads everything and guarantees
  nothing. A term that means one thing in the vocabulary cannot mean three in the
  library, and nothing was going to notice : each copy was correct on its own.

  ⚠️ **`PropertyValue::$measurementMethod` and `$measurementTechnique` narrow
  from `mixed`** to the union the other five already used —
  `null|string|array|DefinedTerm|MeasurementMethodEnum`. Everything schema.org
  publishes on them passes ; a value outside the vocabulary, an int or an
  unrelated object, now meets an error where it used to be stored and serialized
  unread. `LocationFeatureSpecification`, which extends PropertyValue, follows.

  🔑 **`MeasurementVariableTrait` composes the pair rather than repeating it**,
  and keeps the three terms a *variable* adds : `measuredProperty`,
  `measurementDenominator`, `measurementQualifier`. A user of that trait carries
  the same five terms as before.

- **Breaking** — `org\schema\creativeWork\Dataset` and
  `org\schema\creativeWork\DataCatalog` extend `CreativeWork`, where they
  extended `MediaObject`.

  A dataset is a body of structured information, and a catalogue is a collection
  of them : neither is a media file. Schema.org publishes both under
  CreativeWork, and the file — when there is one — hangs off `distribution` as a
  `DataDownload`. Inheriting from MediaObject handed each of them twenty terms
  schema.org does not publish on them (`contentUrl`, `contentSize`,
  `encodesCreativeWork`, `bitrate`, `width`, `height`, `duration`, `startTime`,
  `uploadDate`…), and a payload that filled them serialized a dataset **claiming
  to be a file** — one whose `contentUrl` no consumer of the vocabulary would
  ever look for.

  ⚠️ A consumer setting one of those terms on either class now meets an error
  rather than a property. The file terms move to the `DataDownload` on
  `distribution`, which is where a reader of schema.org already expects them.
  `DataFeed`, which extends Dataset, follows.

  DataCatalog also gets its own description : it carried DataDownload's, `@see`
  included, and read « All or part of a Dataset in downloadable form » — the one
  sentence in the file that still called it a file.

- The reference terms of `ConstraintNode`, `StatisticalVariable` and `Dataset`
  accept `array` : `constraintProperty`, `populationType`, `statType`,
  `distribution`, `measurementMethod`, `measurementTechnique` and the five terms
  of `MeasurementVariableTrait`.

  A union naming only the class rejects the raw row a store hands back, and the
  constructor assigns without hydrating — so the payload that came out of a base
  **threw a TypeError on the way back in**, on the very properties whose whole
  purpose is to point at another node. The same union also refused a repeated
  value, which schema.org allows on every one of them : a node constraining two
  properties, a dataset published in three formats.

- **Breaking** — `findPhysicalQuantityByType()`, and therefore
  `Product::findEligibleQuantityByType()`, types the level it returns **and the
  chain below it**, where it used to type that one level alone.

  The measures were never lost : they sat one step down as raw rows, reachable
  as `->valueReference['weight']` while the same weight one level up read
  `->weight`. A structure whose entire point is the ratio between two levels
  cannot be read two different ways depending on the depth, and a `->weight`
  that answers `null` without an error is the exact failure this walk exists to
  prevent.

  ⚠️ A consumer reading a deeper level as an array now meets an object, and must
  read `->valueReference->weight`. Nothing in this library did, and the walk was
  private until this release.

- Adds `xyz\oihana\schema\helpers\hydrate\findPhysicalQuantityByType()`, which
  walks **any** packaging chain and hands back the level whose `additionalType`
  matches, as a `PhysicalQuantity` — weight and volume included.

  The walk existed already, private on `xyz\oihana\schema\products\Product`, and
  its only public entry knew a single chain : the product's own. That one is
  `null` on any product read back from a base — the tree is built at import
  time, copied onto the offers, and it is that copy which is stored. So the
  consumer holding a chain had no way to use the walk, and wrote a second one ;
  a walk written by hand rebuilds the levels as plain `QuantitativeValue`, a
  class that declares neither weight nor volume and therefore **discards both,
  without an error and without a trace**. Exposing the walk is what makes that
  loss impossible rather than repairable.

  `Product::findEligibleQuantityByType()` keeps its signature and delegates ;
  the private method is gone. Two things were repaired on the way : the found
  level was re-wrapped once per level climbed back up, and a `valueReference`
  holding something that is not a quantity — a bare code, an enumeration, both
  of which Schema.org allows — **crashed the walk** instead of ending it.

- The **business documents guide** (FR canonical + EN mirror) documents the pair
  on the three line classes and on the trait they take it from. The worked
  delivery note now measures its lines both ways : `1.176 + 2.236 = 3.412` reads
  as plainly as the weights already did, and the note's own `volume` — printed
  in that example since it existed — stops being a figure with nothing under it.

- `xyz\oihana\schema\business\documents\DeliveryLine` and
  `GoodsReceiptLine` carry the same pair, from the same trait. The receipt line
  had **neither** while being the mirror of the delivery line, and a receipt that
  cannot be weighed cannot be compared to the note it answers — a short delivery
  is exactly the discrepancy that class exists to record. The delivery line had
  the weight and not the volume.

  `DeliveryLine::$weight` **loses its own declaration** and takes the trait's.
  What it said — the figure is what actually left, not what was ordered — now
  opens the class docblock, where it covers `deliveredQuantity` and the volume
  just as well : it was never a fact about the weight, it is a fact about the
  class. `GoodsReceiptLine` states the mirror image for what was received.

- `xyz\oihana\schema\business\documents\BusinessDocumentLine` says **what it
  weighs and what it occupies** : `weight` and `volume`, the quantity by what
  the unit the line is counted in weighs and occupies. Summed over the lines,
  they give the values the document already carried on its header.

  The pair is declared once, in a new `xyz\oihana\schema\traits\HasPhysicalMeasures`,
  rather than copied into each line class that needs it : the same union, the
  same `#[HydrateAs]` and the same reading — a plain number when the unit is
  implicit, a `QuantitativeValue` when it is stated — written three times would
  have drifted, and a weight that reads one way on one line and another way on
  the next is the thing the trait exists to prevent. Deliberately neutral about
  gross and net : should the distinction ever be needed it belongs to the
  `additionalType` of a `QuantitativeValue`, never to a second property.

  `BusinessDocument` **keeps its own declarations** and does not compose the
  trait. Its two docblocks carry a header-level argument — why neither value
  belongs to `totals`, the *monetary* summary whose every property is a
  `MonetaryAmount` — that a line cannot make, and a trait absorbing them would
  either impose that discussion on the lines or lose it. The trait cites them
  instead, so the argument still exists exactly once.

- The two `LocalBusiness` classes **keep their name**, and each now says why in
  its docblock.

  Schema.org publishes a single `LocalBusiness` term with two parents —
  `Thing > Organization > LocalBusiness` and `Thing > Place > LocalBusiness`.
  PHP has no multiple inheritance, so the term is written once under each parent.
  🔑 **They are one type seen from its two parents, not two types** : both
  serialize to `"@type": "LocalBusiness"`, and both now draw their constants from
  the same trait. Renaming either would put a term schema.org does not publish
  into the JSON-LD, since the type is derived from the class short name.

- **The coverage is now complete, and a test holds it there.** The remaining
  sub-namespaces get their traits — `creativeWork` (`Article`, `Book`, `Comment`,
  `HowTo`, `SoftwareApplication`, `WebPage`, the media objects, the comments),
  `items`, `organizations`, `places` (`Accommodation` first among them) and
  `services` (`BankAccount`, `FinancialProduct`, `LoanOrCredit`, `PaymentCard`) —
  142 further properties.

  `SchemaCoverageTest` walks the source tree and fails on any property of any
  `org\schema` class that no `Schema` constant names. It reads the tree rather
  than a list, so a class added later is covered the day it lands : the gap this
  closes took 67 classes to accumulate precisely because nothing was watching.

- **Breaking** — two more properties are renamed to the spelling schema.org
  publishes : `org\schema\organizations\LocalBusiness::$currencyAccepted` →
  **`$currenciesAccepted`** (which its `places` twin already spelled correctly,
  and the two now share one constants trait) and
  `org\schema\creativeWork\WebPage::$relateLink` → **`$relatedLink`**.

- **Every property of `org\schema` itself is now reachable through a `Schema`
  constant.** Twenty-one traits are added — `MonetaryAmount`, `OrderItem`,
  `OwnershipInfo`, `PaymentMethod`, `Permit`, `PostalCodeRangeSpecification`,
  `ProductCollection`, `Property`, `QualitativeValue`, `RepaymentSpecification`,
  `Schedule`, `Seat`, `ServiceChannel`, `ServicePeriod`, `ShippingConditions`,
  `ShippingDeliveryTime`, `ShippingRateSettings`, `SizeSpecification`,
  `StatisticalVariable`, `Taxon`, `TypeAndQuantityNode` — and six existing ones
  are completed (`Brand`, `CreativeWork`, `Offer`, `Organization`, `Place`,
  `Product`). Eighty properties that could only be spelled by hand now have a
  name the IDE completes and the refactoring follows.

- **Breaking** — three properties are renamed to the spelling schema.org
  publishes : `org\schema\Offer::$addon` → **`$addOn`**,
  `org\schema\TypeAndQuantityNode::$typeofGood` → **`$typeOfGood`**, and the
  `Schema::CHECKOUT_PAGE_URL_TEMPLATE` constant now reads
  `'checkoutPageURLTemplate'` instead of `'checkoutPageUrlTemplate'`.

  None of the three could carry data from a valid payload : a key that matches
  no schema.org term is dropped on the way in, and `ADD_ON` was already declared
  beside a property spelled otherwise — the constant and the property it was
  meant to name had never agreed. Renaming is what makes them meet.

- The wiki gains a **reservations guide** (FR canonical + EN mirror), listed in
  both indexes and in the core catalogue, and the events page now documents the
  attendance modes and the capacities that go with them.

  **Every relative link in the wiki now resolves.** The `org\schema\events`
  guide pointed at `src/org/schema/events/enumerations`, a directory that has
  never existed — the enumerations live under `enumerations/events` — and the
  whole `oihana` section linked its sources one directory short (`../../src`
  from a page two levels deep), which is 78 links that led nowhere. A link that
  404s in a guide reads as a class that no longer exists.

- `org\schema\Ticket` accepts a **raw array** on `$issuedBy`, `$priceCurrency`,
  `$totalPrice` and `$underName`, the same widening `ProgramMembership` received.

  A ticket is reached through the reservation carrying it, and a reservation read
  from storage arrives as nested arrays all the way down : the class it points at
  had to be assignable the same way, or the seam broke one level below where it
  was fixed.

- `org\schema\ProgramMembership` and `org\schema\MemberProgram` accept a **raw
  array** wherever they used to accept an instance only : `$hostingOrganization`,
  `$member`, `$membershipPointsEarned` and `$program`.

  The constructor assigns what it is handed without typing it — only
  `Reflection::hydrate()` builds instances — so a membership read from storage
  arrives as nested arrays and could not be assigned at all : a union naming the
  class alone threw a `TypeError` on the way in, on the exact path a stored
  document takes. Widening, never narrowing : an instance is still assignable,
  and nothing that used to work stops working.

- **Breaking** — `xyz\oihana\schema\business\documents\EcoFeeRule::$rate` is now a
  `org\schema\UnitPriceSpecification` instead of a `org\schema\MonetaryAmount`.

  A contribution is charged on a **physical measure** — a weight, a surface, a
  volume, a count — never on a price. The unit is therefore not decoration : it
  is half the rule. A `MonetaryAmount` has nowhere to put it and could only say
  « 215 EUR » where the rule says « 215 EUR **per tonne** », which is the one
  thing the class exists to state.

  The two classes do not name their fields alike — `value`/`currency` against
  `price`/`priceCurrency` — so keeping both in the union would have pushed a
  branch into every consumer, forever, for a compatibility no one needs :
  nothing in this library assigns a rate, and the property has never been able
  to carry a rate in the first place.

- Adds `xyz\oihana\schema\business\documents\Adjustment::$includedInTotal`,
  which says whether an adjustment counts towards the document totals.

  **An absent value means it counts**, so every document stored before this
  property existed keeps summing exactly as it did ; only an adjustment left
  out says so, with `false`.

  A source may show a charge on a document and deliberately leave it out of the
  amount due — a fee shown for information, or one it refuses to commit to
  while an option is still open. Summing it anyway overstates what is owed.

  ⚠️ **Not to be confused with the neighbouring `$includedInBase`**, which
  answers something else entirely : that one says the amount is *already
  inside* the base price rather than added on top of it ; this one says whether
  it reaches the totals at all. An adjustment can be added to the price **and**
  left out of the total.

  🔑 **The same name, the same default and the same meaning as
  `BusinessDocumentLine::$includedInTotal`.** A flag calling itself something
  else on the grounds that it lives on another class would be a missed
  opportunity : a consumer learns the rule once, and a test now pins the two
  constants to the same value.

- Adds three properties a delivery note could not carry :
  `xyz\oihana\schema\business\documents\BusinessDocument::$volume`,
  `xyz\oihana\schema\business\documents\DeliveryLine::$referencesInvoice` and
  `xyz\oihana\schema\business\documents\DeliveryLine::$weight`.

  **`$volume`** is the twin of `$weight` : the space the goods a document
  covers take up, read exactly the same way — a plain number when the unit is
  implicit, a `QuantitativeValue` when it is stated. Kept out of
  `DocumentTotals` for the same reason the weight is : that class is the
  *monetary* summary.

  **`$referencesInvoice`** says which invoice bills a delivery line. 🔑 **The
  link lives on the line and not on the note** : a note can be billed by more
  than one invoice — it delivers several orders, each invoiced on its own — so
  a reference on the header would have to choose between them. At the line
  grain the question does not arise, a line belonging to one order and hence to
  one invoice. The sibling of `$referencesOrder`, and it follows the same rule.

  **`$weight`** is what a line actually weighs — the goods that left, not the
  goods that were ordered. A line delivering 84 of the 120 square meters
  ordered weighs the 84, which is why the figure belongs to the delivery line
  and not to the order's line ; the lines sum to the note's own weight.

  The wiki gains a full harvested delivery note in both languages, where two
  lines carry the same `position` for two orders and two invoices — the shape
  that makes the three properties necessary, and that no description conveys as
  quickly.

### Fixed

- `xyz\oihana\schema\business\documents\DeliveryLine::$referencesOrder` accepts
  an `array` again, like every other reference of the namespace.

  The union named the class and the bare key but not the raw row, so
  `new DeliveryLine([ 'referencesOrder' => [ ... ] ])` raised a `TypeError`
  where `DeliveryNote`, `Invoice`, `PurchaseOrder` and
  `GoodsReceiptConfirmation` all accept the same shape and wait for hydration.
  It was the only one of the seven out of line.

  `#[HydrateAs]` acts through `Reflection::hydrate()` and never through the
  constructor, which assigns raw : `array` is what lets a joined row sit in the
  property until the union is resolved.

- A packaging chain now types itself **down every level**, on both the paths a
  chain can arrive by : `xyz\oihana\schema\products\PhysicalQuantity::$valueReference`
  declares the hydration attribute, and the new
  `xyz\oihana\schema\helpers\hydrate\hydratePhysicalQuantity()` walks the chain
  for the constructor path — `hydrateAggregateOffer()` now goes through it.

  Typing the head alone left a consumer reading `->weight` on the first level
  and `['weight']` on the second, on a structure whose entire point is the
  **ratio between two levels**. Half a fix reads worse than none : it is the
  kind of asymmetry one debugs by disbelieving the data.

  Two paths because there are two doors. `#[HydrateAs]` acts through
  `Reflection::hydrate()` and never through the constructor, which assigns raw,
  so an attribute alone would have left every constructor-built chain untyped —
  and that is the one the offers of a product arrive by.

  ⚠️ **A decision worth stating** : Schema.org lets `valueReference` hold things
  that are not quantities at all — an enumeration, a qualitative value. On
  `PhysicalQuantity` it is the next packaging level, and nothing else. That is
  what the class exists for.

- `xyz\oihana\schema\helpers\hydrate\hydrateAggregateOffer()` now types
  `eligibleQuantity` as a `xyz\oihana\schema\products\PhysicalQuantity`, so a
  packaging level keeps what it weighs and what it occupies.

  A class discards the keys it does not declare : a `weight` sitting on the
  level left here without an error, without a dynamic property, and without a
  trace in the payload. Worse, it left **only from the first level** — the
  deeper ones stay raw arrays nobody rebuilds, so their measures survived. A
  chain losing its head measure and keeping the rest is the hardest possible
  shape to account for afterwards : the stored document is right, and the read
  is wrong.

  Nothing changes for an offer that states no measure : a `PhysicalQuantity` is
  a `QuantitativeValue`, the property is typed on the mirror class, and a
  consumer reading `value` and `unitCode` sees exactly what it saw before.

### Added

- `CompanyStatistics` and `ProductStatistics` — the two remaining families that
  read the same ten measures against a different subject : a company (commonly
  one of the operator's own subsidiaries, and just as commonly the whole group
  read as one) and an article.

  🔑 **`CompanyStatistics` is the one family whose subject is the perimeter.**
  Elsewhere `assignedCompany` says which company a counterparty's figures were
  measured for ; here that company *is* the subject, and the property stays
  unset rather than repeating it — a reader looking for the perimeter of any
  record reads `about` first and `assignedCompany` only when the two differ. Its
  subject is typed at `Company` rather than at `Subsidiary`, which adds no term
  of its own : the same property then names a member of the group and the group
  itself, and a stored `additionalType` still tells a reader which is which.

  ⚠️ **A group total and the sum of its members are not interchangeable** — a
  record about the whole group is a reading in its own right, and adding it to
  its members' records counts every figure twice.

  🔑 **`ProductStatistics` is the one family where `quantity` is worth its
  total.** Elsewhere a quantity spanning several articles adds square metres to
  cubic metres to pieces ; here every figure counts the same article in the same
  unit, and the run and its total both mean something. It carries no dimension of
  its own — what an article belongs to lives on the article, and stays there.

- The **statistics guide** (FR canonical + EN mirror) documents the namespace :
 (FR canonical + EN mirror) documents the namespace :
  when to reach for it rather than for a `Dataset`, the model in three pieces —
  the record, the measure, the ten measures —, a property table per class, the
  rule that a measure carries what its source states, why six of the ten are
  confidential and why hiding them from a projection is not enough, and a
  complete JSON-LD document. Listed in both wiki indexes.

- `xyz\oihana\schema\traits\HasTradingMeasures` — the ten measures a body of
  trading figures is made of, and `CustomerStatistics` / `ProviderStatistics`,
  the two families that carry them.

  What was sold and what it earned (`revenue`), what that trade was worth at each
  of the three costs a merchant keeps (`purchaseCost`, `averageCost`,
  `costPrice`), the margin over each of them (`purchaseMargin`, `averageMargin`,
  `grossMargin`), and what physically moved (`quantity`, `volume`, `weight`).
  Each is an `ObservationSeries`.

  🔑 **Declared once rather than once per family.** A customer, a supplier, an
  article and a company are measured by the same ten figures ; ten properties
  written out four times are forty chances to drift. A family composes the trait
  and adds only what is its own — who the figures are about, and the dimensions
  that qualify them. The companion constants live in
  `constants\traits\statistics\HasTradingMeasuresTrait`, composed alongside it.

  ⚠️ **Six of the ten are confidential by nature.** The three costs and the three
  margins say what an operator earns on a given counterparty : they are the
  figures a customer must never read about itself, and an application serving
  them owes them a permission of their own. Hiding them from a projection is not
  enough on its own — sorting, filtering, faceting and grouping reconstruct a
  figure as surely as reading it. The library states the shape ; the guard
  belongs to the consumer, which alone knows its readers.

- `CustomerStatistics` names its subject a `Customer` and adds the two dimensions
  it was measured under : the salesperson who carried the account
  (`assignedSeller`) and the point of sale that served it (`assignedPOS`) — same
  names, same shapes, same meanings as on `Customer` itself.

  ⚠️ **They are a photograph, not a history.** A customer reassigned to another
  salesperson takes its whole past with it at the next write : the figures then
  read as *the customer's current owner's*, which is a true statement and rarely
  the same one as *what that salesperson invoiced*. An application showing them
  owes its reader the distinction ; sources that attribute at invoicing time
  answer the other question, and belong in their own records.

- `ProviderStatistics` names its subject a `Provider` and carries no dimension of
  its own — a supplier is not attached to a salesperson or to a point of sale the
  way a customer is, and the company the goods were bought for is on the record
  already.

  🔑 **A purchase record fills fewer of the ten, and says so by leaving the rest
  out.** What was bought has a cost and a quantity ; it has no revenue, and
  therefore no margin — those belong to the sale that follows, on the customer's
  own record. A property left unset disappears from the document ; writing zeros
  instead would state that nothing was earned, which is a different claim and a
  false one.

- `xyz\oihana\schema\statistics` — a namespace for bodies of figures, opened by
  `Statistics` and `ObservationSeries`.

  A statistics record answers four questions and no others : *whose* figures
  these are (`about`), *which side of the trade* they were measured on
  (`direction`), *which year* they cover (`year`) and *at which step* the series
  inside them are cut (`observationPeriod`) — plus the company they were measured
  for (`assignedCompany`). **The figures themselves are not on it** : each family
  of statistics composes the measures it carries, so a customer, an article and a
  company are described by the same head and by whichever measures their source
  actually publishes.

  🔑 **It extends `Intangible`, not `Dataset`.** A dataset is a body of
  structured information that gets published, catalogued and downloaded, and
  carries the editorial terms that go with that. This is a *reading* — one
  subject, one period — closer to the `Observation` it is made of than to the
  corpus it may end up in.

  🔑 **The subject is a reference, never a copy.** `about` and `assignedCompany`
  hold the code the source gives, or the resolved object, and a consumer joins on
  read. Each family redeclares `about` with the same union and its own
  `#[HydrateAs]`, which is what lets `Reflection::hydrate()` read a joined row
  back as the right class while a bare code is left as read.

  `year` is an integer : a year is compared, sorted and grouped far more often
  than it is printed, and `2025` does all three without a cast.

- `ObservationSeries` extends `Observation` with `values` — the same measure, cut
  at a regular step : a year of revenue as a total *and* as twelve monthly
  figures, on one object, because they are one measure.

  🔑 **A measure carries what its source states, and nothing else.** A total with
  no run and a run with no total are both ordinary : a margin published once a
  year has no monthly detail to give, and a cost published month by month was
  never totalled. Neither absence is filled in : **a summed total and a derived
  monthly figure look exactly like published ones once written**, and nothing
  downstream can tell them apart. The consumer sums or divides when it needs to,
  and knows it did.

  The unit is `unitCode`, inherited from `QuantitativeValue` — `MTQ`, `KGM`, and
  the ISO 4217 code for a monetary measure (`EUR`). A quantity states its unit,
  so a reader of a record's measures reads all of them the same way ; a second
  term for money would be a second place to look, and a second place to disagree.

- The constants follow the source, term by term :
  `xyz\oihana\schema\constants\traits\statistics\StatisticsRecordTrait` names the
  five terms of the record, `…\statistics\ObservationSeriesTrait` the one a series
  adds. Both are composed by `…\traits\StatisticsTrait` and wired into `Oihana`,
  so `Oihana::YEAR`, `Oihana::OBSERVATION_PERIOD` and `Oihana::VALUES` reach them.

- `org\schema\Observation`, and the `org\schema\traits\MeasurementVariableTrait`
  it shares with `StatisticalVariable`.

  An Observation is the measured figure itself — a population, at a place, on a
  date — and the library named the abstract specification without ever naming
  what it specifies. A Data Commons or W3C Data Cube payload is made of
  Observations ; with no class for them, each one was read back as a bare
  `QuantitativeValue`, which declares none of `observationAbout`,
  `observationDate`, `observationPeriod` or `marginOfError`. **The place, the
  date and the error bar were dropped, without an error and without a trace**,
  and what survived was a number with no idea what it counted or when.

  🔑 **It extends `QuantitativeValue` rather than `Intangible`.** An Observation
  *is* a quantity : it takes `value`, `unitCode` and `unitText` from the same
  place every other measure in this library does, so a consumer reading a figure
  does not have to know it came from an observation to read it.

  🔑 **The five measurement terms are declared once.** `measuredProperty`,
  `measurementDenominator`, `measurementMethod`, `measurementQualifier` and
  `measurementTechnique` are published by schema.org on both types, and a second
  copy of the block is a second place for them to drift. `StatisticalVariable`
  loses its own declarations and takes the trait's ; what they say is unchanged.

- The constants follow the source, term by term : a property is named where it
  is declared. `org\schema\constants\traits\Observation` names the four terms
  an Observation brings of its own — `MARGIN_OF_ERROR`, `OBSERVATION_ABOUT`,
  `OBSERVATION_DATE`, `OBSERVATION_PERIOD` — `…\traits\MeasurementVariable`
  names the three of `MeasurementVariableTrait`, and `…\traits\MeasurementTechnique`
  the pair of `MeasurementTechniqueTrait`.

  ⚠️ `MEASUREMENT_METHOD` and `MEASUREMENT_TECHNIQUE` **leave** the
  `StatisticalVariable`, `Dataset`, `DataCatalog` and `Values` constants traits,
  and `MEASURED_PROPERTY`, `MEASUREMENT_DENOMINATOR`, `MEASUREMENT_QUALIFIER`
  leave `StatisticalVariable`, for the two traits above. All of them are composed
  into `Properties`, so `Schema::MEASUREMENT_TECHNIQUE` and
  `Prop::MEASUREMENT_TECHNIQUE` answer exactly as before ; only a consumer
  composing a constants trait directly — which nothing in this library does — has
  a second trait to add.

- `ObservationTest`, `StatisticalVariableTest`, `ConstraintNodeTest`,
  `DatasetTest` and `MeasurementVariableTraitTest` cover the four types and the
  trait : the hierarchy each one sits in, construction from a typed value and
  from the raw row a store hands back, the serialized `@type`, and that both
  users of the trait carry the same five terms and name them from the same
  constants.

  `DatasetTest` holds the parent as a regression : it asserts a Dataset is a
  `CreativeWork`, is **not** a `MediaObject`, and carries none of `contentUrl`,
  `contentSize` or `bitrate` — the terms it used to inherit and never had.

- `MeasurementTechniqueTraitTest` is the guard against the copy coming back. It
  **reads the source tree** rather than a list, so a type added later is guarded
  the day it lands : every `org\schema` class carrying `measurementMethod` or
  `measurementTechnique` must take them from `MeasurementTechniqueTrait`, must
  accept exactly what the trait accepts — the union is compared term by term, by
  reflection — and must swallow the raw row a store hands back. It catches today
  the eight types concerned, `DataFeed` and `LocationFeatureSpecification`
  included, which inherit the pair without naming it.

- `BusinessDocument` gains `$totalsAccuracy`, and the library the
  `xyz\oihana\schema\enumerations\DocumentTotalsAccuracy` enumeration it reads
  from (`EXACT` / `MINIMUM`) : **how the amounts of a document are to be read** —
  as they stand, or as a floor the final ones will exceed.

  A document is not always able to price everything it carries : a line no price
  list covers, a regulatory fee no rate covers, a carriage whose term names
  neither a rate nor a threshold. Each of them is owed and none of them can be
  quantified, so the summary adds nothing for them — a zero would claim that
  nothing is due — and what comes out is true but short. Nothing in the amounts
  themselves said so, and a reader holding the summary alone (a list, a total
  bar, a printed recap) had no way to find out without loading every line.

  🔑 **It states the consequence, not the cause.** Every reason a document has to
  be short falls under the same word, and the reasons stay where they happened :
  on the adjustment carrying no amount, on the line carrying no subtotal.

  🔑 **The accuracy answers to the same authority as the amounts.** A mirrored
  document states what its source billed, and its source priced everything it
  charged — so its reading is `EXACT`, stated rather than recomputed from a
  catalogue that is not the one the amounts came from.

  ⚠️ **An absent value states nothing, and must not be read as `EXACT`.** Unlike
  `$authority`, its immediate neighbour, whose absence carries the safe meaning,
  silence here is only silence : a document written before this property existed
  may well be a floor. A store adding the property is expected to pass over what
  it already holds.

  ⚠️ **The floor is stated beside the amounts rather than inside them**, though
  `MonetaryAmount` offers `minValue` and though that is exactly how
  `BusinessDocument::$weight` states its own. A mass is read ; an amount is also
  filtered, sorted and bounded on — and a store doing so on `value` would have
  dropped, silently, the very documents whose amounts stopped being final. The
  amounts stay whole ; the new property qualifies them.

- Adds the **reservation family** : `org\schema\Reservation`, its ten sub-types
  under `org\schema\reservations` (`BoatReservation`, `BusReservation`,
  `EventReservation`, `FlightReservation`, `FoodEstablishmentReservation`,
  `LodgingReservation`, `RentalCarReservation`, `ReservationPackage`,
  `TaxiReservation`, `TrainReservation`) and the
  `org\schema\enumerations\status\ReservationStatusType` enumeration, carrying
  the four members schema.org publishes both as constants and as the member
  classes `ReservationCancelled`, `ReservationConfirmed`, `ReservationHold` and
  `ReservationPending` — the same pairing `OrderStatus` and
  `EventAttendanceModeEnumeration` already follow. A test pins each member class
  to the constant naming it : the serialized `@type` and the constant are the
  same URI, so a consumer reading one recognises what the other wrote.

  A reservation is what a confirmation email actually contains — who booked,
  what was booked, under which name, for how much, and with which status — and
  the library had nowhere to put any of it. The sub-types add only what their
  domain needs : a boarding group for a flight, a check-in time for a room, a
  pickup location for a taxi, everything else inherited.

  🔑 **`$reservationFor` carries a `Thing`**, not a party to the booking : the
  one property saying *what* was reserved has to hold a flight, an event, a
  restaurant or a car, which is exactly the shape schema.org gives it.

  ⚠️ **The ticket property is `$reservedTicket`**, the spelling schema.org
  publishes — a payload written with any other key is dropped on the way in,
  silently, which is why a test now pins every constant of every reservation
  trait to a property that really exists.

  Property name constants ship with them : `Schema::RESERVATION_ID`,
  `Schema::UNDER_NAME`, `Schema::PARTY_SIZE`, `Schema::PICKUP_LOCATION`, … and a
  `Ticket` trait completing `org\schema\Ticket`, which had none.

- `org\schema\Event` gains the eleven properties it was missing —
  `$date`, `$funding`, `$hasParticipationOffer`, `$hasSponsorshipOffer`,
  `$performer`, `$previousStartDate`, `$recordedIn`, `$sponsor`, `$superEvent`,
  `$translator`, `$typicalAgeRange` — and
  `org\schema\enumerations\events\EventAttendanceModeEnumeration` gains its three
  members (`MIXED_`, `OFFLINE_`, `ONLINE_EVENT_ATTENDANCE_MODE`).

  An event could say it was rescheduled but not from when, could say who
  organised it but not who performed, and could name an attendance mode without
  a single value to name it with. `$superEvent` completes the pair `$subEvent`
  had been half of since the class existed.

  The `Event` property constants follow, along with a `DeliveryEvent` trait
  filling `Schema::ACCESS_CODE` / `AVAILABLE_FROM` / `AVAILABLE_THROUGH`, which
  the events wiki page had been documenting without them existing.

- Adds `xyz\oihana\schema\helpers\hydrate\hydrateFeeSpecification()`, which types
  a `xyz\oihana\schema\products\FeeSpecification` down to the rate it derives
  from.

  A fee is read in two places at once — `price` to compute an amount, `rate` to
  explain it — and the two carry different units on purpose. Typing the head
  alone would leave a consumer reading `->price` on the fee and `['price']` on
  the rate beside it, on a pair whose whole point is that both are read
  together. The issuing body is typed too, through
  `hydrateOrganizationOrPerson()`, which reads the payload's `@type` rather than
  guessing from the declared union — a plain reference (a key, a URL) is handed
  back as it stands.

  🔑 **A rate already typed is left alone**, never re-wrapped : rebuilding it
  would throw away whatever a caller has already enriched. An instance passed in
  is completed in place and handed back, so whoever holds it keeps holding it.

  ⚠️ **Only the constructor path needs this.** `Reflection::hydrate()` types both
  on its own, `FeeSpecification::$rate` declaring the attribute for it. Use the
  helper in the `products` definition of the DI container, the same way
  `hydratePhysicalQuantity()` is used for the packaging chain.

- A packaging chain can now be **filled** with what each of its levels weighs and
  occupies, through six flat keys the magic setter of
  `xyz\oihana\schema\products\Product` understands :
  `eligibleUnitQuantityWeight` / `…Volume`, `eligiblePackageQuantityWeight` /
  `…Volume`, `eligiblePalletQuantityWeight` / `…Volume`.

  `PhysicalQuantity` gave the chain somewhere to carry a measure ; this gives it
  a way to receive one. The chain assembles itself at hydration time from flat
  dataset keys, inside `setEligibleQuantityProperty()` — there is no seam
  outside the class where a caller could set a measure on a node, which is why
  the keys belong here rather than in whoever reads the dataset.

  The per-level buffer grows from three slots to five ; nothing else about the
  assembly changes, and the twelve existing tests of the magic setter pass
  untouched.

  🔑 **Nothing is computed.** A level that states no weight receives none —
  never a zero, which would read as « weightless » where the truth is
  « unknown ». Deriving a missing measure from a volume and a density would
  produce a figure indistinguishable from a stated one, and this class has no
  way to say which is which ; that belongs to whoever displays it.

  ⚠️ **A level with no unit code still assembles nothing**, weight or no weight :
  a measure with no level to name it has nowhere to go. A non-numeric measure
  reads as unknown, the same rule the quantity already followed.

- Adds `xyz\oihana\schema\products\FeeSpecification` — a fee an item owes on top
  of its price — its `xyz\oihana\schema\enumerations\FeeUnresolvedReason`
  enumeration, and `xyz\oihana\schema\products\Product::$fees` carrying them.

  A `UnitPriceSpecification` augmented with the two things a fee needs and a
  price does not : the **published rate** it derives from (`rate`, itself a
  `UnitPriceSpecification` so the rate keeps its own unit — « 215 EUR per
  tonne »), and the reason it could not be priced (`unresolvedReason`).
  Everything else is inherited : `price`, `unitCode`, `priceComponentType`,
  and `identifier` / `publisher` / `url` / `description` from `Thing`.

  🔑 **`price` is expressed in the unit the item is billed in**, never in the
  unit of the rate, so applying a fee is one multiplication — `quantity ×
  price` — with no lookup table on the consumer side. `rate` sits beside it and
  explains where the figure came from : one computes, the other accounts for
  itself, the same way an offer exposes a final price next to its
  `priceComponent[]` breakdown.

  **A list on the product, not one property per kind of fee.**
  `PriceComponentType` already enumerates several — environmental fee, deposit,
  packaging, carriage — they all behave alike, and one item may fall under more
  than one scheme.

  🔑 **A fee that cannot be priced still exists.** A rate stated per tonne needs
  a weight ; a rate stated per piece needs to know what a package holds. Where
  the catalogue is silent the entry is stored **without a `price`**, with its
  `rate` and one of `MISSING_FEE_RATE` / `MISSING_PRODUCT_MEASURE` /
  `UNKNOWN_PACKAGE_CONTENT`. « To be determined » is an answer ; a zero would
  say « nothing is owed » and be false. A consumer multiplying a quantity by an
  absent price gets zero or an error, never a wrong amount.

  ⚠️ **Not to be confused with `ExtraPriceSpecification`**, which also extends
  `UnitPriceSpecification` but serves price segmentation and has nothing to do
  with fees.

- Adds `xyz\oihana\schema\products\PhysicalQuantity`, a `QuantitativeValue` that
  also says what it weighs (`weight`) and what space it takes (`volume`), and
  hydrates the nodes of `xyz\oihana\schema\products\Product::$eligibleQuantity`.

  A quantity states how much of something there is — one pallet, one box, one
  square meter — and nothing about what that amount weighs. A packaging chain
  needs it at every step : a product sold by the box does not weigh what the
  same product weighs by the piece, and a weight that cannot name the level it
  describes is a weight nobody can use.

  ```
  eligibleQuantity : 1 parcel — weight 15.419 kg
    └ valueReference : 1.403 m² — weight 10.99 kg
  ```

  🔑 **The ratio between two levels restates the packaging chain** — how many
  pieces fit a box, how many boxes fit a pallet — without any of it being
  stored twice. Which is also why a flat list of weights beside the chain was
  turned down : nothing would keep a weight and the level it describes together.

  **Nothing narrows.** A `PhysicalQuantity` *is* a `QuantitativeValue`, so
  `$eligibleQuantity` keeps its declared `null|array|QuantitativeValue` — a
  consumer assigning a plain `QuantitativeValue` is unaffected — and
  `findEligibleQuantityByType()` keeps its `?QuantitativeValue` return. Only the
  hydration attribute and the three places building a node change.

  ⚠️ `Product::$weight`, inherited from the Schema.org mirror, is untouched : it
  remains the plain weight of the billed unit, with no unit stated and no level
  attached.

  ⚠️ **Only the first level is typed at hydration time**, `valueReference` being
  declared `mixed` — the deeper levels stay raw arrays.
  `findEligibleQuantityByType()` is the typed reading path and now rebuilds the
  requested node as a `PhysicalQuantity`, weight and volume included, whatever
  its level ; without that it would have dropped them silently.

- Adds `xyz\oihana\schema\business\documents\BusinessDocument::$weight`, what the
  goods a document covers weigh.

  A document says at length what its goods cost and nothing about what they
  weigh, yet the figure is printed on delivery notes and quotes alike, and it is
  the one a carrier is quoted from. Usually the sum, over the lines, of the
  quantity by the weight of the unit it is expressed in — the quantity already
  being in that unit, no conversion takes place, which is why a plain weight is
  enough and a calculation structure would be a burden.

  The union is the one `org\schema\OfferShippingDetails::$weight` already
  carries, widened with `array` : a plain number when the unit is implicit, a
  `QuantitativeValue` when it is stated (`{ value: 326.5456, unitCode: "KGM" }`).
  An array hydrates as the latter, `#[HydrateAs(QuantitativeValue::class)]` being
  declared for it. Borrowing the union rather than inventing one means a weight
  reads the same wherever it is met ; widening it is what lets a raw row sit in
  the property until hydration replaces it, `#[HydrateAs]` acting through
  `Reflection::hydrate()` and never through the constructor. The mirror's union
  predates that convention, and the mirror is left untouched.

  ⚠️ **Not filed under `DocumentTotals`** despite the pull of the name. That
  class is the *monetary* summary and every one of its properties is a
  `MonetaryAmount` ; a mass sitting among them would blur what the class is.
  Nor on `org\schema\ParcelDelivery`, a mirror class this hierarchy does not
  modify.

  Deliberately neutral between gross and net. Should the distinction ever be
  needed, it belongs to the `additionalType` of a `QuantitativeValue`, never to
  a second property — two weights held in parallel eventually disagree.

- Adds `xyz\oihana\schema\business\documents\DeliveryNote::$referencesOrder`, the
  purchase order(s) a delivery note answers to.

  A delivery is not the shipment of one order. A round trip loads whatever is
  ready for a customer that day, and what is ready rarely belongs to a single
  order : a note commonly carries a few lines of one order and a few of another,
  while the rest of both waits for the next departure.

  Without it the note was **the one document of the cycle with no upstream
  link** : `referencesQuote` walks a quote up to its order, `referencesOrder`
  walks an order up to its invoice, and the delivery sat outside that chain.

  ⚠️ It names the orders the note touches, not how much of each — that belongs
  to `DeliveryLine`, one line at a time.

- Adds `xyz\oihana\schema\business\documents\DeliveryLine::$referencesOrder`, the
  order a delivery line comes from, and states on `$position` that it is read
  relative to it.

  A delivery line is a fact of its own, neither a copy of the order's line nor a
  pointer to it : it says what left **on this note**, of that line, on that day.
  The quantity belongs to the delivery — which is why a line can go out in
  halves, and why a document that merely pointed at the order's lines could not
  express it.

  🔑 **Not a navigation convenience.** As soon as a note mixes several orders a
  position on its own names nothing — line 325 of which order ? — and
  `orderedQuantity` cannot even be filled when the source states the ordered
  quantity on the order alone.

  Holds the raw reference as read, or the resolved `PurchaseOrder` : the union
  names a single class, so `Reflection::hydrate()` resolves a joined row on its
  own while a bare key is left as read.

- Adds `xyz\oihana\schema\business\documents\Invoice::$referencesDeliveryNote`,
  the delivery note(s) an invoice bills.

  🔑 **Often the only way to the invoice's lines.** An end-of-month invoice is
  built from what left the warehouse during the period, and a source that stamps
  the invoice number on the delivery — not on each line — leaves this link as the
  sole path back to what was actually billed.

  The sibling of `referencesOrder`, and not a substitute for it : orders say what
  was committed to, deliveries say what went out. An order can be invoiced across
  two months, and one invoice can settle deliveries belonging to several orders ;
  neither reference alone describes that.

- Adds `xyz\oihana\schema\business\documents\BusinessDocumentLine::$includedInTotal`,
  which says whether a line counts towards the document totals.

  **An absent value means the line counts**, so every document stored before this
  property existed keeps summing exactly as it did ; only a line left out says so,
  with `false`.

  A priced line is not always a line to pay for. A quote may offer the same work
  twice — two floorings, two finishes — and expect the customer to keep one : both
  are printed, both are costed, one is billed. The lines of the discarded option
  are **ordinary lines**, with an item, a quantity and a price ; nothing about
  their content sets them apart, which is what makes the omission expensive.
  Summing them anyway has been measured, on a real quote, to overstate it by a
  factor of two. The same slot serves anything shown but not owed.

  ⚠️ It records **that** a line is out, never **why** : reading it as « this line
  is a variant » would narrow a fact that also covers informational fees and
  amounts quoted for reference.

- Adds `xyz\oihana\schema\business\documents\BusinessDocumentLine::$section`, the
  heading a line belongs to when a document is written in chapters — « roof
  frame », « oak flooring », « laying ».

  A plain label, repeated on every line of the same group, and deliberately
  nothing more : no section class, no nesting, no subtotal of its own. The
  grouping is whatever shares the label. That is enough to print a document in
  chapters, and cheap enough to be worth carrying even while nothing reads it —
  the alternative being to drop, at read time, a structure the source states.

  🚨 **The group's subtotal is never stored** — here or beside it. A recap amount
  living next to the lines it recaps is the shortest path to counting the same
  goods twice ; it is derived, and it stays derived.

  Distinct from the inherited `description`, which names the item : a description
  belongs to one line, a heading is shared by several.

- Adds `xyz\oihana\schema\business\documents\BusinessDocument::$authority` and its
  `xyz\oihana\schema\enumerations\BusinessDocumentAuthority` enumeration
  (`OWNED` / `MIRRORED`) — which system holds the truth about a document : ours,
  or the one it was harvested from.

  **An absent value means the document is ours.** Only what comes from elsewhere
  states it, so nothing stored before this property existed changes meaning.

  It answers a question no other property does. The class says what the document
  *is*, `direction` says which side of the trade we stand on, `status` says where
  it stands in its lifecycle — none of them says **who may change it**. The
  distinction only becomes visible once documents of both origins share a
  collection : a quote drafted here and an invoice mirrored from an ERP look
  alike, yet a write on the second is a correction the next refresh erases without
  a word, and whoever made it never learns that it was lost.

  ⚠️ **The enumeration states the fact ; it does not enforce it.** Refusing the
  write belongs to whoever exposes the document — a schema carries meaning, not
  permissions.

- Adds three hydration helpers, closing the last header slots of a business
  document that came back as raw arrays :
  `xyz\oihana\schema\helpers\hydrate\documents\hydrateDocumentTotals()`,
  `xyz\oihana\schema\helpers\hydrate\documents\hydrateAdjustment()` and
  `xyz\oihana\schema\helpers\hydrate\hydrateParcelDelivery()`.

  They answer one limit, the same one `hydrateDocumentLine()` was written for :
  a constructor **assigns flat**, so a class built that way never types anything
  nested. `DocumentTotals`, `Adjustment` and `TaxDetail` all descend from
  `Thing`, which is precisely what sends them down the constructor path — and
  leaves an amount as `[ 'value' => 62.4 , 'currency' => 'EUR' ]` where the class
  declares a `MonetaryAmount`.

  **`hydrateDocumentTotals()` and `hydrateAdjustment()` go through
  `Reflection::hydrate()`**, which honors the `#[HydrateAs]` / `#[HydrateWith]`
  attributes — and honors them **at every depth**, since it recurses into each
  nested class in its turn. One call on an adjustment therefore types its
  `amount`, its `taxes`, and the `basisAmount` / `taxAmount` each `TaxDetail`
  declares of its own. Nothing had to be added for `TaxDetail` or
  `MonetaryAmount`: the attributes were already there, only the path that reads
  them was missing.

  **`hydrateParcelDelivery()` takes the other route** — the constructor, then its
  references one by one — because reflection would bring nothing here :
  `ParcelDelivery` declares no attribute on `deliveryAddress`,
  `hasDeliveryMethod` or `hasDeliveryRoute`, so the three would stay raw while
  the strictness of reflection dropped whatever a stored delivery carries beyond
  the Schema.org names. It resolves both addresses through
  `hydratePostalAddress()`, the two travel terms through `hydrateDefinedTerm()`,
  and the carrier through `hydrateOrganizationOrPerson()` — the `Organization|Person`
  union a property type cannot settle alone.

  `hydrateAdjustment()` is born with one rule of its own : an **empty list is
  kept as an empty list**, where the rest of the family answers `null`. « This
  document has no adjustment » is an answer worth serving, and a consumer
  mapping over the value deserves the empty list it can map over. The rule stops
  at the top-level list handed to the helper — a non-empty list that hydrates to
  nothing still answers `null`, « nothing here was readable » being a different
  statement from « there is nothing here ».

  🔑 **The two travel terms are parameters, not hard-wired classes**
  (`class-string<DefinedTerm>`, defaulting to `DeliveryMethodTerm` and
  `DeliveryRouteTerm`), and that is why the helper lives under `xyz\oihana`
  while `ParcelDelivery` stays plain `org\schema`. Declaring the thesaurus
  classes as attributes on the Schema.org class would have made the lower layer
  depend on the upper one; a parameter keeps the dependency pointing the right
  way, and lets any `DefinedTerm` subclass take their place.

- Adds `xyz\oihana\schema\business\documents\BusinessDocument::$assignedSeller`
  (`null|int|string|array|Person`), the salesperson a document is assigned to —
  who carries the deal, as opposed to the `seller` who issues it. The two were
  conflated until now, and the conflation had a cost : one organization issues
  every document of a sales cycle, so `seller` cannot answer « whose quotes are
  these ». That question is the one a salesperson's own resources are scoped by,
  through `sellerKey()` — the same pivot `Customer::$assignedSeller` already
  serves on the customer side.

  The name, the shape and the meaning are taken from
  `xyz\oihana\schema\organizations\Customer::$assignedSeller` unchanged, because
  a document commonly gets its own from the customer's — and then keeps it : a
  customer reassigned next quarter must not rewrite who took last quarter's
  order, which is exactly why the value is carried on the document rather than
  read back through the customer.

  No `#[HydrateAs]` is declared, and none is needed : the union names a single
  class, so `Reflection::hydrate()` resolves a joined row into a `Person` on its
  own — and each entry of a joined list, the plural the property name announces
  — while a bare key (string or integer) is left as read. The constructor path
  keeps assigning raw, as everywhere else. `ASSIGNED_SELLER` joins
  `BusinessDocumentTrait`, whose constants are now explicitly `public` like
  every other constants trait, and the suite covers the constant (including its
  agreement with `Oihana::ASSIGNED_SELLER`), the default, the three shapes on
  the constructor path, the single/list/bare-key resolution on the reflection
  path, and the coexistence with the `seller` it must not replace.

- Adds `xyz\oihana\schema\business\documents\BusinessDocumentLine::$freeReason`
  (`null|array|DefinedTerm`, `#[HydrateAs(DefinedTerm::class)]`), why the goods
  on a line leave without being invoiced — a gift, a breakage, a sample, goods
  that were the customer's to begin with. Its presence is what says the line is
  offered : there is deliberately no boolean beside it, since an ERP carrying
  both a flag and a reason has been observed with the two drifting apart, and a
  line claiming to be a gift while still charging money is the one thing the
  property exists to prevent. The term is designated by its code and its label
  (`id` + `name`), never by its storage key — a controlled vocabulary
  re-harvested into a fresh collection is renumbered, and a line pointing at a
  key would silently designate another term. The shape reuses
  `PricingCondition::$category` exactly, so a consumer reads a resolved term the
  same way in both places : a joined row hydrates into a `DefinedTerm` through
  `Reflection::hydrate`, a raw array passed to the constructor stays as read.

- Adds `xyz\oihana\schema\business\documents\BusinessDocumentLine::$technicalNote`
  (`?string`), a note meant for whoever prepares the goods, never for the
  customer. It is the sibling of the inherited `description`, which is what the
  customer reads on the document : « reprendre les 3 colis palette 12, ne pas
  remettre en stock » belongs on the picking slip and nowhere else, and keeping
  the two apart is what lets a document be printed twice, for two audiences,
  from a single line. Note that the property serializes like any other — a
  renderer addressing the customer is what must leave it out, the type does not
  do it on its own.

  `FREE_REASON` and `TECHNICAL_NOTE` join `BusinessDocumentLineTrait`, and the
  suite covers the constants, the defaults, the constructor path of both, the
  Reflection hydration of the reason into a `DefinedTerm`, and the coexistence
  of the technical note with the `description` it must not replace.

- Adds delivery routes — the recurring circuits an own-fleet vehicle runs — as a
  new `xyz\oihana\schema\shipping` namespace plus one thesaurus term, filling a
  gap the library only half covered : `DeliveryMethodTerm` said *how* an order
  travels and what that costs, but nothing said *on which passage* it travels,
  nor which addresses a given circuit serves. The two are orthogonal — a dozen
  routes may all be run under the single "own fleet" method, and a route carries
  no charge of its own.

  `xyz\oihana\schema\thesaurus\DeliveryRouteTerm` (extends `ThesaurusTerm`)
  describes the circuit itself : `byDay`, the days it is on the road, in the
  `DayOfWeek` vocabulary `Schedule::$byDay` already uses — an empty list means a
  route defined but not yet scheduled, which is not the `null` of a route whose
  days were never read — and `assignedPOS`, the warehouse it departs from,
  reusing the property name, the shape and the capitalized spelling
  `Customer::$assignedPOS` carries for the point of sale a customer is attached
  to. A joined row resolves into a `Warehouse`, a bare reference stays as read.

  `xyz\oihana\schema\shipping\DeliveryRouteAssignment` (extends
  `StructuredValue`) is the other half : the pairing of a route with one
  address, carrying what only that pairing knows — `route` (the reference,
  resolved into a `DeliveryRouteTerm` once joined), `byDay` (the days the route
  serves *this* address, always a subset of the days it runs), `position` (the
  order of passage), `startTime` / `endTime` (`HH:MM` bounds, independent of one
  another) and `weekFrom` / `weekThrough` (ISO week numbers, for a stop that
  only exists part of the year — deliberately not named `validFrom` /
  `validThrough`, which carry dates everywhere else in the library and would
  make the type a lie).

  The two ends are wired : `Site::$deliveryRoute` lists the assignments serving
  an address — a list, since a same address is commonly visited by more than one
  circuit — hydrated element by element through `#[HydrateWith]`, and
  `ParcelDelivery::$hasDeliveryRoute` names the route a delivery travels on,
  mirroring the `hasDeliveryMethod` it sits next to. Nothing anywhere copies a
  route's label : an assignment holds the bare reference, so renaming a circuit
  is a single write in the thesaurus. A business document is the deliberate
  exception, freezing what it names so a quote keeps saying what was chosen.

  New hydrator `hydrateDeliveryRouteAssignment()`, called by
  `hydrateCustomerSite()`, turns stored rows into assignments and resolves each
  nested route when the joined reference row is present — a bare code is left
  alone, since building a term out of a string would claim a label nobody read.
  Constants join `DeliveryRouteTermTrait` and the new
  `constants/traits/shipping/DeliveryRouteAssignment`, aggregated through
  `ThesaurusTrait` and `ShippingTrait` into `Oihana`; the six values shared with
  other entities are redeclared identically (the house pattern — a divergent
  value would be fatal at class load), and the suite covers that composition
  explicitly, since nothing else would catch it.

- Composes `xyz\oihana\schema\traits\HasColor` on
  `xyz\oihana\schema\business\documents\BusinessDocumentLine`, so a line can
  carry the same optional `#RRGGBB` house color the thesaurus families and
  `ProductType` already carry. A document line is what an interface actually
  draws — a quote grid, a picking list, an order preview — and until now the
  only way to tint one was to walk back to the item, then to its type, hoping
  something was set there ; a line highlighted for its own reason (an
  out-of-stock item, a renegotiated price, a block being assembled) had nowhere
  to say so. The `COLOR` constant joins `BusinessDocumentLineTrait` with the
  same `'color'` value the other declaring traits use, and the suite covers the
  constant, the default and the constructor path.

- Adds `xyz\oihana\schema\business\documents\Adjustment::$taxes`
  (`null|array|TaxDetail`, `#[HydrateWith(TaxDetail::class)]`), the tax an
  adjustment owes on its own account. A charge is rarely tax-free, and its rate
  is not necessarily the rate of what it accompanies : a shipping fee answers to
  the carrier, an environmental contribution to its own schedule. Until now the
  only place such a tax could land was a document-level total, which said how
  much was owed without ever saying what had produced it — a reader adding up
  the lines found a remainder no field explained. The property reuses the shape
  of `BusinessDocumentLine::$taxes` (one `TaxDetail` per rate, each carrying its
  basis and its amount), so a consumer reads the tax of a charge with the code
  that already reads the tax of a line. The `TAXES` constant joins
  `AdjustmentTrait` — an identical redeclaration of the value already composed
  into `DocumentsTrait` by `BusinessDocumentLineTrait` and
  `BusinessDocumentTrait`, hence conflict-free — and the suite covers the
  constant, the default and the `Reflection::hydrate()` conversion into
  `TaxDetail` objects.

- Adds `xyz\oihana\schema\enumerations\PriceType::SELLING_UNIT_PRICE`
  (`https://schema.oihana.xyz/SellingUnitPrice`), the real selling price
  expressed per unit of sale — the tariff price converted into the unit the
  customer actually buys. It completes the house pricing ladder next to
  `SELLING_REFERENCE` (the T4 reference price) and `SELLING_FORCED`. The class,
  which had no suite of its own, is now covered by a new `PriceTypeTest`
  (the `PriceTypeEnumeration` lineage, the inherited schema.org constants, the
  seven house constants, the new one and `includes()`).

- Adds `xyz\oihana\schema\business\documents\BusinessDocumentLine::$additionalProperty`
  (`null|array|PropertyValue`, `#[HydrateWith(PropertyValue::class)]`), the
  schema.org extension point the line was missing while the other commerce
  types of the library (`Person`, `Company`, `PricingCondition`, `Product`…)
  already carried it — a line can now say what no dedicated property covers
  (a lot number, a serial number, an ERP-specific line flag) as
  `PropertyValue` pairs, readable through `GetAdditionalPropertyTrait`
  consumers. The `ADDITIONAL_PROPERTY` constant joins
  `BusinessDocumentLineTrait` (an identical redeclaration of the value already
  composed into `Oihana`, hence conflict-free), and the test suite covers the
  constant, the default, the raw-array constructor path and the
  `Reflection::hydrate()` conversion into `PropertyValue` objects.

- Adds static analysis to the project : `phpstan/phpstan` as a dev dependency,
  a `phpstan.neon` covering `src`, and a `composer phpstan` script. The level is
  set to **5** and is meant as a non-regression floor, raised one batch at a time
  as the reported errors get fixed. Level 6 is deliberately skipped for now :
  96% of what it adds is a single identifier (`missingType.iterableValue`, ~730
  hits across 161 files), which asks every `array` member of a union to document
  its value type — a typing convention this library never adopted, and not a list
  of defects. For the record, the error count per level on `src` at the time of
  writing : 1 (level 0), 6, 9, 10, 29, 29 (level 5), 756 (level 6), 788, 788,
  825, 944 (level 10). The CI workflow is left untouched and still runs the test
  suite only.

- Adds `org\schema\ParcelDelivery::$requestedDeliveryDate`
  (`null|string|int`), the date the *customer asks* the parcel to be delivered
  on. It says something `expectedArrivalFrom` / `expectedArrivalUntil` do not :
  those bound the window the carrier says the parcel *may* arrive in, and stay
  free to express it later, once the carrier has answered. The property fills a
  hole `BusinessDocument::$orderDelivery` already promised in its docblock
  ("the shipping address, the delivery method and the requested date") without
  anything backing it.
- Adds `org\schema\constants\traits\ParcelDelivery`, the property-name trait the
  type was missing while all its neighbours had one — consumers had nothing but
  hard-coded strings for `deliveryAddress`, `hasDeliveryMethod`,
  `trackingNumber`… The twelve constants are aggregated into
  `org\schema\constants\traits\Properties`, hence reachable from
  `org\schema\constants\Schema`. `PROVIDER` is redeclared with its existing
  value (`'provider'`), as the seven other traits of the aggregator already
  declaring it do — identical redeclarations compose without conflict.
- Adds `xyz\oihana\schema\places\CustomPostalAddress`, a `PostalAddress`
  subclass whose sole member is `CONTEXT = Oihana::SCHEMA`, so
  `getSchemaType()` yields `https://schema.oihana.xyz/CustomPostalAddress`. A
  delivery address is not always picked from an address book : it can be
  dictated on the spot, for a place no record describes. This type lets a frozen
  copy *say* so in its `additionalType`, instead of leaving it to be inferred
  from the absence of a reference key — an inference that flips the day such
  addresses do get recorded. It exists to name a type, never to hydrate into,
  and appears in no property union.

- Adds `addressDepartment` to `org\schema\traits\PostalAddressTrait` — the
  French second-level administrative division, between the locality and the
  region. Not a Schema.org term (the `ADDRESS_DEPARTMENT` /
  `FULL_ADDRESS_DEPARTMENT` constants already existed on
  `org\schema\constants\traits\PostalAddress`, unused, ahead of this
  property) : a deliberate, documented exception to the library's usual
  `org\schema` = pure Schema.org mirror rule, kept simple rather than
  introducing a house `PostalAddress` subclass just to carry one ERP-sourced
  field. Covered by a new `PostalAddressTest` (defaults, constructor, direct
  assignment, property-name constants) and a new
  `HydratePostalAddressTest::testHydratesAddressDepartment` case.

- Adds `org\schema\traits\helpers\GetAdditionalPropertyTrait`, the read
  counterpart of `SetAdditionalPropertyTrait` : `getAdditionalPropertyValue()`
  looks up a `propertyID` in the thing's `additionalProperty` list and returns
  its `value` (or `null` when absent), and `hasAdditionalPropertyFlag()` wraps
  it with `filter_var( … , FILTER_VALIDATE_BOOLEAN )` so a flag reads the same
  whether the stored value is a real boolean, the string `"1"` or the number
  `1`. Both the hydrated `PropertyValue` objects and the plain arrays a
  document comes back as when nothing re-hydrated it are honoured. Built on
  top of it, two new domain traits answer the flag questions asked throughout
  the business-documents code by name instead of by raw `additionalProperty`
  lookup : `xyz\oihana\schema\traits\people\EmployeeFlagsTrait`
  (`isDeliveryNoteRecipient()`, `isDocumentRecipient()`,
  `isInvoiceRecipient()`, `isOrderRecipient()`, `isQuoteRecipient()`,
  `showsApplications()`, backed by `PersonAdditionalProperty`) and
  `xyz\oihana\schema\traits\places\SiteFlagsTrait` (`isBillingAddress()`,
  `isConstructionSite()`, `isDefaultAddress()`, `isDeliveryAddress()`,
  `isShippingAddress()`, backed by `Oihana`'s site constants). `Person` now
  composes `GetAdditionalPropertyTrait`, `CustomerEmployee` composes
  `EmployeeFlagsTrait` directly, and `CustomerSite`/`ProviderSite` compose
  `SiteFlagsTrait`. Covered by three new suites
  (`GetAdditionalPropertyTraitTest`, `EmployeeFlagsTraitTest`,
  `SiteFlagsTraitTest`), including the tolerant-flag data provider and the
  case of a site claiming none of the flags.
- Adds `xyz\oihana\schema\thesaurus\DeliveryMethodTerm`, a `ThesaurusTerm`
  carrying what a delivery method costs : `shippingRate` (the flat carriage),
  `freeShippingThreshold` (the order value above which carriage is free, `null`
  meaning never free) and `vat` (raw tax code, or the resolved `TaxRate` once
  joined). The two amounts are scalars rather than `MonetaryAmount` instances so
  a term hydrates directly from a flat table row. Property names come from the
  new `DeliveryMethodTermTrait`, aggregated into `ThesaurusTrait`.
- Adds `xyz\oihana\schema\enumerations\ShippingChargeTiming` (`AT_ORDER`,
  `AT_DELIVERY`) and backs it with a new `DeliveryMethodTerm::$chargeTiming`
  property (`CHARGE_TIMING` in `DeliveryMethodTermTrait`), so a delivery method
  can say when its carriage amount is locked in, alongside what it costs.
  `null` leaves the timing unspecified. Covered by a new
  `ShippingChargeTimingTest` and new `DeliveryMethodTermTest` cases (defaults,
  assignment, constructor and reflection hydration paths).
- Adds `org\schema\helpers\hydrate\hydrateOrganizationOrPerson()` and
  `xyz\oihana\schema\helpers\hydrate\documents\hydrateBusinessDocument()`, the
  helper-layer counterparts of the `#[HydrateWith]` fix below.
  `hydrateOrganizationOrPerson()` resolves an `Organization|Person` payload from
  its JSON-LD `@type` (`Person` → `Person`, anything else — `Organization` itself
  or one of its many subtypes — → `Organization`, the safe default when `@type`
  is absent), and accepts optional `$organizationClass`/`$personClass` overrides
  so a caller can pin the result to a business subtype (e.g. `Customer`,
  `CustomerEmployee`) instead of the plain Schema.org class.
  `hydrateBusinessDocument()` hydrates a whole document through
  `Reflection::hydrate()` and takes an optional `$class` parameter (default
  `BusinessDocument::class`) so the same function serves every subclass
  (`Quote`, `PurchaseOrder`, `Invoice`, `CreditNote`, `DebitNote`,
  `DeliveryNote`, `GoodsReceiptConfirmation`, `Receipt`, `RemittanceAdvice`,
  `Statement`). Since the attributes now settle the unions on their own, what
  these two add over a direct `Reflection::hydrate()` call is the
  single/indexed-list/passthrough input handling shared by the whole helpers
  layer. Both are registered in `autoload.files` and covered by two new suites
  (`HydrateOrganizationOrPersonTest`, `HydrateBusinessDocumentTest` — 16 tests).
- Adds the `xyz\oihana\schema\helpers\hydrate\documents` namespace — the first
  `documents` sub-layer of the hydration helpers — with `hydrateDocumentLine()`
  and `hydrateDocumentLineItem()`. A `BusinessDocument` served by an API carries
  its `documentLines` as raw arrays : the constructor's shallow assignment leaves
  them that way, so a line's `price`, `quantity`, `subtotal`, `taxes`,
  `adjustments` and `total` never become objects. `hydrateDocumentLine()` handles
  the three usual shapes (single line / indexed list of lines / passthrough) and
  builds each line through `Reflection::hydrate()` rather than the constructor —
  the only path that honors the `#[HydrateAs]` / `#[HydrateWith]` attributes
  already declared on `BusinessDocumentLine`, so nothing about the mapping is
  duplicated in the helper (the reflection instance is kept `static`, so a whole
  document costs one hydration plan, not one per line). `item` is the exception :
  its `Product|Service` union cannot be resolved from the property type alone
  (reflection would always pick `Product`, even for a service), so
  `hydrateDocumentLineItem()` reads the payload's JSON-LD `@type` — a type ending
  with `Service` gives an `org\schema\Service`, anything else the
  commerce-enriched `xyz\oihana\schema\products\Product` (itself an
  `org\schema\Product`, so the line's declared type still holds), with its own
  `eligibleQuantity` / `inventoryLevel` references hydrated. Both functions are
  registered in `autoload.files` and covered by two new suites
  (`HydrateDocumentLineTest`, `HydrateDocumentLineItemTest` — 15 tests) spanning
  the nested references, the `@type` resolution and its fallbacks, the indexed
  list, the already-hydrated input and the passthrough.
- Adds `org\schema\creativeWork\Credential` (extends `CreativeWork`) — the
  schema.org parent type of `EducationalOccupationalCredential`, "a certificate
  that is used to verify the identity of a person or entity". It carries the four
  properties schema.org defines on `Credential` : `credentialCategory`
  (`null|string|array|DefinedTerm`), `recognizedBy`
  (`null|string|array|Organization`), `validFor`
  (`null|string|array|int|float|Duration`) and `validIn`
  (`null|string|array|AdministrativeArea`) — each including `array` so raw,
  pre-hydration payloads survive the constructor's shallow assignment. The
  matching `org\schema\constants\traits\Credential` constants trait
  (`CREDENTIAL_CATEGORY`, `RECOGNIZED_BY`, `VALID_FOR`, `VALID_IN`) is aggregated
  into `Schema`/`Prop` through `Properties`, and composed by the
  `EducationalOccupationCredential` trait so the educational subtype keeps
  exposing them. Covered by the new `CredentialTest` and
  `EducationalOccupationalCredentialTest` suites (defaults, lineage, schema type,
  constant aggregation, scalar/structured/array typing, both hydration paths and
  `jsonSerialize`).
- Adds the `xyz\oihana\schema\enumerations\BusinessDocumentDirection` enumeration
  (`Sale` / `Purchase`) and two header properties to `BusinessDocument` under
  `xyz\oihana\schema\business\documents` — `direction`
  (`null|string|BusinessDocumentDirection`), the commercial direction of the
  document from the operator's point of view (which of `seller` / `customer` is
  the operator's own organization), orthogonal to the document's type and to its
  `BusinessDocumentStatus` lifecycle ; and `author`
  (`null|Organization|Person|array`), the party who authored the document,
  reusing the Schema.org `author` name. Their constants (`DIRECTION`, `AUTHOR`)
  are added to `BusinessDocumentTrait`. Both properties default to `null` and the
  class stays covered at 100%, with a new `BusinessDocumentDirectionTest` suite
  (lineage, constants and `includes`) and the `BusinessDocument` suite extended
  for the two new constants, defaults and hydration.
- Adds `xyz\oihana\schema\thesaurus\ProductPriceCategoryTerm` (extends `Concept`,
  `use HasColor`, `HasTreeMetrics`) — a product **price** category (a tariff
  family used to scope pricing rules and conditions), the second hierarchical
  and colored thesaurus family alongside `ProductCategoryTerm`. It is kept as its
  own class rather than reusing `ProductCategoryTerm` so a term's `@type` stays
  meaningful : a price category never advertises itself as a catalog category.
  It shares the exact same shape — the SKOS `broader`/`narrower` relations and
  `@context` from `Concept`, the `color` from `HasColor`, and the projection-only
  `childrenCount` from `HasTreeMetrics` (`isLeaf` ⟺ `childrenCount === 0`).
  Covered at 100% by the new `ProductPriceCategoryTermTest` suite (defaults, the
  `Concept`/`DefinedTerm` lineage, the `HasColor`/`HasTreeMetrics` composition,
  the relation and `CHILDREN_COUNT` constants and their `Oihana` aggregation, the
  distinction from `ProductCategoryTerm`, and both hydration paths — raw
  constructor assignment vs the reflection path).
- Adds six resolved, display-only target properties to `PricingCondition` under
  `xyz\oihana\schema\products` — `category` (`DefinedTerm`), `customer`
  (`Customer`), `product` (`Product`), `provider` (`Provider`), `subsidiary`
  (`Subsidiary`) and `warehouse` (`Warehouse`). Each is the hydrated twin of an
  id the resolver already reads off the `selector` (`itemId` for
  `category`/`product`, `customerId` for `customer`, `providerId` for `provider`,
  `areaServed` for `subsidiary`/`warehouse`): the resolver never reads them, they
  exist only to display the entity a condition targets. All six are single value
  objects typed `null|array|X`, hydrated through `#[HydrateAs]` and defaulting to
  `null`. Their constants are added to the products `PricingCondition` trait,
  surfacing `category` / `customer` / `product` / `provider` / `subsidiary` /
  `warehouse` on the `Oihana` aggregator (`category`, `customer`, `product` and
  `provider` were already carried, with the same value, by other product traits),
  and the class stays covered at 100%.
- Adds four header properties to `BusinessDocument` under
  `xyz\oihana\schema\business\documents` — `billingAddress` (`PostalAddress`),
  `contact` (`Person`, the interlocutor a document is dealt with — a concept
  absent from Schema.org's commercial documents), `orderDelivery`
  (`ParcelDelivery`, the delivery address / method / requested date, reusing the
  name already used by `DeliveryNote`) and `pointOfSale` (`Place`, the outlet
  the document is bound to). All four are single value objects hydrated through
  `#[HydrateAs]` and meant to be stored as frozen copies so a document stays
  self-contained. Their constants are added to `BusinessDocumentTrait`, surfacing
  `billingAddress` / `contact` / `orderDelivery` / `pointOfSale` on the `Oihana`
  aggregator (`orderDelivery` was already carried, with the same value, by
  `DeliveryNoteTrait`), and the `business-documents` wiki page is updated (FR + EN).
- Adds the `PricingAreaScope` enumeration under
  `xyz\oihana\schema\enumerations` — the granularity of the place a
  `PricingCondition` is valid at, resolved most-specific-first: `WAREHOUSE`
  (one point of sale) outranks `COMPANY` (every point of sale of a company),
  which outranks `GROUP`, which outranks the catch-all `ALL`. The
  `PricingConditionSelector` gains a matching `areaScope` property (typed
  `null|string|PricingAreaScope`) telling the resolver *what kind* of place its
  `areaServed` carries, and `areaServed` is widened from `?string` to
  `null|int|string|Place|GeoShape|AdministrativeArea|array` so a condition can
  be scoped to a raw id, a `Place`, a `GeoShape` or an `AdministrativeArea`. Its
  property-constant trait surfaces `areaScope` on the `Oihana` aggregator, and
  both the enumeration and the selector are covered at 100%.
- `hydrateWarehouse()` now hydrates the `address` property of a `Warehouse`:
  when the incoming `address` is a plain array (and not already a
  `PostalAddress`), it is passed through `hydratePostalAddress()`, mirroring the
  existing `ownedBy` → `Subsidiary` handling. Covered by a new
  `HydrateWarehouseTest::testHydratesThePostalAddress` case.
- Adds the `customerKeys()` account pivot under
  `xyz\oihana\schema\helpers\pivots` — the plural counterpart of `customerKey()`:
  it resolves every `CustomerEmployee` identity of an authenticated account and
  returns the deduplicated `_key` list of the customer organizations it is a
  contact for (`worksFor`), for scoping the resources of the customer(s) an
  account represents. Registered in the autoload `files` and documented in the
  `helpers` wiki page (FR + EN).
- Adds `CustomerOffer` under `xyz\oihana\schema\products` — a sell offer priced
  for one specific customer, specializing `OfferForPurchase`. It reuses the whole
  inherited pricing surface (`price`, `priceCurrency`, `priceSpecification`,
  `eligibleCustomerType`, `availableAtOrFrom`, `validFrom` / `validThrough`,
  `seller`) and adds two own properties: `customer` (a lightweight reference to
  the beneficiary, hydrated as `Customer`) and `appliedCondition` (the
  `PricingCondition` that produced the price, hydrated through `#[HydrateAs]`,
  `null` when the base tariff applies as-is). Its property-constant trait is
  wired into `ProductsTrait`, surfacing `customer` / `appliedCondition` on the
  `Oihana` aggregator, and it is documented in the `products` wiki page (FR + EN).
- Adds the `SELLING_MARGIN` price component type under
  `xyz\oihana\schema\enumerations\PriceComponentType`
  (`https://schema.oihana.xyz/SellingMargin`) — the selling margin (selling
  price minus cost price), carried as a `priceComponent` of a compound price
  specification on the sell side.
- Adds `PricingCondition` and its `PricingConditionSelector`, under
  `xyz\oihana\schema\products` — a conditional pricing rule: a discount (or a
  tariff substitution) granted to a scoped set of buyers on a scoped set of
  items, valid over a period. It is the sell-side twin of a provider buying
  condition, resolved most-specific-first for a given (customer, item, place)
  context.
  - `PricingConditionSelector` (a `StructuredValue`) carries the scope on three
    axes: the buyer (`customerScope` + `customerId`), the item (`itemScope` +
    `itemId`, refined by `categoryLevel` for hierarchical categories) and the
    place (`areaServed`). A `providerId` further restricts the condition to a
    targeted provider.
  - `PricingCondition` (a `StructuredValue`) carries at most one of three
    mutually exclusive effects — a list of stacked `adjustment` (`Adjustment`)
    applied in order, a `substitutesSegment` (`PriceSegmentation`, applied
    instead of a discount) or a `fixedPrice` (`MonetaryAmount`) imposing a fixed
    net price — plus a `free` flag marking the item as granted free of charge,
    `excludedCustomers` / `excludedProducts` exceptions, a `validFrom` /
    `validThrough` window, and an optional `quantityDiscount`
    (`PriceQuantityDiscount`). It also carries an `additionalProperty` for
    not-yet-modelled properties, hydrated as `PropertyValue` instances through
    `#[HydrateWith]`. `adjustment` is now **always a list** — hydrated element
    by element through `#[HydrateWith]` — so even a single adjustment must be
    wrapped in an array; the remaining nested effects and the selector hydrate
    through `#[HydrateAs]`.
- Adds the `PricingTargetScope` (`INDIVIDUAL` / `GROUP` / `COMPANY` / `ALL`) and
  `PricingItemScope` (`PRODUCT` / `CATEGORY` / `PROVIDER` / `ALL`) enumerations
  under `xyz\oihana\schema\enumerations`, driving the two resolution axes of a
  `PricingCondition`.
- Wires the two new property-constant traits into `ProductsTrait` (so the
  constants surface on the `Oihana` aggregator) and documents the whole in the
  `products` wiki page (FR + EN).
- Adds the `HasPricingMarkup` trait under `xyz\oihana\schema\traits` — an
  optional `pricingMarkup` guardrail carried as a `null|array|QuantitativeValue`
  (`minValue` floor, `maxValue` ceiling, `value` target, `unitCode` and
  `valueReference` naming the base, e.g. `PriceType::COGS`), hydrated through
  `#[HydrateAs]`. It models a commercial bound on the markup a seller may quote,
  never a price effect (those stay on `PricingCondition`). The trait is not yet
  composed by any class — it is provided for opt-in use, mirroring `HasColor`.

- Adds the house display `color` to `xyz\oihana\schema\products\ProductType`,
  through the shared `HasColor` trait — the same `#RRGGBB` presentation hint the
  thesaurus families already carry, so a product type can be tinted in a user
  interface like any other classification term. `ProductType` stays a flat
  `DefinedTerm` (no SKOS hierarchy, unlike `ProductCategoryTerm`) : only the
  color is borrowed, not the thesaurus shape. The matching `COLOR` constant joins
  `STOCKABLE` and `TRACKABLE` in the `constants\traits\products\ProductType`
  trait, hence in `Oihana` — its `'color'` value matches the other `COLOR` keys
  already aggregated there, so the trait constants stay compatible. The class,
  which had no suite of its own, is now covered by a new `ProductTypeTest`
  (defaults, the `DefinedTerm` lineage, `@context`, the `HasColor` composition,
  the constant aggregation into `Oihana`, both hydration paths and
  `jsonSerialize` with and without a color).

### Changed

- **Behavior change.** `hydrateDocumentLine()` now keeps an **empty list as an
  empty list**, where it used to answer `null` — aligning it with
  `hydrateAdjustment()`, born with that rule. The lines and the adjustments of a
  document are the two places where « there are none » is an answer worth
  serving : a draft is commonly born without a single line, and the key vanished
  from the serialized shape, so a consumer mapping over it fell on an absent
  value rather than on the empty list it could map over.

  The rule is narrow, and stays narrow on purpose. It applies to the **top-level
  list handed to the helper**, not to the nested references it resolves : a
  non-empty list that hydrates to nothing still answers `null`, because « nothing
  here was readable » is a different statement from « there is nothing here ».
  And no other helper of the family changes — the uniform `[] => null` settled
  below still holds for `hydrateCustomer`, `hydrateCustomerSite`,
  `hydrateDeliveryRouteAssignment` and the rest, nested references included.

  A consumer that received `null` from `hydrateDocumentLine( [] )` now receives
  `[]`. Every other input answers exactly as before.

- Replaces `cacheResult="false"` with `recordTestRunHistory="false"` in
  `phpunit.xml` : the former is deprecated and removed in PHPUnit 14. The
  attribute is set rather than dropped, because PHPUnit defaults it to `true`
  when neither attribute is present — deleting the line would have turned the
  run history on instead of preserving the current behavior. `false` is the
  value that matches this suite : it declares no `executionOrder`, so nothing
  reads the history it would write. The run is back to a clean
  `OK (1799 tests, 6118 assertions)`.

- **Behavior change.** The hydration helpers that resolve nested references now
  write the nested helper's answer as is, `null` included. Where the payload
  held an array that resolves to nothing — an empty list, a list of unhydratable
  entries — the property was left holding that raw array; it now holds `null`.
  Affects `hydrateCustomer`, `hydrateCustomerEmployee`, `hydrateCustomerSite`,
  `hydrateDeliveryRouteAssignment`, `hydrateBusinessDocument` and
  `hydrateDocumentLine`, across every nested reference they resolve.

  A consumer that received `[]` will now receive `null`. Concretely, a site
  served by no delivery route used to answer `deliveryRoute => []` when read
  through `hydrateCustomerSite()` but `null` when read through
  `hydrateDeliveryRouteAssignment()` directly — the same fact in two shapes,
  depending on the path taken. Code that iterated the result without a guard was
  working by accident on one path and broken on the other; `null` is now the
  single answer both paths give.

  The cause was a `if ( $result !== null )` guard wrapping each assignment. It
  never protected a well-formed value — no nested helper returns `null` on data
  it can hydrate — so its only effect was to restore the raw array the helper
  had just refused. The guard is now on the input instead: a nested reference is
  hydrated only when the raw value is an array, which also means a string
  reference or an already typed instance is no longer passed through the helper
  at all, and a property the payload never carried is not materialized to
  `null`. This is the idiom `hydrateWarehouse`, `hydrateStockLevel` and
  `hydrateAggregateOffer` already used.

- Renames `org\schema\enumerations\PriceTypeEnumeration::MinimumAdvertisedPrice`
  to `MINIMUM_ADVERTISED_PRICE`, the last camel-cased constant of the class,
  now aligned on the SCREAMING_SNAKE_CASE convention every other enumeration
  constant of the library follows. The value is unchanged and nothing in `src`
  or `tests` referenced the old name. The constants are also reordered
  alphabetically (`SALE_PRICE` before `SRP`).

- `org\schema\ParcelDelivery::$deliveryAddress` widens from
  `null|string|PostalAddress` to `null|array|string|PostalAddress`. A base read
  hands back an associative array and `Thing`'s constructor assigns values
  as-is, so a raw array on the former union raised a `TypeError`. Its direct
  counterpart, `BusinessDocument::$billingAddress`, was already
  `null|array|PostalAddress` — the two now agree.
- `org\schema\ParcelDelivery::$hasDeliveryMethod` widens from
  `null|array|DeliveryMethod` to
  `null|array|string|DeliveryMethod|DefinedTerm`. `DeliveryMethod` is the
  schema.org enumeration — eight goodrelations URLs, no property — whereas a
  back office keeps its own priced list of methods. `DefinedTerm` covers those
  by inheritance (`DeliveryMethodTerm` → `ThesaurusTerm` → `DefinedTerm`)
  without `org\schema` ever depending on `xyz\oihana`, which is exactly the
  union `Site::$deliveryMethod` and `Company::$deliveryMethod` already declare.
- `org\schema\ParcelDelivery`'s three other structured properties take a raw
  array as well, for the reason that drove `deliveryAddress` :
  `$originAddress` becomes `null|string|array|PostalAddress`, `$partOfOrder`
  becomes `null|array|Order` and `$provider` becomes
  `null|array|Organization|Person`. The whole type now survives a plain base
  read, not just its delivery address.
- `org\schema\ParcelDelivery::$provider` carries
  `#[HydrateWith(Organization::class, Person::class)]`. Its `Organization|Person`
  union cannot be resolved from the property type alone — `Reflection::hydrate`
  walks the union in declaration order and takes its first class member, so a
  `Person` payload came out an `Organization`. The attribute pins the candidates,
  as `BusinessDocument::$author` and `$customer` already do. Worth stating
  plainly, because the attribute promises less than it looks : it decides from
  the payload's JSON-LD discriminator (`@type` / `atType` / `type`) and nothing
  else. Its second strategy — guessing from the properties present — scores a
  candidate on *the share of its own properties* found in the payload, against a
  0.3 threshold ; with 91 properties on `Person` and 99 on `Organization`, no
  realistic payload comes close, so an undiscriminated one still falls back to
  the first candidate. That default is deliberate and safe (`Organization`), and
  the library's own `jsonSerialize()` emits `@type`, so every round-trip through
  it does resolve.
- `hydrateBusinessDocument()` re-resolves `orderDelivery.provider` — the carrier —
  through `hydrateOrganizationOrPerson()`, the same treatment `customer`,
  `seller`, `author` and the `Invoice` pair already get. The document's
  `ParcelDelivery` is built by `#[HydrateAs]`, so nothing inside it was ever
  re-resolved from the raw payload. This overlaps with the attribute above and
  changes no observable outcome today ; it is kept because it does not depend on
  an attribute declared on a schema.org mirror class, and because the helper's
  `$organizationClass` / `$personClass` parameters are the only way to aim at a
  house subtype (`Customer`, `CustomerEmployee`) later on.

- `org\schema\helpers\hydrate\hydrateDefinedTerm()` takes an optional
  `$class` parameter (default `DefinedTerm::class`), so a caller can pin the
  hydration target to an enriched subclass instead of the plain schema.org
  class. `xyz\oihana\schema\helpers\hydrate\hydrateCustomerSite()` now passes
  `DeliveryMethodTerm::class`, so a site's `deliveryMethod` keeps
  `shippingRate`, `freeShippingThreshold` and `vat` instead of losing them to
  the base `DefinedTerm` shape. Existing callers are unaffected — the default
  reproduces the prior behaviour exactly. Covered by two new
  `HydrateDefinedTermTest` cases (single definition and indexed array into the
  given class) and a new `HydrateCustomerSiteTest` case asserting the
  `DeliveryMethodTerm` instance and its two amounts.
- `BusinessDocumentLine::$price` now carries
  `#[HydrateAs(CompoundPriceSpecification::class)]`, so a raw price payload is
  hydrated into a `CompoundPriceSpecification` instead of a `MonetaryAmount`. The
  declared type (`null|array|MonetaryAmount|PriceSpecification`) is unchanged, and
  so is the constructor's shallow assignment — a raw array still survives it
  untouched. What changes is `Reflection::hydrate` : the union was ambiguous and
  resolved to its first class member (`MonetaryAmount`), which silently dropped
  any `price` / `priceCurrency` payload ; the attribute now pins the target, and
  a unit price can be broken down into the `UnitPriceSpecification` components
  applying in parallel (base price, eco-fee, deposit...) through
  `priceComponent`, which hydrates too. Note the flip side of a single-class
  attribute : a `MonetaryAmount`-shaped payload (`value` / `currency`) is now the
  one that hydrates into an empty object — a line price is expected in the
  `price` / `priceCurrency` shape. Covered by three new `BusinessDocumentLine`
  tests (hydration target, nested `priceComponent`, and the `@type` surviving
  `jsonSerialize`).
- Replaces the hardcoded `'Y-m-d'` default of
  `UnitPriceSpecificationTrait::getLastUnitPriceSpecification()` with
  `org\iso\Iso8601Format::DATE`, so the expected date shape is named rather than
  spelled out. The value is identical — no behaviour change — and the suite now
  pins the default explicitly and covers a non-default format
  (`Iso8601Format::DATE_BASIC`) and a non-default property name
  (`validThrough`).
- Stops committing the JSON Schema generator output: `schemas/` is now gitignored
  and its 283 tracked `*.schema.json` files are untracked (the files stay on disk
  locally). Nothing in `src`, `tests`, `tools` or CI consumed them, the committed
  set had drifted well out of sync with `src` (whole namespaces such as
  `organizations/` and `actions/` were missing), and `composer schemas:all` — which
  deletes every artifact *before* regenerating — aborts on a fatal error partway
  through, so any attempt to refresh them destroyed the committed set. The
  generator is kept as local, on-demand tooling; the README now flags it as
  experimental and documents its known limitations (the fatal, the
  `additionalProperties: false` vs `@type`/`@context` mismatch that makes every
  serialized document fail its own schema, the unsatisfiable `oneOf` on `int|float`
  unions, the dropped `null` on simple nullable types, and the stub `$defs` and
  colliding `$id`s).
- Reparents `org\schema\creativeWork\EducationalOccupationalCredential` from
  `CreativeWork` to the new `Credential`, matching schema.org's own hierarchy.
  The four credential properties move up to the parent and are no longer
  declared (nor their constants duplicated) on the educational subtype, which now
  only owns `competencyRequired` and `educationalLevel`. Consequently
  `Person::$hasCredential` and `Organization::$hasCredential` are widened from
  `EducationalOccupationalCredential` to `Credential`, so a non-educational
  credential can be attached. Existing code is unaffected : an
  `EducationalOccupationalCredential` is still a valid value, and every moved
  property keeps its name and stays reachable on the subtype.
- Moves `HasColor` from `xyz\oihana\schema\thesaurus\traits` to the shared
  `xyz\oihana\schema\traits` namespace: `color` is a house presentation hint, not
  a thesaurus-specific concern (it is already composed by `ThesaurusScheme` and
  `ThesaurusDomain`, which are not terms). All imports are updated across `src`
  and `tests`; the SKOS-specific `HasTreeMetrics` stays under `thesaurus\traits`.
  The thesaurus wiki page trait link is updated (FR + EN).
- Removes the redundant `$active` property redeclarations from `WebApplication`,
  `ThesaurusScheme` and `ThesaurusDomain`: the flag is already declared on the
  root `Thing`, so every entity inherits it. Behavior is unchanged (the types
  were compatible); the property is simply no longer shadowed.

### Fixed

 - Fixed - fix(hydrate): a job title was the one nested reference left behind (2026-08-08) : 
 `hydrateCustomerEmployee()` resolved the three other nested references of an employee — its
  properties, its contact points, the site it works at — and walked past `jobTitle`. A caller
  joining the term against its own reference data got the whole row back, and a plain array
  where every sibling answered a typed instance.
- It is now hydrated into a `DefinedTerm`, under the same input guard as the others: a bare code,
  the shape a payload carries before any join, is not an array and travels through untouched.

- Fixes the URL of `org\schema\enumerations\PriceTypeEnumeration::STRIKE_THROUGH_PRICE` :
  it read `http://schema/org/StrikethroughPrice` — plain `http`, and a slash
  where the dot of `schema.org` belongs — a dead host no schema.org term ever
  lived on. It now points at `https://schema.org/StrikethroughPrice`, and the
  new `PriceTypeTest` pins the corrected value.

- Fixes four unguarded `mixed` values, found by auditing PHPStan level 9 and each
  reproduced before being touched :
  `SetContactPointTrait` passed its `mixed $value` straight to
  `isValidPhoneNumber( string $phone )`, so assigning an array to a phone-shaped
  property raised a `TypeError` — and `__set` routes whatever a caller assigns ;
  `Product::resolveUnitCode()` cast `mixed` to `string`, turning an array into the
  literal unit code `"Array"` — a silent corruption — and raising a fatal `Error`
  on an object ;
  `Product::getInventoryLevelInUnitOfSale()` divided a `StockLevel::$value` that
  a base read may well have left as a raw array or a non-numeric string,
  raising *"Unsupported operand types"* ;
  and the `QuantitativeValue` builder cast any non-null value to `float`, so a
  non-numeric one became a meaningless `0.0` instead of "unknown". All four now
  guard on the shape they need and read an unusable value as absent. Covered by
  three new test cases, each failing with the original error when the fix is
  reverted.
  This clears 11 of level 9's 35 findings. The floor stays at **8** : the
  remaining 24 are not defects but the cost of two deliberate choices — the
  hydration helpers' `mixed` passthrough contract, and the untyped arrays AQL and
  SQL rows arrive as. Silencing those would mean adding defensive checks that
  prove to the analyser what the design already guarantees.

- Raises the PHPStan floor to **level 8** and clears everything below it. The 17
  remaining level 7 findings split into two unrelated families, which the report
  presented identically :
  `hydrateAdditionalProperty()` and `hydrateContactPoint()` were natively typed
  `?array` while their four sibling helpers take `mixed` and pass through what
  they cannot hydrate. Since callers feed them straight from properties declared
  `null|array|ContactPoint|string`, a lone instance or an unresolved string
  reference raised a `TypeError` — reachable from an ordinary `hydrateCustomer()`
  payload. Both now follow the sibling contract : anything that is not an array
  is handed back untouched, an array that is not an indexed non-empty list still
  yields `null`. Widening a parameter is backward compatible for existing
  callers.
  The other family was documentation : five `@param array|null` docblocks on
  functions whose native signature is already `mixed`, corrected to match.
  Two further fixes came out of the same pass :
  `BusinessIdentity::extractKey()` filtered on `is_scalar()` while declaring a
  `null|int|string` return, so a `bool` came back as `1` and a `float` was
  truncated with a precision-loss deprecation — it now filters on
  `is_int()`/`is_string()`, matching the check the rest of the method already
  used. Reachable through a nested `worksFor`, which is untyped ; not through
  `subject`, whose own union coerces such values to string first.
  And `SetPostalAddressTrait::normalizePostalAddress()` guards against an empty
  separator, which made `explode()` raise a `ValueError`.
  Five new test cases, each reproducing its defect when the fix is reverted.
  Level 8 needed no further work — it reports nothing this library does.

- Fixes four fatal errors in `xyz\oihana\schema\traits\SetContactPointTrait`,
  raised by shapes its own property type declares as legal. `contactPoint` is
  `null|ContactPoint|array|string` everywhere the trait is composed, but the code
  only ever handled the list form :
  a lone `ContactPoint` died on *"Cannot use object of type ContactPoint as
  array"*, an unresolved string reference on *"[] operator not supported for
  strings"*, and `findContactPointByType()` raised a `TypeError` on both a lone
  instance (`array_find()` wants an array) and on a list of raw arrays — which is
  precisely what a base read hands back before anything hydrates it, so that last
  one was reachable from the most ordinary path there is. A new
  `contactPointList()` normalises the property to a list, wrapping a lone
  instance or a string rather than discarding it, and the lookup now skips
  entries that are not hydrated instead of dereferencing them. Behaviour on the
  nominal list form is unchanged. This also clears 40 of the 57 findings PHPStan
  reports at level 7, from five source lines. Covered by four new
  `SetContactPointTraitTest` cases, each of which reproduces one of the crashes
  when the fix is reverted.

- Raises the PHPStan floor to **level 6**, which costs nothing : every single one
  of that level's 728 findings was `missingType.iterableValue`, now excluded in
  `phpstan.neon`. The rule assumes every `array` is a homogeneous collection and
  asks what it holds ; here it is not a collection but a *state*. A property
  declared `null|array|Organization|Person` receives an untyped associative array
  from an AQL or SQL row and later has it replaced by `new Organization( ... )` —
  the `array` member exists so that raw row can sit in the property until
  hydration swaps it. `array<Organization|Person>` would therefore not be a more
  precise annotation but a false one, since nothing in that array *is* an
  Organization ; and the only accurate form, `array<string, mixed>`, says nothing.
  With no correct annotation to write, this is a mismatch between the rule and the
  design rather than missing types. With it out of the way the
  levels above become readable — 57 real findings at level 7, 94 at level 9, 188
  at level 10 — and they concentrate far more than the raw counts suggest : the
  57 come from just 16 distinct source lines, since a line in a trait is
  reported once per composing class.

- Clears the last of PHPStan's level 4 findings, which turn out to be five
  distinct sites rather than the eighteen the report counts (one trait line is
  reported once per composing class) :
  `xyz\oihana\schema\products\Product::searchEligibleQuantityByType()` dropped a
  dead ternary branch — by the time it ran, the conversion a few lines above had
  already turned `$qv` into an array, so the `instanceof` arm was unreachable and
  a fresh `QuantitativeValue` was always built ;
  `hydrateWarehouse()` lost an `if` and a ternary that tested whether a
  `new Warehouse()` is a `Warehouse` ;
  `customerKeys()`, `sellerKeys()` and `SetContactPointTrait` dropped `?->`
  operators on values that cannot be null. `User::$identities` keeps its runtime
  `instanceof` guard — the guard is right and the docblock was wrong, promising
  `array<BusinessIdentity>` when the raw arrays a base read hands back survive
  the constructor untouched, so it now says `array<BusinessIdentity|array>`.
  Behaviour is unchanged throughout, and a new `SetContactPointTraitTest` case
  covers the raw-array entries the removed `?->` used to paper over.
  The four `trait.unused` findings are excluded in `phpstan.neon` instead : the
  analysis covers `src` only, so a trait used solely by the test suite — or
  exported for consumers and never composed in here — reads as dead, which is a
  question of API surface rather than of static correctness. **`src` is now clean
  at level 5.**

- Fixes the `@return` of `org\schema\helpers\hydrate\hydrateContactPoint()`,
  which announced `PropertyValue[]|null` while the function has always returned
  `ContactPoint[]|null` — a copy-paste from `hydrateAdditionalProperty()`, its
  neighbour. The `PropertyValue` import it dragged along is dropped too.
  Behaviour is unchanged, and the existing `HydrateContactPointTest` already
  asserted the real contract (`assertContainsOnlyInstancesOf(ContactPoint::class)`),
  so the docblock was the only thing that ever disagreed. Reported by PHPStan
  at level 3, with its level 4 twin (`return.unusedType`) falling away with it.

- Fixes the class docblock of `xyz\oihana\schema\traits\SetGeoCoordinatesTrait`,
  whose only content was `@property ?GeoCoordinates geo` — invalid PHPDoc (the
  variable name needs its `$`), and wrong twice over : `geo` is a real declared
  property, not a magic one, and its type is
  `null|array|GeoCoordinates|GeoShape` on `org\schema\traits\PlaceTrait`, not
  `?GeoCoordinates`. Removed rather than repaired, and replaced by a description
  of what the trait actually does. Reported by PHPStan at level 2.

- Fixes the silent loss of contact points on every site flavour.
  `xyz\oihana\schema\places\Site` now declares `contactPoint`, and the
  declaration is removed from `xyz\oihana\schema\places\Place` (which extends
  `Site`) where it became redundant — the same treatment the `$active`
  redeclarations already got. `SetContactPointTrait` reads and writes that
  property, and is composed by every flavour through `SiteTrait` or directly,
  but only `Place` declared it : on `Office`, `Warehouse`, `JobSite`,
  `CustomerSite` and `ProviderSite` the write landed on the classes' own
  `__set` hook — which routes additional properties, geo coordinates and postal
  addresses, and nothing else — so the contact was dropped without a word. Not
  even a dynamic-property deprecation surfaced, precisely because `__set` was
  there to swallow it. Found by PHPStan at level 1 (5 errors, all of them this).
  Note that `setContactPointProperty()` is still not wired into `SiteTrait::__set`
  — it is invoked only by `Company` and `Person` — so this changes no behaviour
  on its own ; it makes the trait's contract hold wherever it is composed.
  Covered by a new `SiteTest` (the property exists on all seven flavours, is
  declared once on `Site`, and a contact really is stored instead of vanishing).

- Fixes a latent autoload failure in `org\schema\traits\PlaceTrait`, which
  imported `org\schema\creativeWork\Website` while the class — and its file —
  are named `WebSite`. PHP matches class names case-insensitively, so the
  `WebSite $website` declaration resolved through that faulty alias ; PSR-4,
  however, turns the name straight into a path and looked for a `Website.php`
  that does not exist. On macOS the filesystem is case-insensitive and the class
  loaded anyway, which is why nothing ever surfaced ; on the Linux CI and in
  production it would not have. Found by PHPStan at level 0 — the only error
  that level reported. Covered by a new `Psr4ImportCaseTest` that walks every
  `use` in `src` and `tests`, resolves it through the project's PSR-4 roots and
  compares against the real directory listing (`file_exists()` is itself
  case-insensitive on macOS, so it cannot be trusted here). The library's other
  ~800 files are clean.

- Fixes the class docblock of `org\schema\ParcelDelivery`, which described an
  `Order` word for word — the text and the `@see` link had been copied from
  that class — and now describes the parcel delivery it actually models, with
  the matching `@see https://schema.org/ParcelDelivery`.

- Documents the `#[HydrateWith]` union resolution and its project-side override
  in the bilingual getting-started guide (FR + EN), as two new sections : how the
  hydrator picks a class from the payload's discriminator (`@type`/`atType`/`type`,
  matched on the short or fully-qualified name), then from the properties present,
  then from the first candidate ; and how a downstream project aims at its own
  classes by extending and redeclaring the property — with the same type, since
  PHP enforces property type invariance and narrowing it is a fatal error at class
  load. Also corrects the guide's reflection example, which called
  `Reflection::hydrate()` statically : `hydrate()` is an instance method, so the
  documented snippet raised an `Error` as written.
- Fixes the silent mis-hydration of every ambiguous `A|B` union across the
  business documents, by declaring the candidate classes on the property itself :
  `#[HydrateWith(Organization::class, Person::class)]` on
  `BusinessDocument::$customer`/`$seller`/`$author`,
  `Invoice::$broker`/`$provider` and `Site::$ownedBy` ;
  `#[HydrateWith(Product::class, Service::class)]` on the `item` of
  `BusinessDocumentLine`, `DeliveryLine` and `GoodsReceiptLine`. Without them,
  `Reflection::hydrate()` had nothing to discriminate on and kept the union's
  first class member whatever the payload said — so a `Person` customer came out
  as an (empty-ish) `Organization`, and a `Service` line item as a `Product`.
  `#[HydrateWith]` accepts several classes and lets the hydrator pick from the
  payload's discriminator (`@type`, `atType` or `type`, matched against each
  candidate's short or fully-qualified name) and, failing that, from the
  properties present. The fix is therefore declarative and applies to **every**
  caller, including a direct `Reflection::hydrate()` with no helper involved, and
  is inherited by all ten `BusinessDocument` subclasses since none of them
  override these properties. The declared types are unchanged, the constructor's
  shallow assignment is unchanged, and a raw identifier (string or integer)
  passed instead of an object still comes through untouched. The `item`
  properties resolve to `xyz\oihana\schema\products\Product` — the
  commerce-enriched product, itself an `org\schema\Product`, so the declared
  union still holds.
- Widens `BusinessDocument::$customer` and `BusinessDocument::$seller` from
  `null|Organization|Person` to `null|array|Organization|Person`. Both properties
  were the last two party slots of the class still missing `array`, so a raw,
  pre-hydration payload (`[ 'customer' => [ 'name' => 'Jane Doe' ] ]`) threw a
  `TypeError` in the constructor's shallow assignment, while the sibling
  `author`, `contact` and `billingAddress` accepted it. They now match the rest
  of the class — and `Reflection::hydrate` still yields real `Organization` /
  `Person` instances. Covered by a new `BusinessDocument` test asserting the
  three party slots keep their raw arrays through the constructor.
- Adds the missing `array` member to the eleven remaining structured properties
  of the `xyz\oihana` namespace, closing the same `TypeError` as above wherever
  the house domain classes can be built straight from a raw payload :
  `Product::$eligibleQuantity`, `Provider::$productInfo`,
  `Application::$createdBy` / `$disabledBy` / `$keyfile`, the same three on
  `Service`, `TaxDetail::$category`, `EcoFeeRule::$category` and
  `Person::$ownedBy`. `Product::$eligibleQuantity` was the clearest
  inconsistency : it carries `#[HydrateAs(QuantitativeValue::class)]`, which
  declares the value arrives as an array, while its type forbade one. The
  matching `@var` tags are realigned on the declarations, and each class gains a
  constructor test asserting the widened properties keep their raw arrays. The
  `org\schema` mapping layer is deliberately left untouched : its unions mirror
  schema.org and it is not built from raw payloads directly.

## [1.3.0] - 2026-07-07

### Added

- Adds the three documents the retrospective standards audit flagged as
  entirely absent from the hierarchy (Lot 9, closing the post-audit backlog):
  `DebitNote`, `GoodsReceiptConfirmation` (+ its `GoodsReceiptLine` value
  object) and `RemittanceAdvice`, all under
  `xyz\oihana\schema\business\documents`.
  - `DebitNote` — the symmetric inverse of `CreditNote` (increases what's
    owed, correcting an under-billed invoice): `reason`, `referencesInvoice`
    (→ one or more `Invoice`). UBL defines it as its own document type; the
    adjusting amount flows through the inherited `totals`.
  - `GoodsReceiptConfirmation` — the buyer confirming receipt of a
    `DeliveryNote`'s goods (`referencesDeliveryNote`, `lines`), each
    `GoodsReceiptLine` reconciling `expectedQuantity`/`receivedQuantity` with
    a `condition` and `discrepancyNote`. This is what UBL/Peppol's
    `ReceiptAdvice` actually models — the buyer-side mirror of a despatch
    advice, NOT this namespace's payment-focused `Receipt` — and the first
    buyer-side document of an otherwise seller-centric hierarchy.
  - `RemittanceAdvice` — the payer-side counterpart of `Receipt`
    (`amountRemitted`, `referencesInvoice`): the document a payer sends the
    payee to detail a payment. The two deliberately coexist, each modelling
    the same event from opposite ends of the transaction.
  - Adds the companion `DebitNoteTrait`, `GoodsReceiptConfirmationTrait`,
    `GoodsReceiptLineTrait` and `RemittanceAdviceTrait` constants traits,
    wired into `DocumentsTrait` — their `reason`/`referencesInvoice`/`lines`/
    `item`/`position`/`discrepancyNote` constants reuse values already
    declared elsewhere, so they compose cleanly; no collision, all reachable
    through `Oihana`.
  - Adds the four dedicated test suites and extends the bilingual
    `business-documents.md` wiki guide (FR canonical + EN mirror), bumping
    the README overview table (23 → 27) and both wiki indexes.
- Enriches the credit note (Lot 7 of the post-audit business-documents
  backlog) with the fields commercial accounting APIs expose on a credit
  note. Adds `xyz\oihana\schema\enumerations\CreditNoteReasonCode`
  (DUPLICATE_BILLING, GOODS_RETURNED, GOODWILL, OTHER, PRICING_ERROR,
  SERVICE_NOT_RENDERED — the structured cause UBL's `DiscrepancyResponse`
  and Peppol's reason codes expect) and `CreditNoteDisposition` (REFUNDED,
  REAPPLIED, PENDING — the cash-refund vs. reapply-to-invoice distinction
  Odoo's reversal wizard makes explicit), both free-value maison
  enumerations. `CreditNote` gains `reasonCode` (→ `CreditNoteReasonCode`,
  alongside the existing free-text `reason`, not replacing it),
  `remainingBalance` (`null|array|MonetaryAmount`, the not-yet-applied part
  of the credit — Xero's `RemainingCredit`, QuickBooks' `Balance`) and
  `disposition` (→ `CreditNoteDisposition`).
  - Adds the `DISPOSITION`/`REASON_CODE`/`REMAINING_BALANCE` constants on
    `CreditNoteTrait` (reachable through `Oihana`, no collision) and the
    `CreditNoteDispositionTest`/`CreditNoteReasonCodeTest` suites, and
    extends `CreditNoteTest` (new constants, `Reflection::hydrate()` of
    `remainingBalance`).
  - Extends the bilingual `business-documents.md` wiki guide (FR canonical
    + EN mirror) with the enriched `CreditNote` entry and the enumerations
    pointer.
- Enriches the account statement (Lot 6 of the post-audit business-documents
  backlog) with the reporting fields a statement of account is usually
  expected to expose. Adds `xyz\oihana\schema\enumerations\StatementEntryType`
  (INVOICE, PAYMENT, CREDIT_NOTE, ADJUSTMENT, OPENING_BALANCE, OTHER — free
  values, like the other maison enumerations) and the
  `xyz\oihana\schema\business\documents\AgingSummary` value object (the
  accounts-receivable aging breakdown: `current`, `days1To30`, `days31To60`,
  `days61To90`, `over90`, each a `MonetaryAmount`) — a reporting convention
  expected by QuickBooks/Xero that UBL's own `Statement` schema doesn't carry
  either; the library models the shape only, the consumer computes each
  bucket. `StatementEntry` gains `type` (→ `StatementEntryType`, so the
  movement's nature is explicit rather than inferred from the referenced
  document, à la Odoo `move_type`), `dueDate` (the maturity aging is computed
  from), and `debitAmount`/`creditAmount` (an optional explicit debit/credit
  split, mirroring UBL's `DebitLineAmount`/`CreditLineAmount` — the existing
  signed `amount` is kept as-is, these complement it rather than replacing
  it). `Statement` gains `agingSummary` (→ `AgingSummary`) and
  `totalDebit`/`totalCredit` (period aggregates, mirroring UBL's
  `TotalDebitAmount`/`TotalCreditAmount`).
  - Adds the companion `AgingSummaryTrait` constants trait and the new
    `StatementEntryTrait`/`StatementTrait` constants, wired into
    `DocumentsTrait` — `TYPE`/`DUE_DATE` reuse the values already declared on
    `AdjustmentTrait`/`PaymentInstallmentTrait`, so they compose cleanly; no
    name collision found, all reachable through `Oihana`.
  - Adds the `AgingSummaryTest` and `StatementEntryTypeTest` suites and
    extends `StatementEntryTest`/`StatementTest` (defaults, trait constants,
    `Reflection::hydrate()` deep-hydration of the new nested properties).
  - Extends the bilingual `business-documents.md` wiki guide (FR canonical
    + EN mirror) with the aging/type/debit-credit example, and bumps the
    README overview table (22 → 23) and both wiki indexes.
- Adds `xyz\oihana\schema\business\documents\DeliveryLine` and
  `ProofOfDelivery` (Lot 5 of the post-audit business-documents backlog) —
  closing the biggest gap confirmed by the retrospective standards audit
  (UBL `DespatchLine`, GS1/EDIFACT, Odoo `stock.move`, SAP delivery items):
  a bare `DeliveryNote::$orderDelivery` (a single `org\schema\ParcelDelivery`)
  could only say a parcel shipped, not how much of what was ordered it
  actually contains. `DeliveryLine` (`position`, `item`, `orderedQuantity`/
  `deliveredQuantity`/`backorderQuantity` + `backorderReason`, `batchNumber`,
  `serialNumbers`) reconciles ordered vs. delivered vs. backorder quantity
  per line, with optional lot/serial traceability. `ProofOfDelivery`
  (`signatory`, `date`, `discrepancyNote`) records the delivery confirmation
  — a pure trace, not an engine, in the same spirit as `PaymentReminder`.
  Both attach to `DeliveryNote` as `lines` (`null|array|DeliveryLine`,
  `#[HydrateWith]`) and `proofOfDelivery` (`null|array|ProofOfDelivery`,
  `#[HydrateAs]`), alongside the existing `orderDelivery`.
  - Adds the companion `DeliveryLineTrait`/`ProofOfDeliveryTrait` constants
    traits, and the `LINES`/`PROOF_OF_DELIVERY` constants on
    `DeliveryNoteTrait`, wired into `DocumentsTrait` — no name collision
    found, so reachable through `Oihana` as well.
  - Adds the `DeliveryLineTest`/`ProofOfDeliveryTest` suites and extends
    `DeliveryNoteTest` (defaults, trait constants, `Reflection::hydrate()`
    deep-hydration of both nested properties).
  - Extends the bilingual `business-documents.md` wiki guide (FR canonical
    + EN mirror) with both classes, a partial-delivery hydration example,
    and bumps the README overview table (20 → 22) and both wiki indexes.
- Attaches the reminders to the payment plan: adds a `reminders` property
  (`null|array|PaymentReminder`, deep-hydrated through `#[HydrateWith]`) to
  both `PaymentInstallment` (reminders for that installment) and
  `PaymentSchedule` (reminders for the plan as a whole), so reminders can be
  recorded at either grain. Adds the `REMINDERS` constant on both
  `PaymentInstallmentTrait` and `PaymentScheduleTrait` (same value, so they
  compose cleanly through `DocumentsTrait` and stay reachable as
  `Oihana::REMINDERS`). Updates the `PaymentSchedule` PHPDoc (reminders are
  no longer "a later iteration"), extends `PaymentInstallmentTest` and
  `PaymentScheduleTest` with the reminders hydration, and completes the
  bilingual `business-documents.md` wiki guide (FR canonical + EN mirror)
  with the `PaymentReminder` catalog entry, a reminders example, the
  when-to-use row and the enumerations pointer — bumping the namespace class
  count (19 → 20) in the README overview and both wiki indexes.
- Adds the `xyz\oihana\schema\business\documents\PaymentReminder` value
  object — the record of a payment reminder sent to (or planned for) the
  customer about an unpaid installment or document. A pure trace, not an
  engine: `date`, `level` (→ `PaymentReminderLevel`), `channel`
  (→ `PaymentReminderChannel`), `status` (→ `org\schema\enumerations\status\ActionStatusType`
  and its `PotentialActionStatus`/`ActiveActionStatus`/`CompletedActionStatus`
  members — no new enumeration), `amountClaimed` (`MonetaryAmount`),
  `adjustments` (the late-payment charges expressed as `Adjustment`, the same
  vehicle used on lines and documents — never a bespoke "penalty" field) and
  a free-text `note`. The reminder *scheduling/sending* logic stays a
  consumer concern. Adds the companion `PaymentReminderTrait`, wired into
  `DocumentsTrait` — its `ADJUSTMENTS`/`DATE`/`LEVEL`/`NOTE`/`STATUS`
  constants share the value already present elsewhere, so they compose
  cleanly and stay reachable through `Oihana`. Adds the `PaymentReminderTest`
  suite (defaults, constants + `Oihana` aggregation, constructor and
  `Reflection::hydrate()` deep-hydration of the nested `MonetaryAmount` and
  `Adjustment`).
- Adds the `xyz\oihana\schema\enumerations\PaymentReminderLevel` and
  `PaymentReminderChannel` enumerations — the two "maison" enumerations
  backing the upcoming payment-reminder value object. Both extend
  `org\schema\Enumeration` with `schema.oihana.xyz` URI values and keep the
  value free (a member, a free-text label, or a project subclass adding its
  own members). `PaymentReminderLevel` carries the escalation scale
  `REMINDER` → `FIRST_REMINDER` → `SECOND_REMINDER` → `FINAL_NOTICE` →
  `FORMAL_NOTICE` (mise en demeure); `PaymentReminderChannel` carries
  `EMAIL`, `POSTAL`, `PHONE`, `SMS` and `OTHER`. Adds the
  `PaymentReminderLevelTest` and `PaymentReminderChannelTest` suites
  (instance, constants, `includes()`).
- Adds a per-installment payment status to
  `xyz\oihana\schema\business\documents\PaymentInstallment`:
  `$paymentStatus` (`null|string|PaymentStatusType`) reuses
  `org\schema\enumerations\status\PaymentStatusType` and its existing member
  classes (`PaymentComplete`, `PaymentDue`, `PaymentPastDue`...) — no new
  enumeration — so a payment plan can be tracked installment by installment
  (one installment paid while another is still due or past due), the
  finer-grained counterpart of `Invoice::$paymentStatus`. Adds the
  `PAYMENT_STATUS` constant on `PaymentInstallmentTrait` (already present on
  `InvoiceTrait` with the same value, so the two compose cleanly through
  `DocumentsTrait`) — `PaymentInstallment::PAYMENT_STATUS` and
  `Oihana::PAYMENT_STATUS` both resolve. Reminders stay out of scope, a later
  iteration. Extends `PaymentInstallmentTest` (constant + `Oihana`
  aggregation, default, member class-name assignment) and the bilingual
  `business-documents.md` wiki guide (FR canonical + EN mirror).
- Adds the upstream link of the quote → purchase order → invoice cycle:
  `xyz\oihana\schema\business\documents\PurchaseOrder::$referencesQuote`
  (→ `Quote`), the counterpart of `Invoice::$referencesOrder` downstream and
  the data behind the `BusinessDocumentStatus::CONVERTED` transition —
  previously `PurchaseOrder` was a property-less shell. Adds the companion
  `PurchaseOrderTrait` (`REFERENCES_QUOTE`), wired into `DocumentsTrait` —
  no name collision found, so reachable through `Oihana` as well.
- Adds a document-level `adjustments` property to
  `xyz\oihana\schema\business\documents\BusinessDocument` —
  completing the UBL `AllowanceCharge` design where an `Adjustment` applies
  either to a single `BusinessDocumentLine` **or** to the whole document
  (a footer discount, a global shipping fee, packaging billed at the
  document level). Typed `null|array|Adjustment` with `#[HydrateWith(
  Adjustment::class)]`, mirroring the existing `taxes` handling. The
  `ADJUSTMENTS` property-name constant is declared on `BusinessDocumentTrait`
  (already present on `BusinessDocumentLineTrait` with the same value, so the
  two compose cleanly through `DocumentsTrait` under PHP 8.4), making
  `BusinessDocument::ADJUSTMENTS` and `Oihana::ADJUSTMENTS` both resolve.
  - Adds the optional derived `allowanceTotal`/`chargeTotal` amounts to
    `DocumentTotals` (with the `ALLOWANCE_TOTAL`/`CHARGE_TOTAL` trait
    constants), mirroring UBL's `AllowanceTotalAmount`/`ChargeTotalAmount`
    monetary-total breakdown: the summed effect of the document-level
    allowances (discounts) and charges (surcharges/fees). Both are
    `null|array|MonetaryAmount` recap values — the individual adjustments
    remain on `BusinessDocument::$adjustments`.
  - Extends `BusinessDocumentTest` (default, constant + `Oihana` aggregation,
    constructor and `Reflection::hydrate()` of an `Adjustment` array) and
    `DocumentTotalsTest` (the two new amounts across defaults, constants and
    deep hydration).
  - Extends the bilingual `business-documents.md` wiki guide (FR canonical +
    EN mirror): the full `Quote` example gains a document-level discount and
    an `allowanceTotal`, and the line/document distinction is spelled out.
- Adds `CreditNote`, `DeliveryNote`, `Receipt` and `Statement`/`StatementEntry`
  to `xyz\oihana\schema\business\documents` (Lot 4, closing the
  business-documents workstream) — the quote → purchase order → invoice
  cycle's neighbors. `CreditNote` (`reason`, `referencesInvoice` →
  `Invoice`) corrects/cancels an already-issued invoice; the corrected
  amount flows through the inherited `totals` recap, the "this reduces
  what's owed" meaning is carried by the document type itself, not a sign
  convention. `DeliveryNote` (`orderDelivery`) reuses `org\schema\Order`'s
  own property name and its `org\schema\ParcelDelivery` type rather than
  re-inventing shipment tracking. `Receipt` (`confirmationNumber`,
  `paymentMethod`, `paymentMethodId`, `referencesInvoice` → `Invoice`)
  reuses `org\schema\Invoice`'s property names ; the received amount and
  date are not duplicated, they're the inherited `totals`/`issueDate`.
  `Statement` (`billingPeriod`, `entries`, `openingBalance`,
  `closingBalance`) is the only non-thin class of the lot: it introduces
  `StatementEntry` (`document`, `date`, `amount`, `balance`), a new
  `StructuredValue` line concept distinct from `BusinessDocumentLine`
  (an account movement, not a priced product/service).
  - Adds the companion `CreditNoteTrait`/`DeliveryNoteTrait`/`ReceiptTrait`/
    `StatementTrait`/`StatementEntryTrait` constants traits, wired into
    `DocumentsTrait` — no name collision found, so reachable through
    `Oihana` as well.
  - Adds the five dedicated test suites (defaults, `CONTEXT`, trait
    constants, constructor hydration, `Reflection::hydrate()` for the
    nested `referencesInvoice`/`orderDelivery`/`entries`/balance
    properties, inheritance checks).
  - Extends the bilingual `business-documents.md` wiki guide (FR canonical
    + EN mirror) with the four classes, a `Statement` hydration example,
    and bumps the README overview table (14 → 19) and both wiki indexes.
- Adds `xyz\oihana\schema\business\documents\Invoice` (Lot 3 of the
  business-documents workstream) — the final document of the quote →
  purchase order → invoice cycle: `accountId`, `billingPeriod`, `broker`,
  `category`, `confirmationNumber`, `paymentDueDate`, `paymentStatus`,
  `provider`, `referencesOrder`, `scheduledPaymentDate`. Reuses
  `org\schema\Invoice`'s property names, but deliberately does not share a
  property trait with it, even though both classes hydrate through the same
  raw-array `ThingTrait::__construct` path: `referencesOrder` must reference
  this namespace's own `PurchaseOrder` (the document actually being
  invoiced), not `org\schema\Order`, and the mirror's `broker`/`category`/
  `billingPeriod` unions predate the `null|array|X` typing convention —
  widening them to fit a shared trait would mean editing `org\schema\Invoice`,
  contradicting this hierarchy's "mirror stays untouched" rule. The
  properties are declared directly on the class instead, correctly typed.
  `paymentStatus` reuses `org\schema\enumerations\status\PaymentStatusType`
  and its existing member classes (`PaymentComplete`, `PaymentDue`,
  `PaymentDeclined`, `PaymentPastDue`, `PaymentAutomaticallyApplied`) rather
  than new constants.
  - Adds the companion `InvoiceTrait` constants trait, wired into
    `DocumentsTrait` — no name collision found (these properties already
    exist as Schema.org properties elsewhere), so reachable through `Oihana`
    as well.
  - Adds the dedicated test suite (defaults, `CONTEXT`, trait constants,
    constructor hydration, `paymentStatus`/`category` polymorphism,
    `Reflection::hydrate()` for `referencesOrder`, inheritance checks).
- Adds the `xyz\oihana\schema\business\documents\export` namespace — the
  `BusinessDocumentExporter` interface (`export(BusinessDocument $document): string`)
  and a trivial `JsonLdExporter` demonstration implementation delegating to
  `ThingTrait::jsonSerialize()`. Regulatory export formats (UBL, Factur-X,
  Peppol, PDF, HTML) remain out of scope for now.
  - Adds the dedicated test suite and extends the bilingual
    `business-documents.md` wiki guide (FR canonical + EN mirror) and the
    README overview table (11 → 14) with `Invoice` and the export layer.
- Adds `xyz\oihana\schema\business\documents\BusinessDocument` (Lot 2 of the
  business-documents workstream) — the common parent of the quote → purchase
  order → invoice cycle: `attachments`, `currency`, `customer`,
  `documentLines`, `issueDate`, `paymentTerms`, `references`, `seller`,
  `status` (→ `BusinessDocumentStatus`), `taxes`, `totals`. Extends
  `org\schema\Intangible` rather than reusing the mirror's `Order`/`Invoice`:
  a business document qualifies a transaction, it is not an addressable
  resource in its own right, and this keeps the schema.org mirror untouched —
  existing consumers of `org\schema\Order`/`Invoice` see no change. Adds
  `Quote` (adds `validThrough`, reusing the schema.org property already
  carried by `PriceSpecification`/`Offer` rather than a new `validUntil`
  name) and `PurchaseOrder` (no properties of its own in this version).
  - Adds the companion `BusinessDocumentTrait`/`QuoteTrait` constants traits,
    wired into `DocumentsTrait` — no name collision found, so reachable
    through `Oihana` as well.
  - Adds the three test suites (defaults, `CONTEXT`, trait constants,
    constructor hydration, `Reflection::hydrate()` for the nested
    `documentLines`/`taxes`/`totals`/`paymentTerms`, inheritance checks).
  - Extends the bilingual `business-documents.md` wiki guide with the three
    classes and a full-document hydration example, and bumps the namespace
    class count (8 → 11) in the README overview table and both wiki indexes.
- Adds the `xyz\oihana\schema\business\documents` namespace — the cross-cutting
  value objects of the quote/purchase-order/invoice cycle (Lot 1 of the
  business-documents workstream, ahead of the document hierarchy itself):
  `TaxDetail` (a tax breakdown: `category`, `rate`, `basisAmount`,
  `taxAmount`), `Adjustment` (a UBL `AllowanceCharge`-inspired price
  adjustment: `type`, `amount`/`percentage`, `reason`, `includedInBase`,
  reusing `PriceComponentType` for `type` rather than a redundant enum),
  `EcoFeeRule`/`AppliedEcoFee` (an environmental-fee calculation rule and its
  traced application on a line — the monetary effect always flows through an
  `Adjustment` of type `environmentalFee`, never a dedicated `ecoTax`
  property), `DocumentTotals` (the document's monetary recap — `subtotal`,
  `totalTax`, `total`, `prepaidAmount`, `balanceDue`, each a `MonetaryAmount`;
  a dedicated value object rather than a reuse of
  `CompoundPriceSpecification`, whose schema.org role doesn't match a
  document-level recap), `BusinessDocumentLine` (a document line: `item`,
  `position`, `quantity`, `unit`, `price`, line-scoped `taxes`/`adjustments`,
  `subtotal`, `total`) and `PaymentSchedule`/`PaymentInstallment` (a
  multi-installment payment plan — reminders are a later iteration). All
  eight classes extend `org\schema\StructuredValue`
  and carry the `#[HydrateAs]`/`#[HydrateWith]` attributes needed for
  `Reflection::hydrate()` to deep-hydrate their `MonetaryAmount` and nested
  collection properties.
  - Adds the companion constants traits under
    `constants/traits/business/documents/`, aggregated through the new
    `DocumentsTrait` and composed into `BusinessTrait` — unlike
    `BusinessIdentityTrait`/`UserProfileTrait`, no name collision was found,
    so the new constants are also reachable through the global `Oihana`
    aggregator (e.g. `Oihana::RATE`, `Oihana::AMOUNT`).
  - Adds the eight dedicated test suites (defaults, `CONTEXT`, trait
    constants, constructor hydration, `Reflection::hydrate()` for the
    `MonetaryAmount`/nested-collection properties).
  - Adds the bilingual `business-documents.md` wiki guide (FR canonical + EN
    mirror), wired into both `oihana` wiki indexes and the repository
    `README.md` overview table.
- Adds the eight missing `org\schema\enumerations\status\OrderStatus` members
  as dedicated classes — `OrderCancelled`, `OrderDelivered`, `OrderInTransit`,
  `OrderPaymentDue`, `OrderPickupAvailable`, `OrderProblem`, `OrderProcessing`,
  `OrderReturned` (each `extends OrderStatus`) — following the one-class-per-member
  convention already established by this same `status/` folder (see
  `PaymentComplete`, `ActiveActionStatus`...), rather than plain constants.
  `org\schema\enumerations\status\PaymentStatusType` needed no change: its five
  members already exist as such classes. Populates
  `org\schema\enumerations\DeliveryMethod` (which, unlike its `status/`
  siblings, follows the constants convention shared by `Enumeration`
  subclasses such as `ItemAvailability`/`BusinessFunction`) with the eight
  GoodRelations-derived constants already listed in its own docblock, e.g.
  `DHL`, `ON_SITE_PICKUP`, `UPS`. Dedicated test suites cover the new classes
  and `DeliveryMethod`'s constants and `includes()`.
- Extends `xyz\oihana\schema\enumerations\PriceComponentType` with `DEPOSIT`,
  `DISCOUNT`, `ENVIRONMENTAL_FEE`, `PACKAGING` and `SURCHARGE` — the
  price-component vocabulary needed by the upcoming business-document
  `Adjustment` value object, reusing this enum rather than introducing a
  redundant one.
- Adds `xyz\oihana\schema\enumerations\BusinessDocumentStatus` (extends the
  schema.org `StatusEnumeration`) — the lifecycle status of a business
  document (`DRAFT`, `SENT`, `ACCEPTED`, `REJECTED`, `EXPIRED`, `CONVERTED`,
  `CANCELLED`), distinct from `OrderStatus` (which tracks an order's
  fulfillment, not the document's own lifecycle). First foundation piece of
  the upcoming business-document hierarchy; documented in the bilingual
  `oihana-core.md` wiki guide.
- Adds the autoloaded hydration and pivot helper functions — the library's
  first `autoload.files` layer. `org\schema\helpers\hydrate` carries the six
  pure schema.org array-to-object hydrators (`hydrateAdditionalProperty`,
  `hydrateContactPoint`, `hydrateDefinedTerm`, `hydrateGeoCoordinates`,
  `hydrateOfferPurchase`, `hydratePostalAddress`) and
  `xyz\oihana\schema\helpers\hydrate` the six business-layer ones built on
  top (`hydrateCustomer`, `hydrateCustomerEmployee`, `hydrateCustomerSite`,
  `hydrateWarehouse`, `hydrateStockLevel`, `hydrateAggregateOffer`) — each
  handles the single / indexed-list / passthrough shapes and hydrates its
  nested references (contact points, addresses, geo, defined terms, offers).
  `xyz\oihana\schema\helpers\pivots` adds the authenticated-account pivots
  (`customerKey`, `sellerKey`, `sellerKeys`) resolving the business
  identities of a `User` into the organization or seller keys that scope its
  resources. Fifteen dedicated test suites keep the source at 100% line
  coverage. A bilingual wiki guide (`oihana-helpers.md`, FR/EN) documents
  the layer — the loading, the org/xyz layering rule, the three accepted
  shapes and the full function catalog — wired into both wiki indexes.
- Completes the wiki coverage of the business layer with four bilingual
  guides (FR canonical + EN mirror): `oihana-organizations.md` (`Company`
  and its `Customer`/`Provider`/`Subsidiary`/`Affiliate` flavors),
  `oihana-people.md` (`Person` and its five typed flavors),
  `oihana-products.md` (the eligible-quantity tree, the unit-of-sale
  conversions, the `resolveUnitCode()` extension point and the satellite
  catalog) and the cross-cutting `oihana-ingestion.md` (the `__set`-driven
  bridges turning flat dataset rows into nested objects, trait by trait,
  and how ingestion complements the `hydrate*` helpers). Both wiki indexes
  gain the three namespace rows and a "Cross-cutting mechanisms" section.

### Changed

- Documents `Receipt`'s direct/cash-sale shape (Lot 8 of the post-audit
  business-documents backlog) — no new property, since `Receipt` already
  inherits `documentLines`/`taxes`/`totals` from `BusinessDocument` and
  `referencesInvoice` is already optional. Clarifies in the class docblock,
  the bilingual `business-documents.md` wiki guide (FR + EN) and a dedicated
  test that a receipt need not reference an invoice at all : a point-of-sale
  sale with no prior invoice (QuickBooks' `SalesReceipt`, Xero's `RECEIVE`
  bank transaction) leaves `referencesInvoice` null and carries the sale on
  the inherited `documentLines`/`taxes`/`totals`, so no separate
  "sales receipt" type is needed.
- Harmonizes the whole business-document cycle's `references*` links to
  **collections**: `Invoice::$referencesOrder`,
  `CreditNote::$referencesInvoice` and `Receipt::$referencesInvoice` switch
  from `#[HydrateAs]` (single object) to `#[HydrateWith]` (one-or-many),
  matching the new `PurchaseOrder::$referencesQuote` and the real cardinality
  of the domain — a consolidated invoice bills several purchase orders, a
  single payment settles several invoices, an order may aggregate several
  accepted quotes. Deep hydration stays polymorphic (a single associative
  array yields one object, a list yields an array of objects), so the type
  stays `null|array|X` and existing single-reference hydration is unaffected;
  this also resolves the prior mismatch where `Invoice::$referencesOrder`'s
  PHPDoc promised "one or more" while the attribute only hydrated one. All of
  it unreleased (`dev-main`), so no published API changes. Extends the
  reference test suites with the list case (`PurchaseOrderTest`,
  `InvoiceTest`, `CreditNoteTest`, `ReceiptTest`) and the bilingual
  `business-documents.md` wiki guide (FR canonical + EN mirror) with a
  "chaining the cycle" example.
- Reorganizes the wiki: every `oihana-*.md` page moves into a dedicated
  `wiki/{fr,en}/oihana/` folder (dropping the prefix), mirroring the
  existing `schema-org/` layout — the wiki root shrinks to the language
  index, the getting-started guide and the three namespace folders. Each
  `oihana/` folder gains its own `README.md` namespace index (guides +
  mechanisms tables). Every relative link is rewritten and verified
  (language indexes, getting-started pages, `schema-org` cross-references,
  the repository `README.md`), and the repository overview table gains the
  `organizations`, `people` and `products` rows.

- Adds the `xyz\oihana\schema\organizations` namespace — the business-entity layer. `Company` (extends the schema.org `Corporation`) is the base entity: French administrative identifiers (SIRET via `taxID`, APE via `naics`), `category`/`industry`/`invoiceType`/`status`/`vat`/`website` and the postal-address + contact-point ingestion via the `Set*` traits (see below). `Customer` (additional properties, assigned company/POS/seller, credit status, payment terms, price segmentation), `Provider` (carrier, minimum order value, `ProductProviderInfo` ingestion), `Subsidiary` and `Affiliate` specialize it.
- Adds the `xyz\oihana\schema\people` namespace — `Person` (extends the schema.org `Person`; additional properties + contact-point ingestion, `ownedBy`, `position`) and its flavors `Employee`, `CustomerEmployee`, `ProviderEmployee`, `Seller` and `SubsidiaryEmployee`.
- Adds the `xyz\oihana\schema\products` namespace — the commerce layer. `Product` (extends the schema.org `SomeProducts`) carries the unit of sale, the eligible-quantity tree (unit → package → pallet, UN/CEFACT codes and labels) and the stock conversions (`getUnitOfSaleConversionFactor`, `getInventoryLevelInUnitOfSale`, `findEligibleQuantityByType`). Pure data-to-data transformations (category hierarchy mapping, certification parsing) are deliberately left out of the class: they encode dataset-specific nomenclatures and belong to consumer-side helper functions. Around it: `ProductType`, `TaxRate`, `PriceSegmentation`, `ExtraPriceSpecification` (with `toUnitPriceSpecification()`), `PriceQuantityDiscount`, `PaymentCondition`, `PaymentMethod`, `ProductProviderInfo`, `ProductWarehouseInfo`, `ProviderProductWarehouseInfo`, `ProductWarehouseAvailability` and `StockLevel` (with `fromArray()` hydrating the `assignedPOS` as `Warehouse`).
  - The ingestion of proprietary unit nomenclatures is an explicit extension point: the protected `Product::resolveUnitCode()` hook returns the raw value unchanged by default, and a downstream subclass can override it to translate an ERP-specific unit code table into UN/CEFACT before the eligible-quantity tree is built.
- Adds the `xyz\oihana\schema\places` flavors `Place`, `CustomerSite` and `ProviderSite`, composing the new `SiteTrait` on top of the existing `Site`.
- Adds `xyz\oihana\schema\Website` (extends the schema.org `Thing`) with the companion `WebsiteTrait` constants.
- Adds the ingestion traits in `xyz\oihana\schema\traits` — the `__set`-driven bridges that let a flat dataset row hydrate a nested schema object without manual mapping: `SiteTrait` (aggregate), `SetPostalAddressTrait` (flat keys → nested `PostalAddress`, with `normalizePostalAddress()`), `SetContactPointTrait` (flat keys → typed `ContactPoint` collection), `SetGeoCoordinatesTrait` (flat keys → `GeoCoordinates`), `SetProductProviderInfoTrait` (buying-price keys → `ProductProviderInfo`), plus `UnitPriceSpecificationTrait` (`getLastUnitPriceSpecification()`) and the `ProductProperty` descriptive attributes.
- Adds the companion constants — `AcceptedPaymentTarget`, and the `CustomerAdditionalProperty` / `PersonAdditionalProperty` / `ProductAdditionalProperty` / `SiteAdditionalProperty` enumerations with their `normalize()` value coercion (boolean / integer casts). The property-name traits are organized by domain (`constants/traits/{extras,organizations,people,places,products}`) and aggregated through the new `ExtrasTrait`, `OrganizationTrait`, `PeopleTrait`, `ProductsTrait` and `WebsiteTrait` into `Oihana`.
- Adds the enumerations `BusinessEntityType`, `PriceComponentType`, `PriceType` and `UnitOfSaleType` in `xyz\oihana\schema\enumerations`.
- Adds the unit-test suites for the whole layer (`organizations`, `people`, `places`, `products`, `traits`, `constants`) — the library source is back to **100% line coverage** (`composer coverage:md`).
- Adds the `oihana/php-enums` and `oihana/php-standards` dependencies (UN/CEFACT measure and package codes).

- Adds the `xyz\oihana\schema\thesaurus\traits\HasTreeMetrics` trait carrying `childrenCount` (`?int`) — a **non-SKOS, structural** metric (the count of direct `narrower` concepts) deliberately kept out of the pure-SKOS `Concept` and composed only by hierarchical, project-specific terms (mirrors `HasColor`). Traversal/projection-only: computed at query time (e.g. an ArangoDB edge-count), never persisted nor harvested; a UI derives `isLeaf` as `childrenCount === 0`. `ProductCategoryTerm` now `use`s it. Companion `xyz\oihana\schema\constants\traits\thesaurus\TreeMetricsTrait` (`CHILDREN_COUNT`), aggregated through `ThesaurusTrait` into `Oihana` (reachable as `Oihana::CHILDREN_COUNT`).
  - Extends `ProductCategoryTermTest` to cover `HasTreeMetrics`: the `childrenCount` default, the `HasTreeMetrics` composition, the `CHILDREN_COUNT` constant and its aggregation into `Oihana`, and the `childrenCount` hydration through both the constructor and the reflection path (including the leaf `0` case).
- Adds the thesaurus **registry layer** — the administrative view of a vocabulary catalog (registry → domains → schemes → concepts), on top of the existing SKOS layer.
  - Adds `xyz\oihana\schema\thesaurus\ThesaurusScheme` (extends `ConceptScheme`) — a thesaurus taken as a whole, as it appears in a registry: visibility (`active`), display (`color` via `HasColor`, `order`), filing (`domain`, `null|string|array|ThesaurusDomain`, hydrated via `#[HydrateWith(ThesaurusDomain::class)]` on the reflection path), routing (`path`) and the provenance flags — `harvested` (the term core is fed by an external source and read-only, only the house overlays are editable) and `system` (the technical skeleton is defined in code and cannot be deleted through an API).
  - Adds `xyz\oihana\schema\thesaurus\ThesaurusDomain` (extends the schema.org `Intangible`) — the top-level, **flat-by-design** grouping of the registry's schemes (`active`, `color`, `order`; the i18n-ready `name`/`alternateName`/`description` labels are inherited from `Thing`). The domain↔scheme link is carried by `ThesaurusScheme::$domain`, not by the domain, so a domain is a pure filing shelf — not a set of terms.
  - Adds the companion `xyz\oihana\schema\constants\traits\thesaurus\ThesaurusSchemeTrait` (constants `ACTIVE`, `DOMAIN`, `HARVESTED`, `ORDER`, `PATH`, `SYSTEM`), aggregated through `ThesaurusTrait` into `Oihana` (reachable as `Oihana::ACTIVE`, etc.; the `DOMAIN`/`PATH` values match the auth/audit keys already exposed there). No `ThesaurusDomainTrait` is needed: the domain reuses the shared `ACTIVE`/`ORDER` keys from `ThesaurusSchemeTrait` and `COLOR` from `ThesaurusTermTrait`, mirroring `ProductCategoryTerm`.
  - Adds the `ThesaurusSchemeTest` and `ThesaurusDomainTest` suites — defaults, constants and the `Oihana` aggregation, both hydration paths (raw constructor assignment vs the `domain` `#[HydrateWith]` honored by `Reflection::hydrate()`, including the bare-reference case), the i18n language-map labels and the JSON-LD serialization (`@type`/`@context`).
  - Updates the bilingual `oihana-thesaurus.md` wiki guide (EN/FR) with the registry layer — the two new classes in the catalog, a `ThesaurusScheme` example and the `ThesaurusSchemeTrait` constants row — and bumps the namespace class count (6 → 8) in the README overview table and both wiki indexes.
- Adds `xyz\oihana\schema\Favorite` (extends the schema.org `Intangible`) — the edge linking an authentication account (`_from`, `users/{key}`) to a favorited resource (`_to`), stored in the `user_has_favorite` edge collection. Its `additionalType` records the **functional** favorite type (e.g. `customers`, `products`, `sellers`) — what kind of resource is bookmarked — which is distinct from the targeted resource's own schema.org `additionalType`, since several functional types may share a physical collection. Server-side only: it routes a write to the right model and lets reads be grouped/scoped by type without loading the targets; a favorites listing rebuilds each targeted resource with its own schema and never exposes the `Favorite` itself.
- Adds the `FavoriteTest` suite covering the `Intangible` inheritance, the `CONTEXT` constant, the edge/type defaults, constructor hydration of `_from`/`_to`/`additionalType` and the JSON-LD serialization (`@type`/`@context`, edge and `created`).

### Changed

- The `Oihana` constants aggregator now composes the `org\schema\constants\traits\Properties` mega-trait, so the full schema.org property vocabulary is reachable through `Oihana::*` alongside the domain-specific traits. No conflict with the existing domain traits — the class loads and the whole suite stays green.
- Refactors the ArangoDB system-attribute constants so the edge attributes live in a single place. The `_FROM`/`_TO` constants now belong to `org\schema\constants\traits\Edge` (documented as edge-only system attributes), and `org\schema\constants\traits\ArangoDB` `use`s `Edge` rather than redeclaring them — `ArangoDB` keeps the document-level `_ID`/`_KEY`/`_REV`. The `Properties` aggregator now composes `ArangoDB` (which pulls in `Edge`) instead of `Edge` directly. No public surface change: `Schema::_FROM`, `Schema::_TO`, `Schema::_ID`, `Schema::_KEY` and `Schema::_REV` resolve to the same values as before.
- Renames the `constants/traits/places` property-name trait `SiteTrait` to `Site`, aligning it with the other domain traits — and wires it back into the `Oihana` aggregator (the rename had silently dropped the site constants, e.g. `Oihana::OWNED_BY` and `Oihana::DELIVERY_METHOD`, from the aggregation).
- Fixes the `@package` tags of the `xyz\oihana\schema\people` classes (they pointed to the `organizations` namespace) and of `ApplicationType`, and completes the missing `@author`/`@package`/`@since` PHPDoc tags across the new namespaces.

### Fixed

- `Product::getUnitOfSaleConversionFactor()` no longer crashes on a fresh instance — the `$unitOfSale` typed property was read before initialization; it is now accessed with the usual `?? null` guard.
- `Product::toCertification()` now accepts a partial `id;name` definition (the destructuring is padded, no more PHP warning on short expressions) and returns `null` on an empty definition — the previous empty-guard was unreachable.
- `hydrateStockLevel()` and `hydrateAggregateOffer()` now delegate the assigned/available `Warehouse` to `hydrateWarehouse()` instead of instantiating it directly — the nested `ownedBy` is now hydrated into a `Subsidiary` (it used to stay a raw array and lose its `@type` on serialization).
- `StockLevel::fromArray()` had the same issue and duplicated the whole hydration logic besides — it now delegates entirely to `hydrateStockLevel()` instead, so the two call sites can no longer drift apart.
- `Warehouse`, `Office` and `JobSite` now `use` the `SiteTrait` composed by their `CustomerSite`/`ProviderSite` cousins — without it, flat address properties (`streetAddress`, `postalCode`, `geoLatitude`...) were never routed to the nested `address`/`geo` objects and were instead created as undeclared dynamic properties (a PHP 8.4 deprecation).
- `org\schema\constants\traits\Order::ACCEPTED_OFFER` (reachable as `Schema::ACCEPTED_OFFER`) held `'acceptedPaymentMethod'` instead of `'acceptedOffer'`, mismatching the `Order::$acceptedOffer` property it names.
- The same trait's `ORDER__ITEM` constant (double underscore, unused) named no matching property; renamed to `ORDERED_ITEM` with value `'orderedItem'`, matching `Order::$orderedItem`.
- Removes the dead-code duplicate `org\schema\enumerations\status\StatusEnumeration` (a second, unrelated class sharing the short name of `org\schema\enumerations\StatusEnumeration`, the one actually used everywhere else in the `status` sub-namespace). `ActionStatusType` turned out to be silently relying on the duplicate through unqualified same-namespace class resolution (no explicit `use`); it now explicitly `use`s the real `StatusEnumeration`, restoring `ActionStatusType` and its four members (`ActiveActionStatus`, `CompletedActionStatus`, `FailedActionStatus`, `PotentialActionStatus`).
- The five `PaymentStatusType` members (`PaymentComplete`, `PaymentDue`, `PaymentDeclined`, `PaymentPastDue`, `PaymentAutomaticallyApplied`) now `extends PaymentStatusType` instead of `extends StatusEnumeration` directly, matching the one-class-per-member convention used by `OrderStatus`'s members — `is_subclass_of(PaymentComplete::class, PaymentStatusType::class)` now returns `true`.

## [1.2.0] - 2026-06-26

### Added

- Adds the `xyz\oihana\schema\thesaurus` namespace and the `ThesaurusTerm` entity (extends the schema.org `DefinedTerm`) — a thesaurus term enriched with house-specific properties (e.g. `color`, a `#RRGGBB` hex string) layered on top of harvested data. These local properties survive a re-harvest because the harvest performs an AQL `UPSERT ... UPDATE` merge that only rewrites the source fields and leaves untouched attributes in place.
  - Adds the companion `xyz\oihana\schema\constants\traits\thesaurus\ThesaurusTermTrait` trait centralising the `ThesaurusTerm` property name constant (`COLOR`), and the domain-level `xyz\oihana\schema\constants\traits\ThesaurusTrait` aggregator (mirrors `AuthTrait`/`HttpTrait`). The aggregator is wired into `xyz\oihana\schema\constants\Oihana`, so the field is reachable via `Oihana::COLOR` (its value matches the `COLOR` keys already exposed by the auth traits).
  - Adds the `tests/xyz/oihana/schema/thesaurus` unit-test suite covering `ThesaurusTerm` defaults, constants and hydration.
- Adds the SKOS hierarchy layer to the `thesaurus` namespace, so the library can model parent/child concept trees that schema.org alone cannot express.
  - Adds `xyz\oihana\schema\thesaurus\Concept` (extends the schema.org `DefinedTerm`, equated by schema.org with `skos:Concept`) carrying the SKOS semantic relations through the new `xyz\oihana\schema\thesaurus\traits\HasSkosRelations` trait: `broader` (the direct parent, `null|string|array|Concept`), `narrower`, `broaderTransitive` and `narrowerTransitive` (`null|string|array`, hydrated element-by-element via `#[HydrateWith(Concept::class)]`). All relations are nullable and traversal-only — never persisted, never harvested, populated only on selected API responses. Each accepts a bare `_key` string, an AQL-projected associative array (rebuildable via `new Concept($array)`) or a hydrated object.
  - Adds `xyz\oihana\schema\thesaurus\ProductCategoryTerm` (extends `Concept`, `use HasColor`) — the only thesaurus family that is both hierarchical and colored; flat families stay on `ThesaurusTerm`.
  - Adds the companion `xyz\oihana\schema\constants\traits\thesaurus\ConceptTrait` (constants `BROADER`, `BROADER_TRANSITIVE`, `NARROWER`, `NARROWER_TRANSITIVE`), aggregated through `ThesaurusTrait` into `Oihana` (reachable as `Oihana::BROADER`, etc.).
  - Adds the `ConceptTest` and `ProductCategoryTermTest` suites, covering defaults, constants, the `Oihana` aggregation, and both hydration paths (raw constructor assignment vs `#[HydrateWith]` honored by `Reflection::hydrate()`).
- Extends the SKOS layer with concept schemes, associative relations and documentation notes.
  - Adds `xyz\oihana\schema\thesaurus\ConceptScheme` (extends the schema.org `DefinedTermSet`, equated by schema.org with `skos:ConceptScheme`) with `hasTopConcept` (`null|string|array`, hydrated via `#[HydrateWith(Concept::class)]`) — the scheme's root concepts, inverse of `Concept::$topConceptOf`. Scheme membership of a concept is already carried by the inherited `DefinedTerm::$inDefinedTermSet` (`skos:inScheme`).
  - Adds `related` (`skos:related`, associative link) to `HasSkosRelations`, plus `topConceptOf` (`null|string|array|ConceptScheme`) and `hiddenLabel` (search-only label) to `Concept`.
  - Adds the `xyz\oihana\schema\thesaurus\traits\HasSkosNotes` trait — the SKOS documentation notes `changeNote`, `editorialNote`, `example`, `historyNote`, `note` and `scopeNote` (`skos:definition`/`prefLabel`/`altLabel` are already covered by the inherited `description`/`name`/`alternateName`).
  - Adds the companion constant traits `SkosNotesTrait` and `ConceptSchemeTrait`, extends `ConceptTrait` (`HIDDEN_LABEL`, `RELATED`, `TOP_CONCEPT_OF`), and aggregates them all through `ThesaurusTrait` into `Oihana`.
  - Adds the `ConceptSchemeTest` suite and extends `ConceptTest` (relations, notes, label, the new constants and the `Oihana` aggregation, both hydration paths).
- Adds the SKOS mapping relations to `Concept`, to align a local concept with concepts in other schemes (e.g. a back-office category to an external taxonomy).
  - Adds the `xyz\oihana\schema\thesaurus\traits\HasSkosMappings` trait — `broadMatch`, `closeMatch`, `exactMatch`, `narrowMatch` and `relatedMatch` (`null|string|array`, hydrated via `#[HydrateWith(Concept::class)]`), ranging from the strongest claim (`exactMatch`) to the loosest (`relatedMatch`).
  - Adds the companion `SkosMappingsTrait` constants, aggregated through `ThesaurusTrait` into `Oihana`, and extends `ConceptTest` with the mapping constants, the `Oihana` aggregation and hydration.
  - With this, the `thesaurus` namespace covers the SKOS core: `Concept`/`ConceptScheme`, the hierarchy (`broader`/`narrower` and their transitive forms), the associative (`related`) and cross-scheme mapping relations, the labels (`name`/`alternateName`/`hiddenLabel`) and the documentation notes.
- Adds the bilingual wiki guide for the `xyz\oihana\schema\thesaurus` namespace (`oihana-thesaurus.md`, EN/FR) — when to use it, the traversal-only relations, code examples, the class catalog, a SKOS-coverage table and the property/constant traits. Lists it in the README `🗂️ Schemas overview` table and in both wiki indexes.
- Adds the SKOS collections — non-hierarchical groupings of concepts — completing the SKOS core coverage.
  - Adds `xyz\oihana\schema\thesaurus\Collection` (extends `Intangible`, like the schema.org `ItemList`) with a **polymorphic** `member` (`null|string|array`, `#[HydrateWith(Concept::class, Collection::class)]`): each entry dispatches on its `@type` discriminator, so a collection can hold concepts and/or nested collections (falling back to `Concept`).
  - Adds `xyz\oihana\schema\thesaurus\OrderedCollection` (extends `Collection`) with `memberList` for an explicitly ordered grouping.
  - Adds the companion `CollectionTrait` (`MEMBER`, `MEMBER_LIST`), aggregated through `ThesaurusTrait` into `Oihana`. Members stay nullable and traversal-only.
  - Adds the `CollectionTest` (incl. the polymorphic `@type` dispatch) and `OrderedCollectionTest` suites. SKOS-XL and the abstract super-properties (`semanticRelation`, `mappingRelation`) remain intentionally out of scope.
- Updates the bilingual `oihana-thesaurus.md` wiki guide (EN/FR) for the SKOS collections — adds `Collection`/`OrderedCollection` to the class catalog and the SKOS-coverage table, the `HasSkosMembers`/`CollectionTrait` rows, a polymorphic-`member` example, and bumps the namespace class count (4 → 6) in the README overview table and both wiki indexes.

### Changed

- Extracts the `ThesaurusTerm::$color` property into a reusable `xyz\oihana\schema\thesaurus\traits\HasColor` trait, so the color hint can be composed by several thesaurus entities without duplication. `ThesaurusTerm` now `use`s this trait — no change to its public surface (the `color` property and the `ThesaurusTerm::COLOR` constant are unchanged).

## [1.1.0] - 2026-06-23

### Added

- Adds the bilingual wiki guides for the `xyz\oihana\schema\business` (`oihana-business.md`) and `xyz\oihana\schema\http` (`oihana-http.md`) namespaces (EN/FR), and lists both in the README `🗂️ Schemas overview` table and the wiki indexes.
- Adds the `Docs` GitHub Actions workflow that builds the phpDocumentor site (`composer doc`) and deploys it to GitHub Pages on every push to `main`. The generated `docs/` output is no longer tracked in git (now gitignored), and `phpdoc.xml` is bumped to `1.1.0`. Uses the Node 24 majors of the Pages actions (`configure-pages@v6`, `upload-pages-artifact@v5`, `deploy-pages@v5`) to avoid the Node 20 deprecation warnings.
- Adds the `xyz\oihana\schema\business` namespace and the `BusinessIdentity` entity (extends `Intangible`) — the typed link between an authenticated account and a business entity (a `Person` or an `Organization`), exposed through a single `subject` property. Keeps the account and its linked entity decoupled (no data merging); `subject` is a resolved reference, never a copy. The identity type is **derived** from the subject (its Schema.org `additionalType`), not stored on the link. `subject` accepts a hydrated object (`Person` / `Organization` / `Thing`), a scalar reference, **or** a raw associative `array` (an AQL-projected reference) — the hydrator does not force a class, so a downstream project can subclass and override the property with `#[HydrateWith]` if it wants a fixed type.
  - Adds the companion `xyz\oihana\schema\constants\traits\business\BusinessIdentityTrait` trait centralising the `BusinessIdentity` property name constant (`SUBJECT`). It is intentionally **not** aggregated into `xyz\oihana\schema\constants\Oihana` because its `SUBJECT` key collides with the already-aggregated `auth\PermissionTrait::SUBJECT`.
  - Adds the `identities` property (array of `BusinessIdentity`, hydrated via `#[HydrateWith]`) to `xyz\oihana\schema\auth\User`, with the companion `UserTrait::IDENTITIES` constant. An account may hold several identities (e.g. both a seller and a customer contact).
  - Adds neutral read accessors so consumers can navigate the link without re-implementing the lookup logic : `BusinessIdentity::subjectType()` (the subject's `additionalType`), `BusinessIdentity::isType()` (type test), `BusinessIdentity::subjectKey()` and `BusinessIdentity::worksForKey()` (resolve the `_key`/`id` of the subject, or of the organization it works for), plus `User::firstIdentityBySubjectType()` and `User::identitiesBySubjectType()` to filter the account's identities by subject type. Every accessor handles a `subject` that is either a hydrated object or a raw associative array.
  - Adds the `tests/xyz/oihana/schema/business` unit-test suite covering `BusinessIdentity` and the new `User::$identities` field.
  - Adds the `UserProfile` entity (extends `Intangible`) — a creation-time template that pairs an authorization `role` with the `expectedType` (`additionalType`) of the person the account will be linked to, plus a `color` UI hint. It carries no per-account state : it is consumed once, at creation time, to grant a role and attach a business identity. `role` is a resolved reference accepting a hydrated `Role` object, a scalar role key / name, **or** a raw associative `array` (an AQL-projected reference).
  - Adds the companion `xyz\oihana\schema\constants\traits\business\UserProfileTrait` trait centralising the `UserProfile` property name constants (`COLOR`, `EXPECTED_TYPE`, `ROLE`). Like `BusinessIdentityTrait`, it is intentionally **not** aggregated into `xyz\oihana\schema\constants\Oihana`; both are composed into the `xyz\oihana\schema\constants\traits\BusinessTrait` aggregator instead.
  - Adds the `tests/xyz/oihana/schema/business/UserProfileTest` unit-test suite covering the `UserProfile` defaults, constants and hydration.
- Adds the `xyz\oihana\schema\http` namespace and the `UserAgentInfo` DTO (extends `Intangible`) — structured view of an HTTP `User-Agent` header with `browser`, `browserVersion`, `os`, `osVersion`, `deviceType`, `isBot` and `raw` properties. Designed to be populated by the parsing helpers in `oihana/php-http` and to be embedded in `Session` / `AuditAction` records.
  - Adds the companion `xyz\oihana\schema\constants\traits\http\UserAgentInfoTrait` trait centralising the property name constants.
  - Adds the `xyz\oihana\schema\constants\http\DeviceType` constant class (`bot`, `desktop`, `mobile`, `tablet`, `unknown`) used by `UserAgentInfo::$deviceType`.
  - Adds the domain-level `xyz\oihana\schema\constants\traits\HttpTrait` aggregator (mirrors `AuthTrait`'s pattern) and wires it into `xyz\oihana\schema\constants\Oihana`, so the new HTTP field constants are reachable via `Oihana::BROWSER`, `Oihana::DEVICE_TYPE`, etc.
- Adds the com\progress\schema namespace — object-oriented mapping of the OpenEdge Progress SQL system catalog tables (~16 classes under com\progress\schema\system)
  - Adds Table (SYSTABLES), Column (SYSCOLUMNS) and Index (SYSINDEXES) — refactored with full PHPDoc, corrected `Column::$columnType` typing (previously mislabelled as the table type discriminator), and added the missing Progress columns (`columnId`, `precision`, `radix`, `format`, `label`, `mandatory`, `caseSensitive`, `decimal`, `numberOfRows`, `percentTouched`, `recordSize`, `tableAttributes`, `updateStats`, `ascDesc`, `fieldNumber`, `indexOwner`, `indexSequence`, `numberOfComponents`, `primary`, `unique`)
  - Adds the View class (SYSVIEWS — checkOption, textLength, viewText)
  - Adds the User class (SYSDBAUTH — grantee, grantor, dbaAccess, resourceAccess — de facto OpenEdge SQL user list)
  - Adds the Sequence class (SYSSEQUENCES — cycle, increment, initialValue, minValue, maxValue, sequenceOwner)
  - Adds the Synonym class (SYSSYNONYMS — baseTable, baseTableOwner, synonymOwner)
  - Adds the Procedure class (SYSPROCEDURES — procedureId, procedureOwner, numberOfArguments, returnType, remarks, procedureText)
  - Adds the Trigger class (SYSTRIGGER — event I/U/D, forEach R/S, timing B/A, triggerOwner, triggerText)
  - Adds the TableConstraint, CheckConstraint, ReferentialConstraint and KeyColumnUsage classes (SYS_TBL_CONSTRS, SYS_CHK_CONSTRS, SYS_REF_CONSTRS, SYS_KEYCOL_USAGE — full constraint metadata including matchType, updateRule, deleteRule, keySequence, deferrability)
  - Adds the TableAuth and ColumnAuth classes (SYSTABAUTH, SYSCOLAUTH — per-table and per-column GRANT flags: select, insert, update, delete, references, index, alter)
  - Adds the DataType class (SYSDATATYPES — typeCode, columnLength, dataTypePrecision, dataTypeRadix)
  - Adds the com\progress\schema\constants\Progress aggregator class with `Progress::SCHEMA = 'https://schema.progress.com'`
  - Adds 13 specialized constant traits (Authorization, Column, Common, Constraint, DataType, Index, Procedure, Sequence, Synonym, Table, Trigger, User, View) composed into a single Properties trait
  - Registers the PSR-4 autoload entry `com\progress\\` → `src/com/progress`
  - Adds the tests/com/progress unit-test suite (17 test classes, ~80 tests, 317 assertions) covering every system class and the Progress constants aggregator
- Adds a hand-written bilingual EN/FR wiki under `wiki/` complementing the phpDocumentor API reference
  - Adds wiki/en and wiki/fr language folders with reciprocal cross-links, getting-started guides (`getting-started.md` / `demarrage.md`) and per-namespace guides for `xyz\oihana\schema\auth`, `xyz\oihana\schema\places`, `xyz\oihana\schema` (cross-cutting types) and `com\progress\schema`
  - Splits the `org\schema` guide under `schema-org/` into one sub-page per sub-namespace (`core`, `actions`, `creative-work`, `events`, `places`, `organizations`, `services`, `items`, `enumerations`)
- Adds a `🗂️ Schemas overview` section in README.md with a summary table of all top-level namespaces and `@context` URIs, each row linking to the corresponding bilingual wiki guide
- Adds the SchemaResolver helper class.
- Adds the xyz\oihana\schema\auth namespace
  - Adds the WebApi (extends the schema.org definition), Permission, Role and User classes
  - Adds the Application class (OAuth2/PKCE/M2M client with permissions, IP whitelist, expiration)
  - Adds the Keyfile class (self-sufficient PRIVATE_KEY_JWT keyfile for M2M clients — IdP material `key`, `keyId`, `userId`, `clientId`, `type` plus connection metadata `issuer`, `audience`, `scope`, `apiBaseUrl`)
  - Extends Application with keyId and keyfile properties (active key id and one-shot keyfile payload returned on creation/rotation)
  - Adds the Invitation class (extends Schema.org InviteAction, tracks email invitation lifecycle)
  - Adds the PasswordReset class (extends Schema.org UpdateAction — password-reset request lifecycle: token hash, email, redirectUrl, sentAt ; action-status pending / consumed / expired / cancelled)
  - Adds the PendingRevocation class (provider-agnostic deferred revocation queue — attempts, lastAttemptAt, lastError, provider, reason, targetId, targetType, userIdentifier, userKey) for retrying failed IdP revocations (Zitadel, Magento, Auth0)
  - Adds the OAuthClient class (Zitadel client mirror, resolves opaque clientId to human-readable label)
  - Adds the Policy class (RBAC authorization bundle for M2M applications, with applications, color, permissions, protected, roles and system properties)
  - Adds the Policy::toPolicy() and Policy::toCasbinPolicy() methods (Casbin-ready policy entries from attached permissions)
  - Adds the Role::toCasbinPolicy() and Permission::toCasbinPolicy() aliases of the existing toPolicy() methods
  - Extends Application with createdBy, disabledAt, disabledBy, disabledReason, lastSeenIP, policies and policiesCount properties
  - Adds the Service class (machine identity / Service Account backed by a Zitadel Machine User — JWT private_key_jwt RFC 7523 ; clientId, keyId, keyfile, allowedIPs, expiresAt, lastSeenIP, lastUsedAt, permissions, policies, protected and disabled* audit fields)
  - Adds the Session class (tracks active connections with IP, user-agent, token hash, expiration, revocation) + the SessionRevocationReason constants
  - Extends SessionRevocationReason with the TOKENS_REVOKED constant (surfaced by the auth middleware when a token `iat` predates User::$tokensInvalidBefore)
  - Extends SessionRevocationReason with the USER_REVOKED constant (session explicitly invalidated by the user, e.g. "Sign out from other devices" — distinct from LOGOUT which terminates the current authenticated context)
  - Extends SessionRevocationReason with the EMERGENCY_REVOKE constant (session terminated as part of an emergency security response — incident response, confirmed compromise, automated threat-mitigation workflow)
  - Extends SessionRevocationReason with the ORPHANED constant (session no longer references a valid owning entity — surfaced by background cleanup jobs and referential-integrity sweeps, distinct from USER_DELETED which records an intentional user-deletion event)
  - Extends Role with color, default, level, policies, policiesCount, protected, system properties
  - Extends User with activated, appMetadata, applications, blockedFor, devices, firstLoginAt,maxLevel, pendingEmail, pendingEmailSince, signedUp and metadata properties
  - Extends User with invitationStatus and status properties (admin lifecycle gating and invitation projection)
  - Extends User with pendingEmailCodeExpiresAt and pendingEmailCodeHash properties (verification code lifecycle for email change flow)
  - Extends User with color, protected and system properties (admin display color and write/delete protection flags, provided by ProtectedResourceTrait)
  - Extends User with tokensInvalidBefore property (epoch-seconds cutoff used by the auth middleware to reject access tokens whose `iat` predates a bulk session revocation)
- Adds the JWTAlgorithm constant class
- Adds the JwtClaim constant class — full IANA JSON Web Token Claims registry coverage:
  - RFC 7519 §4.1 registered claims exposed under both short and long aliases (`ISS`/`ISSUER`, `SUB`/`SUBJECT`, `AUD`/`AUDIENCE`, `EXP`/`EXPIRES_AT`, `NBF`/`NOT_BEFORE`, `IAT`/`ISSUED_AT`, `JTI`/`JWT_ID`)
  - OAuth 2.0 / OIDC common claims (`azp`, `nonce`, `auth_time`, `acr`, `amr`, `scope`, `scp`, `client_id`)
  - OIDC Session Management (`sid` / `SESSION_ID` — Front-Channel / Back-Channel Logout)
  - OIDC ID Token validation hashes (`at_hash`, `c_hash`)
  - OIDC Core §5.1 standard profile claims (`name`, `given_name`, `family_name`, `middle_name`, `nickname`, `preferred_username`, `profile`, `picture`, `website`, `email`, `email_verified`, `gender`, `birthdate`, `zoneinfo`, `locale`, `phone_number`, `phone_number_verified`, `address`, `updated_at`)
  - RFC 8693 Token Exchange (`act`, `may_act`)
  - RFC 7800 Proof-of-Possession (`cnf`)
  - Provider-specific / non-standard (`groups`, `roles`, `entitlements`, `tid`, `oid`)
- Adds the InvitationStatus constant class (none, pending, accepted, expired, canceled — user-side projection of the latest invitation lifecycle)
- Adds the UserStatus constant class (active, disabled — admin-controlled login gating, distinct from the immutable activated flag)
- Adds the xyz\oihana\schema\constants\auth namespace
  - Adds the KeyfileType constant class (application, serviceaccount — IdP-emitted keyfile types, backed by ConstantsTrait)
  - Adds the TokenRequestField constant class (OAuth2 token endpoint form fields — assertion, client_assertion, client_assertion_type, grant_type, scope)
  - Adds the TokenRequestValue constant class (canonical values paired with TokenRequestField — DEFAULT_SCOPE, GRANT_CLIENT_CREDENTIALS, GRANT_JWT_BEARER, JWT_BEARER_ASSERTION_TYPE)
  - Adds the TokenResponseField constant class (RFC 6749 §5.1 successful response fields, plus OIDC and vendor extensions — access_token, expires_at, expires_in, id_token, refresh_token, scope, token_type)
- Adds ItemAvailability
- Adds the PostalAddress::extendedAddress property (new standard property in https://schema.org/PostalAddress)
- Adds the xyz\oihana\schema\places namespace
  - Adds the Site, JobSite, Office, Warehouse classes
- Adds the xyz\oihana\schema\auth\WebApplication class
- Adds the org\schema\actions namespace with the full Schema.org Action type hierarchy (~115 action classes)
- Adds the JSONSerializer tool and integrates it in ThingTrait::jsonSerialize
- Adds the ThingTrait::getReduceOptions method
- Adds the Offer::provider property
- Adds role fields and WebApplication trait in the auth namespace
- Adds the xyz\oihana\schema\constants\traits\auth namespace with property-name traits:
  - ApplicationTrait, InvitationTrait, KeyfileTrait, OAuthClientTrait, PasswordResetTrait, PendingRevocationTrait, PolicyTrait, ServiceTrait, SessionTrait
  - Extends ApplicationTrait with keyId and keyfile constants
  - Adds the shared property traits: ClientIdTrait (clientId), ProtectedResourceTrait (color, protected, system)
  - Adds the plural collection traits: ApplicationsTrait, PermissionsTrait, PoliciesTrait, RolesTrait, ServicesTrait, UsersTrait
  - Composes ServicesTrait into PolicyTrait and UserTrait (services and servicesCount constants now reachable through Policy and User)
  - Extends RoleTrait with default, level, policies, policiesCount constants (color, protected, system now provided by ProtectedResourceTrait)
  - Extends UserTrait with activated, appMetadata, applications, blockedFor, devices, firstLoginAt, metadata, signedUp constants
  - Extends UserTrait with invitationStatus and status constants
  - Extends UserTrait with pendingEmailCodeExpiresAt and pendingEmailCodeHash constants
  - Extends UserTrait with tokensInvalidBefore constant (paired with the new User::$tokensInvalidBefore property)
  - Extends KeyfileTrait with apiBaseUrl, audience, issuer, scope and userId constants (removes the now-redundant APP_ID — the Keyfile property still exists, but the constant is provided by OAuthClientTrait)
- Composes the new auth traits into the AuthTrait aggregator
- Adds the xyz\oihana\schema\AuditAction class (auditable action with request tracking and RGPD-compliant logging)
- Extends AuditAction with event and outcome properties (business event tag and machine-readable result of the action)
- Adds the xyz\oihana\schema\enumerations\AuditActionType enumeration (CREATE, UPDATE, DELETE, ADD, LOGIN, LOGOUT, REJECT)
- Adds the xyz\oihana\schema\constants\traits\AuditTrait with AuditAction property constants
- Extends AuditTrait with event and outcome constants
- Adds the AuditTrait in the Oihana constants class

### Changed

- `SchemaResolver` now accepts a **list** of types for the discriminator (multi-typed documents), resolved by **map declaration order** (consistent with `php-arango`'s `FederatedSearch`), falling back to the default; scalar resolution unchanged.
- ThingTrait::jsonSerialize now returns all null properties by default (no compression)
- Refactors the ThingTrait::toArray implementation (removes the $class parameter)
- Refactors ApplicationTrait, OAuthClientTrait, SessionTrait and WebApplicationTrait to consume the shared ClientIdTrait
- Refactors PolicyTrait, RoleTrait and UserTrait to consume the shared ProtectedResourceTrait
- Extracts the `$color`, `$protected` and `$system` properties into the new HasProtectedResource property trait (xyz\oihana\schema\auth\traits) — applied to Permission, User and WebAPI (inherited by Policy and Role), removing the duplicated inline declarations
- Refactors PermissionTrait and WebAPITrait to consume the shared ProtectedResourceTrait (exposes COLOR, PROTECTED, SYSTEM constants for consistency with PolicyTrait, RoleTrait and UserTrait)
- Extends Permission with color, protected and system properties (admin display color and write/delete protection flags, provided by HasProtectedResource)
- Extends Policy with services and servicesCount properties (inbound services referencing this policy)

### Fixed

- Fixes `DataFeed` and `DataCatalog` referencing their related type as `DataSet` while the actual class is `Dataset` (the schema.org casing, https://schema.org/Dataset). On a case-sensitive filesystem (e.g. Linux CI) the PSR-4 autoloader could not resolve `DataSet.php`, making `DataFeed` a fatal load error. References now match the real class name.
- Fixes `ProductCollection` being impossible to instantiate (fatal error): it extends `Product` (which declares `$funding` as `null|string|array|Grant`) while also using `CreativeWorkTrait`, whose `$funding` was the incompatible `null|Grant|array`. The trait property is now `null|string|array|Grant`, so the composition is valid.
- Fixes the areaServed property type to accept integer values
- Fixes Role::toPolicy() crashing when the permissions property is uninitialized
- Fixes PermissionTrait::NAME constant value (was incorrectly set to 'domain' instead of 'name')
- Fixes Application using the plural ApplicationsTrait (collection constants APPLICATIONS, APPLICATIONS_COUNT) instead of the singular ApplicationTrait — Application::ALLOWED_IPS, KEY_ID, KEYFILE, etc. now resolve correctly
- Fixes SessionRevocationReason::USER_DELETED value (was incorrectly set to 'user_disabled', now resolves to 'user_deleted')

### Removed

- Removes the Scope class and ScopeTrait (replaced by Policy)
- Removes the ApplicationTemplate class and ApplicationTemplateTrait (Application lifecycle simplified)

## [1.0.1] - 2025-10-30

### Added

- Adds xyz\oihana\schema (new package)
- Adds xyz\oihana\schema\Log
- Adds xyz\oihana\schema\Pagination

- Adds the org\schema\DublinCore class

- Adds the org\schema\constants\Schema constant

## [1.0.0] - 2025-06-17

### Added

- Adds schema\ folder with all first classes and helpers
