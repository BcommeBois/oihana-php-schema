# `xyz\oihana\schema\thesaurus` — Oihana thesaurus (SKOS)

The `xyz\oihana\schema\thesaurus` namespace models **classification schemes and concept trees** — thesauri, taxonomies, controlled vocabularies. It layers the W3C **SKOS** vocabulary (`broader`/`narrower`, concept schemes, mapping relations) on top of the Schema.org `DefinedTerm`, which Schema.org itself equates with `skos:Concept`.

> 🇫🇷 Cette page existe aussi en [français](../../fr/oihana/thesaurus.md).

---

## When to use it

Reach for these classes when a plain `DefinedTerm` is not enough — when your terms form a **parent/child hierarchy** (e.g. a product-category tree) or need cross-vocabulary alignment:

- a *ThesaurusTerm* for a **flat** term enriched with a house `color` hint and an `icon`,
- a *DeliveryMethodTerm* for a flat term that also **prices carriage** — the shipping arrangement an order is fulfilled under, and what it costs,
- a *DeliveryRouteTerm* for the recurring **circuit** an own-fleet vehicle runs — the days it is on the road, the warehouse it leaves from (the addresses it serves are carried the other way round, see [`shipping`](shipping.md)),
- a *HelpSubjectTerm* for the **subject** of a help guide — a flat term with its place among the others (see [`help`](help.md)),
- a *Concept* when terms relate to one another — `broader` (parent), `narrower` (children) and their transitive closures, plus associative (`related`) and cross-scheme mapping links,
- a *ProductCategoryTerm* when a concept is **both** hierarchical and colored (the product-category case),
- a *ProductPriceCategoryTerm* for the same shape, but dedicated to **price categories** (a tariff family used to scope pricing rules and conditions) — kept distinct from a catalog category so a term's `@type` stays meaningful,
- a *ConceptScheme* to hold a vocabulary and expose its root concepts (`hasTopConcept`),
- a *Collection* (or *OrderedCollection*) to gather concepts **outside** the hierarchy — a labelled, optionally ordered group such as "featured grape varieties",
- a *ThesaurusScheme* when a vocabulary must be **managed in a registry** — the concept scheme plus its administrative metadata (visibility, display, routing) and provenance flags,
- a *ThesaurusDomain* to group the registry's schemes under top-level, flat shelves (products, providers, shipping…).

Why SKOS rather than a home-grown `parent`/`children` pair? Because Schema.org is light on relations, while SKOS is the standard built exactly for thesauri — and anchoring on `DefinedTerm` (rather than re-rooting under `Thing`) keeps the Schema.org bridge: `name`, `termCode`, `inDefinedTermSet`, the ArangoDB metadata and the JSON-LD serialization all come for free.

Every entity exposes the `@context = 'https://schema.oihana.xyz'` distinguisher in the JSON-LD output.

---

## Traversal-only relations

The SKOS relations (`broader`, `narrower`, `related`, the `*Match` mappings, `topConceptOf`, `hasTopConcept`, `member`, `memberList`) are **traversal-only**: they are never persisted and never harvested — they are populated only on selected API responses (e.g. `/{key}/children`, `/descendants`, `/ancestors`).

Each relation is a **resolved reference**: it accepts a hydrated object, a scalar reference (a bare `_key`), **or** a raw associative `array` (an AQL-projected document, rebuildable via `new Concept($array)`). Plural relations are hydrated element by element through `#[HydrateWith(Concept::class)]` — but only on the reflection-based hydration path, not the lightweight constructor (which copies values verbatim). Collection `member`/`memberList` go one step further with `#[HydrateWith(Concept::class, Collection::class)]`: each entry is dispatched **polymorphically** on its `@type` discriminator (falling back to `Concept`).

---

## Quick example

```php
use xyz\oihana\schema\thesaurus\Concept;

$term = new Concept
([
    'name'            => 'Red wine' ,
    'termCode'        => 'RED' ,
    Concept::BROADER  => 'categories/100' ,            // a bare _key reference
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
    'name'                       => 'Red wine' ,
    'termCode'                   => 'RED' ,
    ProductCategoryTerm::COLOR   => '#7B1E3A' ,        // UI hint, from HasColor
    ProductCategoryTerm::BROADER => 'categories/100' , // SKOS parent, from Concept
]);
```

