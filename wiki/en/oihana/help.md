# `xyz\oihana\schema\help` — Help guides

The `xyz\oihana\schema\help` namespace describes **the help guides of an application**: short texts that show how to do something. It keeps the text everybody reads, the draft being written, and the last contents published.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/help.md).

---

## When to use it

Reach for these classes when the guides are written in the application, without waiting for a release:

- correct a guide that is online without anybody reading a text half changed;
- hide a guide without losing what it says;
- go back to a content published before;
- sort the guides by subject, and tell which pages of the application they are about;
- keep a guide for some roles or some people;
- know what people search without finding it.

For a text to read or to accept, whose every version must be kept, see [`legal`](legal.md).

Every entity exposes `@context = 'https://schema.oihana.xyz'` in the JSON-LD output.

---

## The guide and what it says

| Class | What it tells |
|---|---|
| [`HelpGuide`](../../../src/xyz/oihana/schema/help/HelpGuide.php) | **A guide**: what is online, its draft, its subject and its state. |
| [`HelpGuideMatch`](../../../src/xyz/oihana/schema/help/HelpGuideMatch.php) | **Where a search found its words**: the step and an extract. |
| [`HelpGuideRevision`](../../../src/xyz/oihana/schema/help/HelpGuideRevision.php) | **What a guide says at a given moment**: its draft, or a content published before. |
| [`HelpUnansweredSearch`](../../../src/xyz/oihana/schema/help/HelpUnansweredSearch.php) | **A search without an answer**: the words, and how many times they were searched. |

`HelpGuide` and `HelpGuideRevision` extend `org\schema\creativeWork\DigitalDocument`; `HelpGuideMatch` extends `org\schema\StructuredValue`, and `HelpUnansweredSearch` extends `org\schema\Thing`. The subject of a guide is a [`HelpSubjectTerm`](thesaurus.md).

---

## Quick example

The guide "From the basket to the quote" is online. Marie corrects its title: the draft waits to be published, and the readers still see the former one.

```php
use org\schema\constants\Schema;

use xyz\oihana\schema\enumerations\HelpGuideStatus;
use xyz\oihana\schema\help\HelpGuide;
use xyz\oihana\schema\help\HelpGuideRevision;

$guide = new HelpGuide
([
    Schema::NAME           => 'from-basket-to-quote' ,
    Schema::ALTERNATE_NAME => [ 'en' => 'From the basket to the quote' , 'fr' => 'Du panier au devis' ] ,
    Schema::DESCRIPTION    => [ 'en' => 'Turn a basket into a quote' , 'fr' => 'Transformer un panier en devis' ] ,
    Schema::TEXT           => [ 'en' => '## Open the basket' , 'fr' => '## Ouvrez le panier' ] ,
    Schema::KEYWORDS       => [ 'en' => [ 'offer' ] , 'fr' => [ 'offre' , 'proposition' ] ] ,
    Schema::IN_LANGUAGE    => [ 'fr' , 'en' ] ,
    Schema::POSITION       => 1 ,
    HelpGuide::ABOUT       => 'selling' ,
    HelpGuide::PLACES      => [ 'basket' , 'quotes' ] ,
    HelpGuide::STATUS      => HelpGuideStatus::PUBLISHED ,
    HelpGuide::PENDING     => true ,
    HelpGuide::DRAFT       => new HelpGuideRevision
    ([
        Schema::ALTERNATE_NAME => [ 'en' => 'Make a quote' , 'fr' => 'Faire un devis' ] ,
        Schema::AUTHOR         => '4242' ,
        Schema::MODIFIED       => '2030-03-16T08:12:00Z' ,
    ]) ,
]);
```

---

## <a id="helpguide"></a> `HelpGuide`

