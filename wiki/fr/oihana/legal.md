# `xyz\oihana\schema\legal` — Textes à lire ou à accepter

L'espace de noms `xyz\oihana\schema\legal` décrit **les textes qu'une application ou un site présente à ses utilisateurs** : l'information sur les données personnelles, les conditions d'utilisation, une règle de sécurité. Il garde aussi **chacune de leurs versions**, **les réponses des personnes** et **les rappels** envoyés.

> 🇬🇧 This page is also available in [English](../../en/oihana/legal.md).

---

## Quand l'utiliser

Ces classes servent quand un texte change avec le temps et qu'il faut pouvoir dire **ce qu'il disait un jour donné** :

- publier une nouvelle version sans perdre la précédente ;
- préparer un brouillon que les lecteurs ne voient pas ;
- publier aujourd'hui un texte qui entrera en vigueur le mois prochain ;
- annuler une version publiée par erreur, en disant pourquoi ;
- garder qui a lu ou accepté une version, et quand ;
- voir qui n'a pas encore répondu, et lui envoyer un rappel.

Chaque entité porte `@context = 'https://schema.oihana.xyz'` dans la sortie JSON-LD.

---

## Le texte, ses versions et les réponses

| Classe | Ce qu'elle dit |
|---|---|
| [`LegalDocument`](../../../src/xyz/oihana/schema/legal/LegalDocument.php) | **Ce qui ne change pas** d'une version à l'autre : le nom court, le titre, ce qui est demandé, et à qui. |
| [`LegalDocumentVersion`](../../../src/xyz/oihana/schema/legal/LegalDocumentVersion.php) | **Ce que dit le texte**, à un moment donné, et la façon de le présenter. |
| [`LegalAgreement`](../../../src/xyz/oihana/schema/legal/LegalAgreement.php) | **La réponse d'une personne** : elle a lu une version, ou elle l'accepte. |
| [`LegalRecipient`](../../../src/xyz/oihana/schema/legal/LegalRecipient.php) | **Où en est une personne** avec un texte : à jour, ou en attente. |
| [`LegalReminder`](../../../src/xyz/oihana/schema/legal/LegalReminder.php) | **Un rappel** : le courriel qui dit à une personne quels textes l'attendent. |

`LegalDocument` et `LegalDocumentVersion` étendent `org\schema\creativeWork\DigitalDocument`, `LegalAgreement` étend `org\schema\Action`, `LegalRecipient` étend [`User`](auth.md) et `LegalReminder` étend `org\schema\actions\InformAction`.

---

## Exemple rapide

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