```php
use xyz\oihana\schema\thesaurus\ConceptScheme;

$scheme = new ConceptScheme
([
    'name'                         => 'Product categories' ,
    ConceptScheme::HAS_TOP_CONCEPT =>
    [
        [ 'name' => 'Wines' ,   'termCode' => 'WINE' ] ,
        [ 'name' => 'Spirits' , 'termCode' => 'SPIRIT' ] ,
    ],
]);
```

```php
use xyz\oihana\schema\thesaurus\Collection;

$collection = new Collection
([
    'name'             => 'Featured grape varieties' ,
    Collection::MEMBER =>
    [
        [ '@type' => 'Concept'    , 'name' => 'Merlot' ] ,         // hydrates as Concept
        [ '@type' => 'Collection' , 'name' => 'Sparkling whites' ] , // hydrates as Collection
    ],
]);
```

```php
use xyz\oihana\schema\thesaurus\ThesaurusScheme;

$scheme = new ThesaurusScheme
([
    'name'                     => 'Product categories' ,
    ThesaurusScheme::ACTIVE    => true ,
    ThesaurusScheme::COLOR     => '#22C55E' ,
    ThesaurusScheme::DOMAIN    => 'products' ,                        // a bare domain key
    ThesaurusScheme::HARVESTED => true ,                              // term core is read-only
    ThesaurusScheme::PATH      => '/thesaurus/products/categories' ,
    ThesaurusScheme::SYSTEM    => true ,                              // not deletable via an API
    ThesaurusScheme::TERM_TYPE => 'https://schema.oihana.xyz/ProductCategoryTerm' , // the type of its terms
    ThesaurusScheme::WRITES    =>                                     // what a write honors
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

## The registry layer

On top of the SKOS core, the namespace models the **registry** view of a vocabulary catalog — four layers: *registry → domains → schemes → concepts (→ links)*.

- A **`ThesaurusScheme`** is a thesaurus taken as a whole, as it appears in a registry: the `ConceptScheme` plus the manageable metadata — `active` (an inactive scheme is hidden, not deleted), `color`/`order` (display), `domain` (filing), `path` (the relative route path) — and the provenance flags: on a `harvested` scheme the term core (`id`/`name`) is fed by an external source and read-only, only the house overlays are editable; on a `system` scheme the technical skeleton is defined in code, so it cannot be deleted through an API.
- The **`writes`** map states the write surface of the family: per HTTP verb, then per field. It answers *what the resource accepts* — not *who* may write, which stays the business of permissions. An empty map reads as read-only, and a missing verb key means the verb is not exposed at all. **Every field describes itself**, so a consumer draws its form without knowing the family beforehand: `type` (what it holds — `string`, `i18n`, `bool`, `media`… — hence the widget, and on an `i18n` field the ability to clear one language alone), `required` (present only when the field may not be omitted), `erasable` (present only when an explicit `null` takes the value back — never on a creation, since clearing supposes something is already there), `default` (what the server poses when the caller stays silent) and, on a `media` field only, `property` (the key of the [property](medias.md) whose rule the media must meet, `categories.icon` for example). An absent key is an answer. 🚨 The validation constraints are **deliberately absent**: whoever serves the scheme validates and answers per field, and carrying the constraints here too would open a second source of truth free to drift. The whole map is derived from the family's own declarations by the registry maintainer, never written by hand.
- The **`termType`** property gives the type of the terms the family holds, as a full URI — `https://schema.oihana.xyz/ProductCategoryTerm`, `https://schema.org/DefinedTerm`. A registry answers what vocabularies exist before anything is read from them; without it, a consumer has to fetch a family's terms just to learn what it will be handed. The full URI rather than the bare name, because the families do not share one vocabulary. ⚠️ It types the **members**, never the set: `additionalType` would be the wrong slot, that property adding a type to *the item carrying it*.
- A **`ThesaurusDomain`** is a pure filing shelf: it groups schemes but is **not** a set of terms (it extends `Intangible`, not `DefinedTermSet`). The domain↔scheme link is carried by `ThesaurusScheme::$domain` — a bare key, an AQL-projected array or a hydrated object (`#[HydrateWith(ThesaurusDomain::class)]`, reflection path only) — and domains are **flat by design**: they do not nest.

