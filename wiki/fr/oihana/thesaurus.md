# `xyz\oihana\schema\thesaurus` — Thésaurus Oihana (SKOS)

Le namespace `xyz\oihana\schema\thesaurus` modélise les **schémas de classification et les arbres de concepts** — thésaurus, taxonomies, vocabulaires contrôlés. Il superpose le vocabulaire W3C **SKOS** (`broader`/`narrower`, schémas de concepts, relations d'alignement) au `DefinedTerm` de Schema.org, que Schema.org assimile lui-même à `skos:Concept`.

> 🇬🇧 This page is also available in [English](../../en/oihana/thesaurus.md).

---

## Quand l'utiliser

Choisissez ces classes lorsqu'un simple `DefinedTerm` ne suffit pas — lorsque vos termes forment une **hiérarchie parent/enfant** (par ex. un arbre de catégories produits) ou nécessitent un alignement entre vocabulaires :

- un *ThesaurusTerm* pour un terme **plat** enrichi d'un indice de couleur maison `color` et d'une icône `icon`,
- un *DeliveryMethodTerm* pour un terme plat qui **tarife aussi le port** — la façon dont une commande est acheminée, et ce qu'elle coûte,
- un *DeliveryRouteTerm* pour le **circuit** récurrent que parcourt un camion en propre — les jours où il roule, le dépôt d'où il part (les adresses qu'il dessert sont portées à l'autre bout, voir [`shipping`](shipping.md)),
- un *HelpSubjectTerm* pour le **sujet** d'un guide d'aide — un terme plat avec sa place parmi les autres (voir [`help`](help.md)),
- un *Concept* lorsque les termes se relient entre eux — `broader` (parent), `narrower` (enfants) et leurs fermetures transitives, plus les liens associatifs (`related`) et d'alignement inter-schémas,
- un *ProductCategoryTerm* lorsqu'un concept est **à la fois** hiérarchique et coloré (le cas des catégories produits),
- un *ProductPriceCategoryTerm* pour la même forme, mais dédiée aux **catégories de prix** (une famille tarifaire servant à cadrer les règles et conditions de prix) — distincte d'une catégorie catalogue pour que le `@type` d'un terme reste parlant,
- un *ConceptScheme* pour porter un vocabulaire et exposer ses concepts racines (`hasTopConcept`),
- une *Collection* (ou *OrderedCollection*) pour regrouper des concepts **hors** hiérarchie — un groupe étiqueté, éventuellement ordonné, du type « cépages mis en avant »,
- un *ThesaurusScheme* lorsqu'un vocabulaire doit être **administré dans un registre** — le schéma de concepts plus ses métadonnées administrables (visibilité, affichage, routage) et ses drapeaux de provenance,
- un *ThesaurusDomain* pour ranger les schémas du registre sous des étagères de haut niveau, plates (produits, fournisseurs, expédition…).

Pourquoi SKOS plutôt qu'un couple `parent`/`children` maison ? Parce que Schema.org est léger sur les relations, alors que SKOS est le standard conçu exactement pour les thésaurus — et ancrer sur `DefinedTerm` (plutôt que repartir d'une racine sous `Thing`) conserve le pont Schema.org : `name`, `termCode`, `inDefinedTermSet`, les métadonnées ArangoDB et la sérialisation JSON-LD sont acquis gratuitement.

Chaque entité expose le distinguisheur `@context = 'https://schema.oihana.xyz'` dans le JSON-LD.

---

## Relations « uniquement pour le parcours »

Les relations SKOS (`broader`, `narrower`, `related`, les alignements `*Match`, `topConceptOf`, `hasTopConcept`, `member`, `memberList`) sont **uniquement destinées au parcours** : elles ne sont jamais persistées ni moissonnées — elles ne sont peuplées que sur certaines réponses d'API (par ex. `/{key}/children`, `/descendants`, `/ancestors`).