| Propriété | Ce qu'elle porte |
|---|---|
| `name` *(héritée)* | Le nom court du texte, qui ne change jamais : une page demande le texte par ce nom. |
| `alternateName`, `description` *(héritées)* | Son titre et une phrase : un texte, ou un par langue. |
| `additionalType` *(héritée)* | Sa nature, une valeur de [`LegalDocumentType`](#listes). |
| `creativeWorkStatus` *(héritée)* | Son état, une valeur de [`LegalDocumentStatus`](#legaldocumentstatus). |
| `color`, `icon` | Sa couleur (`#RRGGBB`) et son icône, une image d'une médiathèque. Elles sont au texte, pas à ses versions : les changer ne demande à personne de relire. |
| `agreementType` | Ce que le texte demande : l'avoir lu, ou l'accepter. Une valeur de [`LegalAgreementType`](#listes). |
| `roles`, `users` | Les rôles et les personnes concernés. Quand rien n'est choisi, le texte s'adresse à tout le monde. |
| `restricted` | Dit si le texte est réservé à ces personnes. Il le reste quand la dernière d'entre elles disparaît : il ne concerne alors personne. |
| `currentVersion` | La version en vigueur, ou rien quand aucune ne l'est. |
| `upcomingVersion` | La version publiée pour une date à venir. |
| `draft` | La version en cours d'écriture. |
| `retiredAt`, `retiredBy` | Quand le texte a été retiré, et par qui. |
| `agreement` | La dernière réponse de la personne qui lit, si elle compte encore. |
| `pending` | Dit si le texte attend une réponse de cette personne. |
| `blocking` | Dit si l'application reste inutilisable tant qu'elle n'a pas répondu. |

Les trois dernières sont calculées quand le texte est lu pour quelqu'un. Elles ne sont jamais enregistrées.

---

## <a id="legaldocumentversion"></a> `LegalDocumentVersion`

Une version publiée **ne se modifie plus** : ce que quelqu'un a lu doit pouvoir être retrouvé. Une erreur se corrige par la version suivante, ou en annulant celle-ci.

| Propriété | Ce qu'elle porte |
|---|---|
| `isPartOf` *(héritée)* | Le texte dont c'est une version. |
| `version` *(héritée)* | Son numéro, donné à la publication. |
| `headline`, `text` *(héritées)* | Son titre et son contenu : un texte, ou un par langue. |
| `inLanguage` *(héritée)* | Les langues dans lesquelles elle est écrite. |
| `creativeWorkStatus` *(héritée)* | Son état, une valeur de [`LegalDocumentStatus`](#legaldocumentstatus). |
| `author`, `datePublished` *(héritées)* | Qui l'a écrite, et la date de sa publication. |
| `publishedBy` | Qui l'a publiée. |
| `changeSummary` | Ce qui change depuis la version précédente, en quelques lignes : un texte, ou un par langue. |
| `strategy` | La façon de la présenter, une valeur de [`LegalStrategy`](#listes). |
| `deadline` | La date limite, avec la stratégie `deadline`. |
| `fullReadRequired` | Dit si le texte doit être parcouru en entier avant de pouvoir répondre. L'application choisit comment le vérifier : la fin du texte atteinte, toutes les pages d'un fichier vues. Ce n'est pas une preuve de lecture. |
| `reviewRequired` | Dit si ceux qui ont lu la version précédente doivent lire celle-ci. Faux pour une faute corrigée. |
| `validFrom`, `validThrough` | Le début et la fin de sa validité. |
| `sha256` | L'empreinte de ce qu'elle dit : elle montre que le texte lu est bien le texte gardé. |
| `cancelledAt`, `cancelledBy`, `cancelledReason` | Quand elle a été annulée, par qui, et pourquoi. |

---

## <a id="legalagreement"></a> `LegalAgreement`

Une réponse est un fait, avec sa date : **elle ne change jamais**. Une nouvelle version peut demander une autre réponse. Un choix que l'on peut retirer, comme autoriser un site à mesurer son audience, est autre chose.

| Propriété | Ce qu'elle porte |
|---|---|
| `agent` *(héritée)* | Le compte de la personne qui a répondu. |
| `startTime` *(héritée)* | La date et l'heure de la réponse. |
| `additionalType` *(héritée)* | Ce qu'elle a répondu, une valeur de [`LegalAgreementType`](#listes). |
| `instrument` *(héritée)* | L'application utilisée. |
| `document` | Le texte. |
| `object`, `version` | La version concernée, et son numéro. |
| `inLanguage` | La langue dans laquelle le texte était affiché. |
| `sha256` | L'empreinte de la version, recopiée à ce moment. |

---

## <a id="legalrecipient"></a> `LegalRecipient`

Une personne concernée par un texte, vue par celle qui suit ce texte. C'est un compte, avec ce qui est calculé pour **un** texte au moment où la liste est lue. Rien n'est enregistré ici.

| Propriété | Ce qu'elle porte |
|---|---|
| `givenName`, `familyName` *(héritées)* | Son nom. |
| `activated` *(héritée)* | Faux pour une personne qui n'est encore jamais venue. |
| `pending` | Dit si le texte attend une réponse de cette personne. |
| `agreement` | Sa dernière réponse à ce texte, si elle compte encore. |
| `reminder` | Son dernier rappel, quel que soit le texte. |
| `remindable` | Dit si un rappel peut lui être envoyé maintenant. |

---

## <a id="legalreminder"></a> `LegalReminder`

Un rappel cite **tous** les textes qui attendent la personne : elle ne reçoit qu'un courriel.

| Propriété | Ce qu'elle porte |
|---|---|
| `agent` *(héritée)* | Qui a demandé le rappel. |
| `startTime` *(héritée)* | La date et l'heure du rappel. |
| `actionStatus` *(héritée)* | Ce qu'est devenu le courriel, une valeur de [`LegalReminderStatus`](#listes). |
| `object` | Les versions qui attendaient la personne. |

---

## <a id="legaldocumentstatus"></a> `LegalDocumentStatus`

[`LegalDocumentStatus`](../../../src/xyz/oihana/schema/enumerations/LegalDocumentStatus.php) est une énumération de statut (`StatusEnumeration`). Chaque valeur est une adresse `https://schema.oihana.xyz/LegalDocumentStatus#…`.

| Constante | Valeur | Ce qu'elle veut dire |
|---|---|---|
| `DRAFT` | `…#Draft` | En cours d'écriture : les lecteurs ne la voient pas. |
| `PUBLISHED` | `…#Published` | Publiée : en vigueur, ou en attente de sa date. |
| `REPLACED` | `…#Replaced` | Une version plus récente est en vigueur. Elle reste lisible dans l'historique. |
| `CANCELLED` | `…#Cancelled` | Publiée par erreur, puis annulée : elle ne compte plus. |
| `RETIRED` | `…#Retired` | Le texte lui-même n'est plus utilisé. C'est l'état d'un texte, jamais d'une version. |

---

## <a id="listes"></a> Les listes de valeurs

| Classe | Valeurs |
|---|---|
| [`LegalAgreementType`](../../../src/xyz/oihana/schema/constants/LegalAgreementType.php) | `read` (dire qu'on a lu : c'est un fait, pas un consentement), `accept` (accepter : un contrat, sans lequel il n'y a pas d'accès). |
| [`LegalDocumentType`](../../../src/xyz/oihana/schema/constants/LegalDocumentType.php) | `cookies`, `privacy` (données personnelles), `security` (règle de sécurité), `terms` (conditions d'utilisation ou de vente). |
| [`LegalReminderStatus`](../../../src/xyz/oihana/schema/constants/LegalReminderStatus.php) | `pending` (le courriel va partir), `sent` (il est parti, ce qui ne dit pas qu'il a été lu), `failed` (il n'est pas parti). |
| [`LegalStrategy`](../../../src/xyz/oihana/schema/constants/LegalStrategy.php) | `available` (rien ne s'affiche), `reminder` (un rappel que l'on peut fermer), `deadline` (un rappel, qui ne se ferme plus après la date limite), `immediate` (avant toute autre chose). |

Ces classes décrivent les valeurs. C'est à l'application de les appliquer.

---

## Voir aussi

- [Authentification & RBAC](auth.md) — les rôles et les utilisateurs cités par un texte.
- [Types transverses](core.md) — les autres énumérations.
