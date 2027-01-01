# `xyz\oihana\schema\help` — Guides d'aide

L'espace de noms `xyz\oihana\schema\help` décrit **les guides d'aide d'une application** : de courts textes qui montrent comment faire quelque chose. Il garde le texte que tout le monde lit, le brouillon en cours, et les derniers contenus publiés.

> 🇬🇧 This page is also available in [English](../../en/oihana/help.md).

---

## Quand l'utiliser

Ces classes servent quand les guides s'écrivent dans l'application, sans attendre une livraison :

- corriger un guide en ligne sans que personne ne lise un texte à moitié changé ;
- cacher un guide sans perdre son contenu ;
- revenir à un contenu publié avant ;
- ranger les guides par sujet, et dire quelles pages de l'application ils concernent ;
- réserver un guide à certains rôles ou à certaines personnes ;
- savoir ce que les gens cherchent sans le trouver.

Pour un texte à lire ou à accepter, dont chaque version doit être gardée, voir [`legal`](legal.md).

Chaque entité porte `@context = 'https://schema.oihana.xyz'` dans la sortie JSON-LD.

---

## Le guide et ce qu'il dit

| Classe | Ce qu'elle dit |
|---|---|
| [`HelpGuide`](../../../src/xyz/oihana/schema/help/HelpGuide.php) | **Un guide** : ce qui est en ligne, son brouillon, son sujet et son état. |
| [`HelpGuideMatch`](../../../src/xyz/oihana/schema/help/HelpGuideMatch.php) | **L'endroit où une recherche a trouvé ses mots** : l'étape et un extrait. |
| [`HelpGuideRevision`](../../../src/xyz/oihana/schema/help/HelpGuideRevision.php) | **Ce que dit un guide à un moment donné** : son brouillon, ou un contenu publié avant. |
| [`HelpUnansweredSearch`](../../../src/xyz/oihana/schema/help/HelpUnansweredSearch.php) | **Une recherche sans réponse** : les mots, et combien de fois ils ont été cherchés. |

`HelpGuide` et `HelpGuideRevision` étendent `org\schema\creativeWork\DigitalDocument` ; `HelpGuideMatch` étend `org\schema\StructuredValue`, et `HelpUnansweredSearch` étend `org\schema\Thing`. Le sujet d'un guide est un [`HelpSubjectTerm`](thesaurus.md).

---

## Exemple rapide

Le guide « Du panier au devis » est en ligne. Marie corrige son titre : le brouillon attend d'être publié, et les lecteurs voient toujours l'ancien.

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