Chaque relation est une **référence résolue** : elle accepte un objet hydraté, une référence scalaire (une `_key` nue), **ou** un `array` associatif brut (un document projeté par AQL, reconstructible via `new Concept($array)`). Les relations plurielles sont hydratées élément par élément via `#[HydrateWith(Concept::class)]` — mais uniquement sur le chemin d'hydratation par réflexion, pas via le constructeur léger (qui recopie les valeurs telles quelles). Les `member`/`memberList` des collections vont plus loin avec `#[HydrateWith(Concept::class, Collection::class)]` : chaque entrée est aiguillée **polymorphiquement** selon son discriminant `@type` (repli sur `Concept`).

---

## Exemple express

```php
use xyz\oihana\schema\thesaurus\Concept;

$term = new Concept
([
    'name'            => 'Vin rouge' ,
    'termCode'        => 'RED' ,
    Concept::BROADER  => 'categories/100' ,            // une référence _key nue
    Concept::NARROWER =>
    [
        [ 'name' => 'Cabernet Sauvignon' , 'termCode' => 'CAB-SAUV' ] ,
    ],
]);
```

```php
use xyz\oihana\schema\thesaurus\ProductCategoryTerm;

$category = new ProductCategoryTerm
([
    'name'                       => 'Vin rouge' ,
    'termCode'                   => 'RED' ,
    ProductCategoryTerm::COLOR   => '#7B1E3A' ,        // indice d'UI, via HasColor
    ProductCategoryTerm::BROADER => 'categories/100' , // parent SKOS, via Concept
]);
```

```php
use xyz\oihana\schema\thesaurus\ConceptScheme;

$scheme = new ConceptScheme
([
    'name'                         => 'Catégories produits' ,
    ConceptScheme::HAS_TOP_CONCEPT =>
    [
        [ 'name' => 'Vins' ,        'termCode' => 'WINE' ] ,
        [ 'name' => 'Spiritueux' ,  'termCode' => 'SPIRIT' ] ,
    ],
]);
```

```php
use xyz\oihana\schema\thesaurus\Collection;

$collection = new Collection
([
    'name'             => 'Cépages mis en avant' ,
    Collection::MEMBER =>
    [
        [ '@type' => 'Concept'    , 'name' => 'Merlot' ] ,            // hydraté en Concept
        [ '@type' => 'Collection' , 'name' => 'Blancs effervescents' ] , // hydraté en Collection
    ],
]);
```

```php
use xyz\oihana\schema\thesaurus\ThesaurusScheme;

$scheme = new ThesaurusScheme
([
    'name'                     => 'Catégories produits' ,
    ThesaurusScheme::ACTIVE    => true ,
    ThesaurusScheme::COLOR     => '#22C55E' ,
    ThesaurusScheme::DOMAIN    => 'products' ,                        // une clé de domaine nue
    ThesaurusScheme::HARVESTED => true ,                              // cœur des termes en lecture seule
    ThesaurusScheme::PATH      => '/thesaurus/products/categories' ,
    ThesaurusScheme::SYSTEM    => true ,                              // non supprimable via une API
    ThesaurusScheme::TERM_TYPE => 'https://schema.oihana.xyz/ProductCategoryTerm' , // le type des termes
    ThesaurusScheme::WRITES    =>                                     // ce qu'une écriture honore
    [
        'patch' =>
        [
            'color' => [ 'type' => 'string' , 'erasable' => true ] ,
            'icon'  => [ 'type' => 'media'  , 'property' => 'categories.icon' , 'erasable' => true ] ,
        ],
    ],
]);
```

---

## La couche registre

Au-dessus du cœur SKOS, le namespace modélise la vue **registre** d'un catalogue de vocabulaires — quatre couches : *registre → domaines → schémas → concepts (→ liens)*.