| Property | What it holds |
|---|---|
| `name` *(inherited)* | The short name of the guide, which never changes: a page asks for the guide by this name. |
| `alternateName`, `description`, `text` *(inherited)* | Its title, one sentence and its content, by language: what is online. |
| `keywords` | Other words people may search: a list for each language. |
| `inLanguage` *(inherited)* | The languages it is written in. |
| `datePublished` *(inherited)*, `publishedBy` | When this content was published, and by whom. |
| `medias` | The media its content shows, images above all. The content names a media by its key; this list gives the address where the reader of the guide finds it. A media that is gone is not in it. |
| `match` | In the results of a search only: where its words are in the content, a [`HelpGuideMatch`](#helpguidematch). `null` when they are elsewhere (title, sentence, other words). |
| `about` | Its subject, a [`HelpSubjectTerm`](thesaurus.md). |
| `position` *(inherited)* | Its place in its subject. |
| `places` | The pages of the application it is about, as the application names them. Empty: none in particular. |
| `color`, `icon` | Its color (`#RRGGBB`) and its icon, an image of a media library. |
| `profiles`, `roles`, `users` | The [profiles](business.md), the roles and the people who read the guide. Somebody reads it when they are of one of the profiles, when they hold one of the roles, or when they are named. They are of a profile when their account holds its role **and** is linked to a person of the expected type. |
| `restricted` | Whether the guide is kept for these readers. It stays so when the last of them is gone: nobody reads it then. |
| `draft` | What is being written, a [`HelpGuideRevision`](#helpguiderevision). |
| `status` | Its state, a value of [`HelpGuideStatus`](#helpguidestatus). |
| `pending` | Whether the guide is online with changes to publish. |
| `outdated` | The languages behind the first one: it was corrected, and they were not. |
| `buttons` | The buttons of the application that the online text shows, in all its languages, as the application names them. A button may have left the application since: comparing this list with its own, the application finds the guides to correct. |
| `modified` *(inherited)*, `modifiedBy` | The date of its last change, and who made it. |

The subject, the place, the pages, the color, the icon and the readers belong to the guide, not to what it says: changing them needs no publication.

`draft`, `status`, `pending`, `outdated`, `buttons`, `modified`, `modifiedBy`, `profiles`, `roles`, `users` and `restricted` are for those who write the guides. Keeping them from the readers is up to the application.

---

## <a id="helpguidematch"></a> `HelpGuideMatch`

Where a search found its words in a guide. It is worked out during the search, and never stored.

| Property | What it holds |
|---|---|
| `heading` | The heading of the step, as the guide shows it. `null` when the words come before the first step. |
| `text` | The extract, a plain text: neither Markdown nor HTML. |
| `marks` | Where each word found is in the extract: its start and its end, the end not included. The list is empty when the words are only in the heading of the step. |

The places are counted in UTF-16 units, as the strings of JavaScript are. A page puts a word in bold with `text.slice( start , end )`.

```json
{
    "@type"    : "HelpGuideMatch" ,
    "@context" : "https://schema.oihana.xyz" ,
    "heading"  : "4. Ajustez un prix, si besoin" ,
    "marks"    : [ [ 22 , 26 ] ] ,
    "text"     : "… permet d’imposer un prix ou d’offrir l’article …"
}
```

---

## <a id="helpguiderevision"></a> `HelpGuideRevision`

A content has neither a number nor a date it comes into force: a guide is corrected freely.

| Property | What it holds |
|---|---|
| `isPartOf` *(inherited)* | The guide. |
| `alternateName`, `description`, `text` *(inherited)* | The title, the sentence and the content, by language. |
| `keywords` | The other words, a list for each language. |
| `inLanguage` *(inherited)* | The languages it is written in. |
| `medias` | The media this content shows, with their addresses. |
| `author`, `modified` *(inherited)* | For a draft: who wrote it last, and when. |
| `datePublished` *(inherited)*, `publishedBy` | For a content that was published: when, and by whom. |

---

## <a id="helpunansweredsearch"></a> `HelpUnansweredSearch`

A search that no guide answers. It shows which guide to write next, or which word an existing guide lacks.

| Property | What it holds |
|---|---|
| `search` | The words searched, without the small ones (“how”, “a”), separated by a space. |
| `count` | How many times they were searched. |
| `lastSearched` | The day of the last search, without the time. |
| `expiresAt` | When the search is forgotten, unless somebody makes it again. |

The same words make one search only, even when they are searched a thousand times. It tells neither who searched, nor at what time.

```json
{
    "@type"        : "HelpUnansweredSearch" ,
    "@context"     : "https://schema.oihana.xyz" ,
    "count"        : 12 ,
    "lastSearched" : "2030-01-14" ,
    "search"       : "redo invoice"
}
```

---

## <a id="helpguidestatus"></a> `HelpGuideStatus`

[`HelpGuideStatus`](../../../src/xyz/oihana/schema/enumerations/HelpGuideStatus.php) is a status enumeration (`StatusEnumeration`). Each value is an address, `https://schema.oihana.xyz/HelpGuideStatus#…`.

| Constant | Value | What it means |
|---|---|---|
| `DRAFT` | `…#Draft` | Never published: its readers do not know it exists. |
| `PUBLISHED` | `…#Published` | Online. |
| `UNPUBLISHED` | `…#Unpublished` | Published before, then taken offline. What it says is kept. |

---

## See also

- [Thesaurus](thesaurus.md) — `HelpSubjectTerm`, the subject of a guide.
- [Media library](medias.md) — `ImageObject`, the icon of a guide and the images of its content.
- [Texts to read or to accept](legal.md) — the texts whose every version is kept.