---

## Class catalog

| Class                 | Extends          | Purpose                                                                                                                  |
|-----------------------|------------------|--------------------------------------------------------------------------------------------------------------------------|
| `ThesaurusTerm`       | `DefinedTerm`    | A **flat** thesaurus term enriched with a house `color` (`#RRGGBB`) and an `icon` — for vocabularies with no hierarchy. |
| `DeliveryMethodTerm`  | `ThesaurusTerm`  | A flat term that also prices carriage — `shippingRate`, `freeShippingThreshold` (`null` reads as *never free*), `chargeTiming` and `vat`. Amounts stay plain scalars so a term hydrates straight from a flat row. |
| `DeliveryRouteTerm`   | `ThesaurusTerm`  | The recurring **circuit** an own-fleet vehicle runs — `byDay` (the days it is on the road, `DayOfWeek` values ; an empty list means *not yet scheduled*) and `assignedPOS` (the warehouse it departs from). Orthogonal to the method : a dozen routes may share the single "own fleet" mode, and a route carries no charge. |
| `HelpSubjectTerm`     | `ThesaurusTerm`  | The **subject** the [help guides](help.md) are sorted under — `position`, its place among the others: its author chooses the order, which does not change with the language. |
| `Concept`             | `DefinedTerm`    | A **SKOS concept** carrying the hierarchical (`broader`/`narrower` + transitive), associative (`related`) and cross-scheme mapping (`*Match`) relations, the `hiddenLabel` and the documentation notes. |
| `ProductCategoryTerm` | `Concept`        | A concept that is **both** hierarchical and colored (`use HasColor`, `use HasIcon`) — the product-category family. Flat families stay on `ThesaurusTerm`. |
| `ProductPriceCategoryTerm` | `Concept`   | Same shape as `ProductCategoryTerm`, but for **price categories** (tariff families scoping pricing rules/conditions). A distinct class so `@type` stays meaningful: a price category never advertises itself as a catalog category. |
| `ConceptScheme`       | `DefinedTermSet` | A **SKOS concept scheme** (a vocabulary), exposing its root concepts via `hasTopConcept`. Concept membership stays on the inherited `inDefinedTermSet` (`skos:inScheme`). |
| `Collection`          | `Intangible`     | A **SKOS collection** — a labelled, **non-hierarchical** grouping of concepts (`member`). Members are polymorphic: concepts and/or nested collections. |
| `OrderedCollection`   | `Collection`     | A `Collection` whose members carry a meaningful order (`memberList`).                                                     |
| `ThesaurusScheme`     | `ConceptScheme`  | A thesaurus **as registered in a registry** — the manageable metadata (`active`, `color`, `icon`, `order`, `domain`, `path`), the provenance flags (`harvested`, `system`), the type of its terms (`termType`) and the write surface (`writes`, per verb then per field). |
| `ThesaurusDomain`     | `Intangible`     | A **registry domain** — the top-level, flat grouping of schemes. The link is carried by `ThesaurusScheme::$domain`, not by the domain. |

### SKOS coverage at a glance

| SKOS feature              | Where                                                        |
|---------------------------|-------------------------------------------------------------|
| `skos:Concept`            | `Concept` (← `DefinedTerm`)                                  |
| `skos:ConceptScheme`      | `ConceptScheme` (← `DefinedTermSet`)                         |
| Hierarchy                 | `broader`, `narrower`, `broaderTransitive`, `narrowerTransitive` |
| Associative relation      | `related`                                                   |
| Scheme entry points       | `hasTopConcept`, `topConceptOf` (`inScheme` = `inDefinedTermSet`) |
| Labels                    | `name` (prefLabel), `alternateName` (altLabel), `hiddenLabel` |
| Documentation notes       | `changeNote`, `editorialNote`, `example`, `historyNote`, `note`, `scopeNote` |
| Cross-scheme mappings     | `exactMatch`, `closeMatch`, `broadMatch`, `narrowMatch`, `relatedMatch` |
| Collections               | `Collection`, `OrderedCollection` (`member`, `memberList`)  |

