# `xyz\oihana\schema\medias` — La médiathèque Oihana

Le namespace `xyz\oihana\schema\medias` décrit une **médiathèque gérée comme des données** : ses médias et ses dossiers, où les fichiers sont gardés, comment ils sont regroupés, à quoi ressemblent les copies des images, quelles propriétés d'une ressource portent des médias, avec qui on les partage, et ce que disent ses journaux.

> 🇬🇧 This page is also available in [English](../../en/oihana/medias.md).

---

## Quand l'utiliser

- un *MediaStorage* pour un lieu où les fichiers sont gardés — un pilote, une racine, la place qu'il garde libre et celle qu'il mesure,
- un *MediaCatalogue* pour un ensemble de médias qui partagent leurs règles — les types de fichier admis, ses limites, son stockage, sa corbeille, sa lecture publique, ses copies,
- un *MediaSize* pour une taille nommée des copies d'un catalogue (`thumb`, `medium`…),
- un *MediaCapture* pour un enregistrement proposé sur place dans un catalogue — une voix, un film, une photo,
- un *MediaConversion* pour une image qu'un catalogue garde dans un autre type — un PNG en WebP,
- un *MediaResourceType* pour un type de ressource qui porte des médias — les livres, les albums —, avec son libellé et son chemin,
- un *MediaProperty* pour une propriété d'un type de ressource qui porte des médias — les photos d'un livre, la pochette d'un album,
- un *ImageObject*, un *VideoObject*, un *AudioObject*, un *PdfObject*, un *DocumentObject*, un *ArchiveObject* ou un *MediaObject* pour un média, selon son type de fichier,
- un *MediaFolder* pour un dossier, ouvert ou fermé,
- un *MediaAttachment* pour le rattachement d'un média à une ressource — cette photo est la deuxième du livre,
- un *MediaShare* pour un partage avec une personne qui a un compte, un *MediaShareLink* pour un lien de partage,
- un *MediaDeposit* pour un fichier envoyé par un lien, qui attend d'être examiné,
- un *MediaShareEvent* pour une ligne du journal des partages, un *MediaHistoryAction* pour une ligne de l'historique de la place occupée.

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

## Une classe par type de fichier

La classe d'un média suit son `additionalType`. Un PDF peut ainsi recevoir un jour une propriété à lui sans que les images la portent.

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
    MediaObject::class // les autres fichiers, et un média lu en partie, sans son type
);