- Un **`ThesaurusScheme`** est un thésaurus pris comme un tout, tel qu'il apparaît dans un registre : le `ConceptScheme` plus les métadonnées administrables — `active` (un schéma inactif est masqué, pas supprimé), `color`/`order` (affichage), `domain` (rangement), `path` (le chemin relatif des routes) — et les drapeaux de provenance : sur un schéma `harvested`, le cœur des termes (`id`/`name`) est alimenté par une source externe et en lecture seule, seules les surcouches maison sont éditables ; sur un schéma `system`, le squelette technique est défini en code, donc non supprimable via une API.
- La carte **`writes`** énonce la surface d'écriture de la famille : par verbe HTTP, puis par champ. Elle répond à *ce que la ressource accepte* — pas à *qui* peut écrire, qui reste l'affaire des permissions. Une carte vide se lit « lecture seule », et une clé de verbe absente signifie que le verbe n'est pas exposé du tout. **Chaque champ se décrit lui-même**, pour qu'un consommateur dessine son formulaire sans connaître la famille à l'avance : `type` (ce qu'il contient — `string`, `i18n`, `bool`, `media`… — donc le composant de saisie, et sur un champ `i18n` la possibilité d'effacer une seule langue), `required` (présent seulement si le champ ne peut pas être omis), `erasable` (présent seulement si un `null` explicite reprend la valeur — jamais sur une création, car effacer suppose qu'il y ait déjà quelque chose), `default` (ce que le serveur pose si l'appelant se tait) et, sur un champ `media` seulement, `property` (la clé de la [propriété](medias.md) dont le média doit respecter la règle, par exemple `categories.icon`). Une clé absente est une réponse. 🚨 Les contraintes de validation en sont **délibérément absentes** : celui qui sert le schéma valide et répond champ par champ, les porter ici aussi ouvrirait une seconde source de vérité libre de diverger. L'ensemble est dérivé des déclarations de la famille par le mainteneur du registre, jamais recopié à la main.
- La propriété **`termType`** donne le type des termes que la famille contient, en URI complète — `https://schema.oihana.xyz/ProductCategoryTerm`, `https://schema.org/DefinedTerm`. Un registre dit quels vocabulaires existent avant qu'on n'en lise le contenu ; sans elle, un consommateur doit charger les termes d'une famille rien que pour savoir ce qu'on va lui servir. L'URI complète plutôt que le nom court, parce que les familles ne partagent pas un seul vocabulaire. ⚠️ Elle type les **membres**, jamais l'ensemble : `additionalType` serait le mauvais emplacement, cette propriété-là ajoutant un type à *l'objet qui la porte*.
- Un **`ThesaurusDomain`** est une pure étagère de rangement : il regroupe des schémas mais n'est **pas** un ensemble de termes (il étend `Intangible`, pas `DefinedTermSet`). Le lien domaine↔schéma est porté par `ThesaurusScheme::$domain` — une clé nue, un tableau projeté par AQL ou un objet hydraté (`#[HydrateWith(ThesaurusDomain::class)]`, chemin réflexion uniquement) — et les domaines sont **plats par conception** : ils ne s'imbriquent pas.

---

## Catalogue des classes

| Classe                | Étend            | Rôle                                                                                                                     |
|-----------------------|------------------|--------------------------------------------------------------------------------------------------------------------------|
| `ThesaurusTerm`       | `DefinedTerm`    | Un terme de thésaurus **plat** enrichi d'une couleur maison `color` (`#RRGGBB`) et d'une icône `icon` — pour les vocabulaires sans hiérarchie. |
| `DeliveryMethodTerm`  | `ThesaurusTerm`  | Un terme plat qui tarife aussi le port — `shippingRate`, `freeShippingThreshold` (`null` se lit *jamais gratuit*), `chargeTiming` et `vat`. Les montants restent des scalaires nus : un terme s'hydrate directement depuis une ligne plate. |
| `DeliveryRouteTerm`   | `ThesaurusTerm`  | Le **circuit** récurrent que parcourt un camion en propre — `byDay` (les jours où il roule, valeurs `DayOfWeek` ; une liste vide signifie *pas encore planifié*) et `assignedPOS` (le dépôt d'où il part). Orthogonal à la méthode : une douzaine de tournées peuvent partager l'unique mode « camion en propre », et une tournée ne porte aucun frais. |
| `HelpSubjectTerm`     | `ThesaurusTerm`  | Le **sujet** sous lequel sont rangés les [guides d'aide](help.md) — `position`, sa place parmi les autres : l'auteur choisit l'ordre, qui ne change pas avec la langue. |
| `Concept`             | `DefinedTerm`    | Un **concept SKOS** portant les relations hiérarchiques (`broader`/`narrower` + transitives), associatives (`related`) et d'alignement inter-schémas (`*Match`), le `hiddenLabel` et les notes documentaires. |
| `ProductCategoryTerm` | `Concept`        | Un concept **à la fois** hiérarchique et coloré (`use HasColor`, `use HasIcon`) — la famille des catégories produits. Les familles plates restent sur `ThesaurusTerm`. |
| `ProductPriceCategoryTerm` | `Concept`   | Même forme que `ProductCategoryTerm`, mais pour les **catégories de prix** (familles tarifaires cadrant les règles/conditions de prix). Classe distincte pour que le `@type` reste parlant : une catégorie de prix ne se présente jamais comme une catégorie catalogue. |
| `ConceptScheme`       | `DefinedTermSet` | Un **schéma de concepts SKOS** (un vocabulaire), exposant ses concepts racines via `hasTopConcept`. L'appartenance d'un concept reste portée par `inDefinedTermSet` hérité (`skos:inScheme`). |
| `Collection`          | `Intangible`     | Une **collection SKOS** — un regroupement étiqueté et **non hiérarchique** de concepts (`member`). Les membres sont polymorphes : concepts et/ou sous-collections imbriquées. |
| `OrderedCollection`   | `Collection`     | Une `Collection` dont les membres ont un ordre signifiant (`memberList`).                                                 |
| `ThesaurusScheme`     | `ConceptScheme`  | Un thésaurus **tel qu'enregistré dans un registre** — les métadonnées administrables (`active`, `color`, `icon`, `order`, `domain`, `path`), les drapeaux de provenance (`harvested`, `system`), le type de ses termes (`termType`) et la surface d'écriture (`writes`, par verbe puis par champ). |
| `ThesaurusDomain`     | `Intangible`     | Un **domaine de registre** — le regroupement plat, de haut niveau, des schémas. Le lien est porté par `ThesaurusScheme::$domain`, pas par le domaine. |

### Couverture SKOS en un coup d'œil

| Élément SKOS              | Où                                                          |
|---------------------------|-------------------------------------------------------------|
| `skos:Concept`            | `Concept` (← `DefinedTerm`)                                  |
| `skos:ConceptScheme`      | `ConceptScheme` (← `DefinedTermSet`)                         |
| Hiérarchie                | `broader`, `narrower`, `broaderTransitive`, `narrowerTransitive` |
| Relation associative      | `related`                                                   |
| Points d'entrée du schéma | `hasTopConcept`, `topConceptOf` (`inScheme` = `inDefinedTermSet`) |
| Libellés                  | `name` (prefLabel), `alternateName` (altLabel), `hiddenLabel` |
| Notes documentaires       | `changeNote`, `editorialNote`, `example`, `historyNote`, `note`, `scopeNote` |
| Alignements inter-schémas | `exactMatch`, `closeMatch`, `broadMatch`, `narrowMatch`, `relatedMatch` |
| Collections               | `Collection`, `OrderedCollection` (`member`, `memberList`)  |

`skos:definition` est volontairement mappé sur le `description` hérité, non dupliqué. **SKOS-XL** (libellés réifiés) et les super-propriétés abstraites (`skos:semanticRelation`, `skos:mappingRelation`) sont volontairement hors périmètre.

Pour la liste exhaustive des propriétés, parcourez le code source sous [`src/xyz/oihana/schema/thesaurus/`](../../../src/xyz/oihana/schema/thesaurus) ou la [référence d'API](../../../docs).

---

## Traits de propriétés

Chaque classe associe un **trait porteur de propriétés** à son **trait de constantes**, afin qu'un concept compose exactement les capacités dont il a besoin :

| Trait de propriétés                                                                                  | Porte                                                             |
|-----------------------------------------------------------------------------------------------------|------------------------------------------------------------------|
| [`HasColor`](../../../src/xyz/oihana/schema/traits/HasColor.php)                                        | `color` (partagé par `ThesaurusTerm`, `ProductCategoryTerm`, `ProductPriceCategoryTerm`, `ThesaurusDomain` et `ThesaurusScheme` — et, hors thésaurus, par [`ProductType`, `Certification`, `PriceSegmentation` et `TaxRate`](products.md), par [`MediaFolder`](medias.md), par [`LegalDocument`](legal.md) et par [`HelpGuide`](help.md)) |
| [`HasIcon`](../../../src/xyz/oihana/schema/traits/HasIcon.php)                                          | `icon` — une image d'une médiathèque ([`ImageObject`](medias.md)), partagée par ces mêmes classes, [celles des produits](products.md) comprises, et par [`Role`, `Policy`](auth.md), [`UserProfile`](business.md), [`MediaCatalogue`](medias.md), [`LegalDocument`](legal.md) et [`HelpGuide`](help.md) — un dossier n'en a pas. `null` : aucune icône |
| [`HasSkosRelations`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosRelations.php)              | `broader`, `narrower`, les formes transitives, `related`         |
| [`HasSkosNotes`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosNotes.php)                      | les six notes documentaires SKOS                                 |
| [`HasSkosMappings`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosMappings.php)                | les cinq relations d'alignement `*Match` inter-schémas           |
| [`HasSkosMembers`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosMembers.php)                  | `member` — l'appartenance polymorphe à une collection            |

---

## Constantes associées

Les clés de propriétés sont exposées par les traits de constantes sous [`constants/traits/thesaurus/`](../../../src/xyz/oihana/schema/constants/traits/thesaurus) — `ThesaurusTermTrait` (`COLOR`, `ICON`), `DeliveryMethodTermTrait` (`CHARGE_TIMING`, `FREE_SHIPPING_THRESHOLD`, `SHIPPING_RATE`, `VAT`), `DeliveryRouteTermTrait` (`ASSIGNED_POS`, `BY_DAY`), `HelpSubjectTermTrait` (`POSITION`), `ConceptTrait` (`BROADER`, `NARROWER`, …, `HIDDEN_LABEL`, `RELATED`, `TOP_CONCEPT_OF`), `SkosNotesTrait`, `ConceptSchemeTrait` (`HAS_TOP_CONCEPT`), `SkosMappingsTrait`, `CollectionTrait` (`MEMBER`, `MEMBER_LIST`) et `ThesaurusSchemeTrait` (`ACTIVE`, `DOMAIN`, `HARVESTED`, `ORDER`, `PATH`, `SYSTEM` — les clés `ACTIVE`/`ORDER` sont partagées avec `ThesaurusDomain`).

Contrairement aux traits `business`, ils **sont** agrégés — via l'agrégateur de domaine [`ThesaurusTrait`](../../../src/xyz/oihana/schema/constants/traits/ThesaurusTrait.php) — dans la classe maîtresse [`Oihana`](../../../src/xyz/oihana/schema/constants/Oihana.php), si bien que chaque clé est atteignable via `Oihana::BROADER`, `Oihana::HAS_TOP_CONCEPT`, etc. (la valeur partagée `COLOR` coïncide avec celle déjà exposée par les traits d'auth).

---

## Pour aller plus loin

- [`org\schema`](../schema-org/README.md) — `DefinedTerm`, `DefinedTermSet`, `Intangible`, `Thing`.
- [Démarrage rapide](../demarrage.md) — installation, hydratation, bases du JSON-LD.
- [Référence SKOS](https://www.w3.org/TR/skos-reference/) — la spécification du W3C.
- [Référence d'API](../../../docs).