`skos:definition` is deliberately mapped to the inherited `description`, not duplicated. **SKOS-XL** (reified labels) and the abstract super-properties (`skos:semanticRelation`, `skos:mappingRelation`) are intentionally out of scope.

For exhaustive property lists, browse the source under [`src/xyz/oihana/schema/thesaurus/`](../../../src/xyz/oihana/schema/thesaurus) or the [API reference](../../../docs).

---

## Property traits

Each class pairs a **property-bearing trait** with its **constant trait**, so a concept can compose exactly the capabilities it needs:

| Property trait                                                                                      | Carries                                                            |
|-----------------------------------------------------------------------------------------------------|-------------------------------------------------------------------|
| [`HasColor`](../../../src/xyz/oihana/schema/traits/HasColor.php)                                        | `color` (shared by `ThesaurusTerm`, `ProductCategoryTerm`, `ProductPriceCategoryTerm`, `ThesaurusDomain` and `ThesaurusScheme` — and, outside the thesaurus, by [`ProductType`, `Certification`, `PriceSegmentation` and `TaxRate`](products.md), by [`MediaFolder`](medias.md), by [`LegalDocument`](legal.md) and by [`HelpGuide`](help.md)) |
| [`HasIcon`](../../../src/xyz/oihana/schema/traits/HasIcon.php)                                          | `icon` — an image of a media library ([`ImageObject`](medias.md)), shared by these same classes, [those of the products](products.md) included, and by [`Role`, `Policy`](auth.md), [`UserProfile`](business.md), [`MediaCatalogue`](medias.md), [`LegalDocument`](legal.md) and [`HelpGuide`](help.md) — a folder has none. `null` : no icon |
| [`HasSkosRelations`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosRelations.php)              | `broader`, `narrower`, the transitive forms, `related`            |
| [`HasSkosNotes`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosNotes.php)                      | the six SKOS documentation notes                                  |
| [`HasSkosMappings`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosMappings.php)                | the five cross-scheme `*Match` relations                          |
| [`HasSkosMembers`](../../../src/xyz/oihana/schema/thesaurus/traits/HasSkosMembers.php)                  | `member` — the polymorphic collection membership                  |

---

## Related constants

Property keys are exposed by the constant traits under [`constants/traits/thesaurus/`](../../../src/xyz/oihana/schema/constants/traits/thesaurus) — `ThesaurusTermTrait` (`COLOR`, `ICON`), `DeliveryMethodTermTrait` (`CHARGE_TIMING`, `FREE_SHIPPING_THRESHOLD`, `SHIPPING_RATE`, `VAT`), `DeliveryRouteTermTrait` (`ASSIGNED_POS`, `BY_DAY`), `HelpSubjectTermTrait` (`POSITION`), `ConceptTrait` (`BROADER`, `NARROWER`, …, `HIDDEN_LABEL`, `RELATED`, `TOP_CONCEPT_OF`), `SkosNotesTrait`, `ConceptSchemeTrait` (`HAS_TOP_CONCEPT`), `SkosMappingsTrait`, `CollectionTrait` (`MEMBER`, `MEMBER_LIST`) and `ThesaurusSchemeTrait` (`ACTIVE`, `DOMAIN`, `HARVESTED`, `ORDER`, `PATH`, `SYSTEM` — the `ACTIVE`/`ORDER` keys are shared with `ThesaurusDomain`).

Unlike the `business` traits, these **are** aggregated — through the [`ThesaurusTrait`](../../../src/xyz/oihana/schema/constants/traits/ThesaurusTrait.php) domain aggregator — into the master [`Oihana`](../../../src/xyz/oihana/schema/constants/Oihana.php) class, so every key is reachable as `Oihana::BROADER`, `Oihana::HAS_TOP_CONCEPT`, etc. (the shared `COLOR` value matches the one already exposed by the auth traits).

---

## Related reading

- [`org\schema`](../schema-org/README.md) — `DefinedTerm`, `DefinedTermSet`, `Intangible`, `Thing`.
- [Getting started](../getting-started.md) — installation, hydration, JSON-LD basics.
- [SKOS Reference](https://www.w3.org/TR/skos-reference/) — the W3C specification.
- [API reference](../../../docs).