$class = $resolver( $document );
$media = new $class( $document );
```

- **Toutes ces classes déclarent les mêmes propriétés de médiathèque**, par `HasMediaRecord` : `caption`, `exifData` et `thumbnail` comprises, que schema.org réserve à certains types, `numberOfPages`, `peaks` et `subtitles` aussi, qui ne disent quelque chose que d'un PDF, d'un son ou d'une vidéo. Le constructeur écarte sans bruit une propriété que la classe ne déclare pas : un média lu en partie, sans son type, reçoit `MediaObject`, et ne doit rien perdre.
- **Une image, une vidéo et un son n'héritent pas de notre `MediaObject`**, mais de la classe de schema.org du même nom. Pour accepter n'importe quel média, une propriété ou un paramètre se type donc avec `org\schema\creativeWork\MediaObject`, leur ancêtre commun.
- `DigitalDocument` de schema.org n'est pas utilisé : ce n'est pas un média, il n'a ni adresse ni taille de fichier.

## `writes` et `can`

Un stockage et un catalogue portent deux cartes, servies à côté de la ressource, et gardées en simples tableaux :

- **`writes`** — *ce qu*'une écriture honore, le même pour tous : par verbe HTTP, puis par champ, un descripteur dont les clés sont les constantes de [`Write`](../../../src/xyz/oihana/schema/constants/Write.php) (`type`, `required`, `erasable`, `default`, et `property` pour un champ qui reçoit un média). La carte parle par la présence de ses clés : un verbe sur une valeur vide n'a pas de corps, un verbe absent n'est pas exposé, une carte vide désigne une ressource en lecture seule. C'est le contrat de `ThesaurusScheme::$writes` ([thésaurus](thesaurus.md)).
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
| `MediaStorage`   | `Intangible`      | Où les fichiers sont gardés : `driver`, `root`, `cache`, `secret` (le **nom** du réglage qui porte les accès, jamais les accès eux-mêmes), `minFreeBytes`, `alertFreeBytes` ; `author` ; mesurés, `totalBytes`, `freeBytes`, `usedBytes` (corbeille comprise), `mediaCount` (hors corbeille), `trashCount`, `trashBytes` ; `catalogues` ; `writes`, `can` ; `color`, `protected`, `system`. |
| `MediaCatalogue` | `Collection`      | Un ensemble de médias aux règles communes : `mimeTypes`, `maxBytes`, `maxPixels`, `maxTotalBytes`, `duplicates`, `photoData`, `conversions` (les images gardées dans un autre type), `storage`, `trashDays`, `public`, `autoPublish` (vrai si un fichier est publié dès son envoi, faux par défaut ; n'a de sens que dans un catalogue `public`), `security` (ce que quelqu'un sans compte peut recevoir du catalogue, ou y envoyer : `canDownload`, vrai si un lien peut laisser télécharger, vrai par défaut ; `closedFolders`, vrai si un dossier peut être fermé, vrai par défaut ; `deposit`, vrai si un lien peut recevoir des fichiers dans un dossier, faux par défaut ; `external`, les sortes de liens autorisées — `link`, ouvert par toute personne qui a son adresse ; `code`, réservé à une personne qui l'ouvre avec un code reçu par courriel ; `closed`, le même lien personnel, mais vers un dossier fermé, que ni `link` ni `code` n'autorisent — ; `maxExpires`, la durée maximale d'un partage, en jours ; `notifyManagers`, vrai si les autres personnes qui gèrent un dossier fermé reçoivent un courriel quand l'une d'elles crée ou rétablit un lien vers ce dossier, faux par défaut ; `passwordRequired`, vrai si un lien ouvert à toute personne qui a son adresse doit avoir un mot de passe, faux par défaut ; et `scan`, vrai si un antivirus examine les fichiers envoyés par une personne qui a un compte, vrai par défaut), `sizes`, `formats`, `quality`, `copies`, `order`, `captures` (ce qu'une application propose d'enregistrer sur place : une voix, un film, une photo ; les fichiers acceptés restent ceux de `mimeTypes`), `embeds` (les sites dont le catalogue accepte les médias sans leur fichier, `youtube`, `vimeo`… ; aucun si la liste est vide) ; mesurés, `usedBytes` (corbeille comprise), `mediaCount` (hors corbeille), `trashCount`, `trashBytes`, `unadmittedCount` (les médias que le catalogue n'accepte plus) ; `writes`, `can` ; `color`, `icon`, `protected`, `system`. |
| `MediaCapture`   | `StructuredValue` | Un enregistrement proposé sur place : `additionalType` (`voice`, `video`, `photo`…), `maxDuration` (la durée maximale, en secondes ; absente pour une photo). |
| `MediaConversion` | `StructuredValue` | Une image gardée dans un autre type : `from` (le type reçu), `to` (le type gardé), `lossless` (sans aucune perte), `quality` (de 1 à 100, absente avec `lossless`). |
| `MediaSize`      | `StructuredValue` | Une taille nommée des copies : `name`, `width`, `height`, `fit`. |
| `MediaResourceType` | `Intangible`   | Un type de ressource qui porte des médias, déclaré dans le code de l'application, jamais écrit dans ses données : `_key`, `alternateName`, `path` (le chemin de ses ressources dans l'API), `fields` (les propriétés que ses ressources montrent : vrai pour une liste, faux pour un seul média). |
| `MediaProperty`  | `Intangible`      | Une propriété qui porte des médias : `resource`, `catalogues`, `max`, `mimeTypes`, `maxBytes`, `minWidth`, `minHeight`, `photoData` ; `onRemove` (ce que devient un média que la propriété ne porte plus : `keep`, il reste dans la médiathèque, par défaut ; `trash`, il part à la corbeille ; `purge`, il est effacé tout de suite) ; `required` (vrai si la propriété ne se vide pas, elle se remplace) ; `system` (vrai si l'application en a besoin : elle ne se supprime pas et ne se désactive pas) ; `author` ; calculés à la lecture, `declared` (faux si aucune ressource ne la montre), `mediaCount`, `trashCount`, `unadmittedCount` (les médias qu'elle n'accepte plus depuis un changement de règle ; ils restent en place), `unadmittedReasons` (combien, par motif), `issues` (ce qui ne va pas avec la propriété elle-même). |
| `MediaObject`    | `MediaObject` de schema.org | Un média de n'importe quel type, et la classe par défaut. De `HasMediaRecord` : `nature` (`hosted`, un fichier gardé par la médiathèque ; `remote`, un fichier à une autre adresse ; `embedded`, un média lu sur un autre site, à son `embedUrl`), `provenance` (`uploaded`, `deposited`, `harvested`, `generated`…), `depositedBy` (l'adresse électronique de la personne sans compte qui a envoyé le fichier), `source` (d'où vient le fichier et son identifiant là-bas ; pour un média `embedded`, le site et l'identifiant du média), `storage`, `caption`, `companions` (les fichiers gardés avec le média, qui ne sont pas des médias à part : l'image d'un PDF ou d'une vidéo, les sous-titres d'une vidéo…), `exifData`, `thumbnail` (ses copies), `subtitles` (les sous-titres d'une vidéo, chacun un `MediaObject` de schema.org, avec sa langue `inLanguage`, son `name`, son type et son `contentUrl`), `numberOfPages` (les pages d'un document), `peaks` (la forme d'onde d'un son : des nombres de 0 à 1, à intervalles égaux), `trashed`, `trashedBy`, `purgeDate`, `publishedBy`, `publication` (ce que donne la publication en ce moment : `public`, `paused` ou `none`). De `HasMediaPlace` : `catalogue`, `inCatalogue`, `ancestors`, `ancestorsTruncated`, `closedIn`, `service`, `can`, `linkRules`, `notifiesManagers`. |
| `ImageObject`, `VideoObject`, `AudioObject` | La classe de schema.org du même nom | Une image, une vidéo, un son : les mêmes propriétés que `MediaObject`. `duration` prend un nombre, décimales comprises, un texte ISO 8601 (`PT1M30S`) ou une `Duration`. |
| `DocumentObject` | `MediaObject`     | Un texte, un tableur, une présentation. |
| `PdfObject`      | `DocumentObject`  | Un PDF. |
| `ArchiveObject`  | `MediaObject`     | Un fichier qui en contient d'autres (`zip`, `tar`…). |
| `MediaFolder`    | `Collection`      | Un dossier d'un catalogue : `closed`, `closedDate`, `closing` (ce que sa fermeture ferait, calculé à la lecture), `pendingDeposits` (le nombre de fichiers envoyés par des liens de partage qui attendent d'être examinés ou acceptés, calculé à la lecture), `color` (une couleur d'affichage), et les propriétés de `HasMediaPlace`. Son dossier parent est `isPartOf`. |
| `MediaAttachment` | `Intangible`     | Le rattachement d'un média à une ressource, une arête de la ressource vers le média : `property`, `position`, `origin`, `own` (vrai si le fichier a été envoyé pour cette ressource, faux s'il a été choisi dans la médiathèque), `author`, `media`. Son `additionalType` est le type de la **ressource**. Calculés à la lecture : `resource` et `resourceType` (où le média est utilisé), `reasons` (pourquoi la propriété n'accepte plus ce média). |
| `MediaShare`     | `Intangible`      | Le partage d'un dossier ou d'un média avec un utilisateur ou un rôle : `recipient`, `allFiles`, `canShare`, `can` ; de `HasMediaShareTerms`, `object`, `catalogue`, `author`, `role`, `expires`, `status`, `mailAsked`, `mailStatus`, `notified`. |
| `MediaShareLink` | `Intangible`      | Un lien de partage, pour quelqu'un sans compte : `additionalType` (`folder` ou `media`, ce qu'il ouvre), `email`, `canDownload`, `canResume`, `downloads`, `maxDownloads`, `opened`, `lastOpened`, `hasPassword`, `pauseReason`, `closedDate`, `vouchedBy`, `password`, `salt` ; et les propriétés de `HasMediaShareTerms`. Avec le `role` `deposit`, il n'ouvre rien et reçoit des fichiers dans un dossier : `files`, `bytes`, `maxFiles`, `maxTotalBytes`. |
| `MediaDeposit`   | `MediaObject` de schema.org | Un fichier envoyé par un lien, qui attend d'être examiné. **Ce n'est pas encore un média** : `link`, `catalogue`, `depositedBy`, `status`, `reason` (ce qui le retient), `examined`, `threat` (ce que l'examen a trouvé), `media` (le média qu'il est devenu), `notified`, `purgeDate`, `can`. Son dossier est `isPartOf`, le futur propriétaire du média `owner`, la date de l'envoi `created`. |
| `MediaShareEvent` | `Action`         | Une ligne du journal des partages : `link`, `user`, `folder`, `media`, `deposit`, `catalogue`, `ancestors`, `bytes`, `files`, `attempts`, `reason` (pourquoi un fichier déposé est refusé), `ip`, `purgeAt`. Sa nature est son `additionalType`, sa date son `startTime`. |
| `MediaHistoryAction` | `CheckAction` | Une ligne de l'historique de la place occupée : `object`, `result`, `startTime` de schema.org, et `purgeAt`. |

> ⚠️ `MediaShareLink::$password` (l'empreinte du mot de passe) et `MediaShareLink::$salt` sont des **secrets**. Ils sont déclarés parce que l'application les lit pour vérifier un visiteur ; elle ne doit jamais les servir. Retirez-les avant de sérialiser un lien.

> ⚠️ `depositedBy`, sur un dépôt et sur un média, est une **donnée personnelle** : l'application ne la montre jamais à un visiteur.

> 🔑 `onRemove` ne fait partir qu'un fichier envoyé pour la ressource (`MediaAttachment::$own`) et que rien d'autre n'utilise. Un fichier choisi dans la médiathèque y reste toujours.

`MediaCatalogue::$storage` est une clé nue, un tableau projeté ou un `MediaStorage` hydraté ; `$sizes` s'hydrate en `MediaSize`, `$captures` en `MediaCapture`, `$conversions` en `MediaConversion`, et les `catalogues` d'un stockage ou d'une propriété en `MediaCatalogue`, le `resourceType` d'un rattachement en `MediaResourceType` (`#[HydrateWith]`, par la réflexion seulement). Il en va de même du `catalogue`, du `storage`, du `service` et des dossiers (`ancestors`, `closedIn`) d'un média ; une clé nue y reste une clé.