| Propriété | Ce qu'elle porte |
|---|---|
| `name` *(héritée)* | Le nom court du guide, qui ne change jamais : une page demande le guide par ce nom. |
| `alternateName`, `description`, `text` *(héritées)* | Son titre, une phrase et son contenu, par langue : ce qui est en ligne. |
| `keywords` | D'autres mots que les gens pourraient chercher : une liste par langue. |
| `inLanguage` *(héritée)* | Les langues dans lesquelles il est écrit. |
| `datePublished` *(héritée)*, `publishedBy` | Quand ce contenu a été publié, et par qui. |
| `medias` | Les médias que montre son contenu, des images surtout. Le contenu nomme un média par sa clé ; cette liste donne l'adresse où le lecteur du guide le trouve. Un média disparu n'y est pas. |
| `match` | Dans les résultats d'une recherche seulement : l'endroit du contenu où les mots sont trouvés, un [`HelpGuideMatch`](#helpguidematch). `null` quand ils sont ailleurs (titre, phrase, autres mots). |
| `about` | Son sujet, un [`HelpSubjectTerm`](thesaurus.md). |
| `position` *(héritée)* | Sa place dans son sujet. |
| `places` | Les pages de l'application concernées, avec les noms que l'application leur donne. Vide : aucune en particulier. |
| `color`, `icon` | Sa couleur (`#RRGGBB`) et son icône, une image d'une médiathèque. |
| `profiles`, `roles`, `users` | Les [profils](business.md), les rôles et les personnes qui lisent le guide. Une personne le lit si elle correspond à un des profils, si elle a un des rôles, ou si elle est nommée. Elle correspond à un profil quand son compte porte le rôle du profil **et** est relié à une fiche du type attendu. |
| `restricted` | Dit si le guide est réservé à ces lecteurs. Il le reste quand le dernier d'entre eux disparaît : personne ne le lit alors. |
| `draft` | Ce qui est en cours d'écriture, un [`HelpGuideRevision`](#helpguiderevision). |
| `status` | Son état, une valeur de [`HelpGuideStatus`](#helpguidestatus). |
| `pending` | Dit si le guide est en ligne avec des changements à publier. |
| `outdated` | Les langues en retard sur la première : elle a été corrigée, et elles non. |
| `buttons` | Les boutons de l'application que montre le texte en ligne, toutes langues réunies, avec les noms que l'application leur donne. Un bouton a pu quitter l'application depuis : en comparant cette liste avec la sienne, elle trouve les guides à corriger. |
| `modified` *(héritée)*, `modifiedBy` | La date de son dernier changement, et son auteur. |

Le sujet, la place, les pages, la couleur, l'icône et les lecteurs sont au guide, pas à ce qu'il dit : les changer ne demande aucune publication.

`draft`, `status`, `pending`, `outdated`, `buttons`, `modified`, `modifiedBy`, `profiles`, `roles`, `users` et `restricted` sont pour les personnes qui écrivent les guides. C'est à l'application de ne pas les donner aux lecteurs.

---

## <a id="helpguidematch"></a> `HelpGuideMatch`

L'endroit d'un guide où une recherche a trouvé ses mots. Il est calculé au moment de la recherche, et n'est jamais enregistré.

| Propriété | Ce qu'elle porte |
|---|---|
| `heading` | Le titre de l'étape, tel que le guide l'affiche. `null` quand les mots sont avant la première étape. |
| `text` | L'extrait, en texte simple : ni Markdown, ni HTML. |
| `marks` | La place de chaque mot trouvé dans l'extrait : son début et sa fin, la fin non comprise. La liste est vide quand les mots ne sont que dans le titre de l'étape. |

Les places se comptent en unités UTF-16, comme les chaînes de JavaScript. Une page met donc un mot en gras avec `text.slice( start , end )`.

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

Un contenu n'a ni numéro ni date d'effet : un guide se corrige librement.

| Propriété | Ce qu'elle porte |
|---|---|
| `isPartOf` *(héritée)* | Le guide. |
| `alternateName`, `description`, `text` *(héritées)* | Le titre, la phrase et le contenu, par langue. |
| `keywords` | Les autres mots, une liste par langue. |
| `inLanguage` *(héritée)* | Les langues dans lesquelles il est écrit. |
| `medias` | Les médias que montre ce contenu, avec leurs adresses. |
| `author`, `modified` *(héritées)* | Pour un brouillon : qui l'a écrit en dernier, et quand. |
| `datePublished` *(héritée)*, `publishedBy` | Pour un contenu publié : quand, et par qui. |

---

## <a id="helpunansweredsearch"></a> `HelpUnansweredSearch`

Une recherche à laquelle aucun guide ne répond. Elle montre quel guide écrire ensuite, ou quel mot manque à un guide qui existe.

| Propriété | Ce qu'elle porte |
|---|---|
| `search` | Les mots cherchés, sans les petits mots (« comment », « une »), séparés par une espace. |
| `count` | Combien de fois ils ont été cherchés. |
| `lastSearched` | Le jour de la dernière recherche, sans l'heure. |
| `expiresAt` | La date à laquelle la recherche est oubliée, sauf si quelqu'un la refait. |

Les mêmes mots ne font qu'une seule recherche, même cherchés mille fois. Elle ne dit ni qui a cherché, ni à quelle heure.

```json
{
    "@type"        : "HelpUnansweredSearch" ,
    "@context"     : "https://schema.oihana.xyz" ,
    "count"        : 12 ,
    "lastSearched" : "2030-01-14" ,
    "search"       : "refaire facture"
}
```

---

## <a id="helpguidestatus"></a> `HelpGuideStatus`

[`HelpGuideStatus`](../../../src/xyz/oihana/schema/enumerations/HelpGuideStatus.php) est une énumération de statut (`StatusEnumeration`). Chaque valeur est une adresse `https://schema.oihana.xyz/HelpGuideStatus#…`.

| Constante | Valeur | Ce qu'elle veut dire |
|---|---|---|
| `DRAFT` | `…#Draft` | Jamais publié : les lecteurs ne savent pas qu'il existe. |
| `PUBLISHED` | `…#Published` | En ligne. |
| `UNPUBLISHED` | `…#Unpublished` | Publié avant, puis mis hors ligne. Son contenu est gardé. |

---

## Voir aussi

- [Thésaurus](thesaurus.md) — `HelpSubjectTerm`, le sujet d'un guide.
- [Médiathèque](medias.md) — `ImageObject`, l'icône d'un guide et les images de son contenu.
- [Textes à lire ou à accepter](legal.md) — les textes dont chaque version est gardée.
