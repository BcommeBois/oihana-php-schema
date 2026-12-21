# `xyz\oihana\schema\medias` — La médiathèque Oihana

Le namespace `xyz\oihana\schema\medias` décrit une **médiathèque gérée comme des données** : où ses fichiers sont gardés, comment ils sont regroupés, à quoi ressemblent les copies des images, et quelles propriétés d'une ressource portent des médias.

> 🇬🇧 This page is also available in [English](../../en/oihana/medias.md).

---

## Quand l'utiliser

- un *MediaStorage* pour un lieu où les fichiers sont gardés — un pilote, une racine, la place qu'il garde libre et celle qu'il mesure,
- un *MediaCatalogue* pour un ensemble de médias qui partagent leurs règles — les types de fichier admis, ses limites, son stockage, sa corbeille, sa lecture publique, ses copies,
- un *MediaSize* pour une taille nommée des copies d'un catalogue (`thumb`, `medium`…),
- un *MediaProperty* pour une propriété d'un type de ressource qui porte des médias — les photos d'un livre, la pochette d'un album.

Les classes décrivent les ressources ; elles ne déplacent aucun octet. Lire, écrire et mesurer les fichiers est le travail de l'application qui les sert.

## Exemple rapide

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
    MediaStorage::MIN_FREE_BYTES   => 10737418240 , // ne jamais remplir les 10 derniers Gio
    MediaStorage::ALERT_FREE_BYTES => 26843545600 , // alerter sous 25 Gio
]);

$catalogue = new MediaCatalogue
([
    'name'                     => 'posters' ,
    'alternateName'            => [ 'en' => 'Posters' , 'fr' => 'Affiches' ] ,
    MediaCatalogue::MIME_TYPES => [ 'image/*' ] ,
    MediaCatalogue::STORAGE    => 'archive' ,                 // une clé de stockage nue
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

## `writes` et `can`

Un stockage et un catalogue portent deux cartes, servies à côté de la ressource, et gardées en simples tableaux :

- **`writes`** — *ce qu*'une écriture honore, le même pour tous : par verbe HTTP, puis par champ, un descripteur dont les clés sont les constantes de [`Write`](../../../src/xyz/oihana/schema/constants/Write.php) (`type`, `required`, `erasable`, `default`). La carte parle par la présence de ses clés : un verbe sur une valeur vide n'a pas de corps, un verbe absent n'est pas exposé, une carte vide désigne une ressource en lecture seule. C'est le contrat de `ThesaurusScheme::$writes` ([thésaurus](thesaurus.md)).
- **`can`** — ce que *cet appelant* peut faire, une carte de booléens calculée d'après ses droits.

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

## Catalogue des classes

| Classe | Parent | Rôle |
|---|---|---|
| `MediaStorage`   | `Intangible`      | Où les fichiers sont gardés : `driver`, `root`, `cache`, `secret` (le **nom** du réglage qui porte les accès, jamais les accès eux-mêmes), `minFreeBytes`, `alertFreeBytes` ; mesurés, `totalBytes`, `freeBytes`, `usedBytes` (corbeille comprise), `mediaCount` (hors corbeille), `trashCount`, `trashBytes` ; `catalogues` ; `writes`, `can` ; `color`, `protected`, `system`. |
| `MediaCatalogue` | `Collection`      | Un ensemble de médias aux règles communes : `mimeTypes`, `maxBytes`, `maxPixels`, `maxTotalBytes`, `duplicates`, `photoData`, `storage`, `trashDays`, `public`, `security` (ce que le catalogue permet de partager avec quelqu'un sans compte : `external`, les sortes de liens autorisées — `link`, ouvert par toute personne qui a son adresse ; `code`, réservé à une personne qui l'ouvre avec un code reçu par courriel ; `closed`, le même lien personnel, mais vers un dossier fermé, que ni `link` ni `code` n'autorisent — ; `maxExpires`, la durée maximale d'un partage, en jours ; `notifyManagers`, vrai si les autres personnes qui gèrent un dossier fermé reçoivent un courriel quand l'une d'elles crée ou rétablit un lien vers ce dossier, faux par défaut), `sizes`, `formats`, `quality`, `copies`, `order` ; mesurés, `usedBytes` (corbeille comprise), `mediaCount` (hors corbeille), `trashCount`, `trashBytes`, `unadmittedCount` ; `writes`, `can` ; `color`, `protected`, `system`. |
| `MediaSize`      | `StructuredValue` | Une taille nommée des copies : `name`, `width`, `height`, `fit`. |
| `MediaProperty`  | `Intangible`      | Une propriété qui porte des médias : `resource`, `catalogues`, `max`, `mimeTypes`, `maxBytes`, `minWidth`, `minHeight`, `photoData`. |

`MediaCatalogue::$storage` est une clé nue, un tableau projeté ou un `MediaStorage` hydraté ; `$sizes` s'hydrate en `MediaSize`, et les `catalogues` d'un stockage ou d'une propriété en `MediaCatalogue` (`#[HydrateWith]`, par la réflexion seulement).

## Constantes associées

Les clés des propriétés sont exposées par les traits de constantes de [`constants/traits/medias/`](../../../src/xyz/oihana/schema/constants/traits/medias) — `MediaStorageTrait`, `MediaCatalogueTrait`, `MediaSizeTrait`, `MediaPropertyTrait` — réunis dans `MediasTrait` et dans [`Oihana`](../../../src/xyz/oihana/schema/constants/Oihana.php). Les drapeaux de protection viennent de `ProtectedResourceTrait` ([auth](auth.md)).

## Pour aller plus loin

- [Thésaurus](thesaurus.md) — `ThesaurusScheme`, la première ressource de registre à servir une carte `writes`.
- [Authentification & RBAC](auth.md) — `HasProtectedResource`, partagé par les rôles, les permissions, les stockages et les catalogues.