## Constantes associées

Les clés des propriétés sont exposées par les traits de constantes de [`constants/traits/medias/`](../../../src/xyz/oihana/schema/constants/traits/medias) — `MediaStorageTrait`, `MediaCatalogueTrait`, `MediaSizeTrait`, `MediaCaptureTrait`, `MediaConversionTrait`, `MediaPropertyTrait`, `MediaResourceTypeTrait`, `MediaRecordTrait` (les médias), `MediaPlaceTrait` (les médias et les dossiers), `MediaFolderTrait`, `MediaAttachmentTrait`, `MediaShareTrait`, `MediaShareLinkTrait`, `MediaShareTermsTrait` (les deux partages), `MediaDepositTrait`, `MediaShareEventTrait`, `MediaHistoryActionTrait` — réunis dans `MediasTrait` et dans [`Oihana`](../../../src/xyz/oihana/schema/constants/Oihana.php). Les drapeaux de protection viennent de `ProtectedResourceTrait` ([auth](auth.md)).

## Pour aller plus loin

- [Thésaurus](thesaurus.md) — `ThesaurusScheme`, la première ressource de registre à servir une carte `writes`.
- [Authentification & RBAC](auth.md) — `HasProtectedResource`, partagé par les rôles, les permissions, les stockages et les catalogues.
