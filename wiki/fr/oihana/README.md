# `xyz\oihana\schema` — Les extensions Oihana

Le namespace `xyz\oihana\schema` est la **couche maison** de la bibliothèque : les types métier qui n'existent pas dans Schema.org ou qui le spécialisent. Il s'appuie sur le [vocabulaire `org\schema`](../schema-org/README.md) — jamais l'inverse — et signe ses documents du contexte `https://schema.oihana.xyz`.

> 🇬🇧 This page is also available in [English](../../en/oihana/README.md).

---

## Les guides

| Guide | Namespace | Couverture |
|---|---|---|
| [Rendez-vous](appointments.md) | `…\appointments` | Une rencontre convenue avec un client et ce qu'on en écrit : `CustomerAppointment` (un `Event`), `VisitReport`, `FollowUp`, l'énumération `AppointmentStatus`. |
| [Authentification & RBAC](auth.md) | `…\auth` | OAuth2/OIDC, sessions, keyfiles, utilisateurs, rôles, permissions, politiques compatibles Casbin. |
| [Métier](business.md) | `…\business` | `BusinessIdentity` (lien typé compte ↔ entité) et `UserProfile` (gabarit de provisionnement). |
| [Documents commerciaux](business-documents.md) | `…\business\documents` | Le cycle devis → bon de commande → facture (et ses à-côtés) : `BusinessDocument`, `Quote`, `PurchaseOrder`, `Invoice`, `CreditNote`, `DebitNote`, `DeliveryNote`, `GoodsReceiptConfirmation`, `Receipt`, `RemittanceAdvice`, `Statement`/`StatementEntry`, l'export `BusinessDocumentExporter`/`JsonLdExporter`, plus les objets de valeur transverses `TaxDetail`, `Adjustment`, `EcoFeeRule`/`AppliedEcoFee`, `DocumentTotals`, `BusinessDocumentLine`, `PaymentSchedule`/`PaymentInstallment`/`PaymentReminder`, `DeliveryLine`/`ProofOfDelivery`, `GoodsReceiptLine`, `AgingSummary`. |
| [Gestion commerciale](gestion-commerciale.md) | *(guide métier)* | Lecture métier du cycle commercial : le flux devis → commande → livraison → facture → paiement → relevé, ce qui distingue chaque document, les points de vue vendeur/acheteur en miroir, le suivi financier. Le compagnon conceptuel de la référence *Documents commerciaux*. |
| [Textes à lire ou à accepter](legal.md) | `…\legal` | Les textes présentés aux utilisateurs, leurs versions, les réponses et les rappels : `LegalDocument`, `LegalDocumentVersion`, `LegalAgreement`, `LegalRecipient`, `LegalReminder`, l'énumération `LegalDocumentStatus`. |
| [Médiathèque](medias.md) | `…\medias` | Une médiathèque gérée comme des données : `MediaStorage` (où les fichiers sont gardés, la place gardée libre), `MediaCatalogue` (un ensemble de médias aux règles communes), `MediaSize` (une taille nommée des copies), `MediaProperty` (une propriété d'une ressource qui porte des médias) — avec leurs cartes `writes` / `can` ; une classe de média par type de fichier (`ImageObject`, `PdfObject`…), les dossiers, les rattachements, les partages et les journaux. |
| [Entités commerciales](organizations.md) | `…\organizations` | `Company` (SIRET/APE, ingestion adresse + contacts) et ses déclinaisons `Customer`, `Provider`, `Subsidiary`, `Affiliate`. |
| [Personnes](people.md) | `…\people` | `Person` et ses déclinaisons typées `Seller`, `CustomerEmployee`, `Employee`, `ProviderEmployee`, `SubsidiaryEmployee`. |
| [Couche commerce](products.md) | `…\products` | `Product` (arbre des quantités éligibles, conversions, hook `resolveUnitCode()`) et ses satellites. |
| [Lieux](places.md) | `…\places` | Emplacements opérationnels : `Site`, `Office`, `Warehouse`, `JobSite`. |
| [Expédition](shipping.md) | `…\shipping` | Dispositions d'expédition permanentes : `DeliveryRouteAssignment` — quelle tournée dessert une adresse, et quand. |
| [Statistiques](statistics.md) | `…\statistics` | Corps de chiffres déjà mesurés : `Statistics` (le sujet, la direction, l'année, le pas), `ObservationSeries` (une mesure et sa série), les dix mesures du négoce, et les familles `CustomerStatistics` / `ProviderStatistics`. |
| [Thésaurus (SKOS)](thesaurus.md) | `…\thesaurus` | Arbres de concepts SKOS et couche registre (`ThesaurusScheme`, `ThesaurusDomain`). |
| [Guides d'aide](help.md) | `…\help` | Les guides d'aide d'une application, leur brouillon et leurs contenus précédents : `HelpGuide`, `HelpGuideMatch`, `HelpGuideRevision`, `HelpUnansweredSearch`, l'énumération `HelpGuideStatus`. |
| [HTTP](http.md) | `…\http` | Métadonnées structurées de requête : `UserAgentInfo`. |
| [Types transverses](core.md) | racine | `Pagination`, `Log`, `AuditAction`, `InterfaceSettings`, énumérations d'audit. |

## Les mécanismes

| Guide | Couverture |
|---|---|
| [Ingestion](ingestion.md) | Les ponts `__set` qui hydratent une ligne plate en objet imbriqué (adresse, contacts, géolocalisation, propriétés additionnelles). |
| [Fonctions d'assistance](helpers.md) | Les fonctions autoloadées : hydrateurs (relecture typée des documents) et pivots de compte. |

---

## Voir aussi

- [Vocabulaire Schema.org](../schema-org/README.md) — le socle `org\schema` sur lequel tout repose.
- [Démarrage rapide](../demarrage.md) — installation, hydratation, sérialisation JSON-LD.
