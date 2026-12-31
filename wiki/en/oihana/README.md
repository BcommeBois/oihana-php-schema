# `xyz\oihana\schema` — The Oihana extensions

The `xyz\oihana\schema` namespace is the library's **house layer**: the domain types that do not exist in Schema.org or that specialize it. It builds on the [`org\schema` vocabulary](../schema-org/README.md) — never the other way around — and stamps its documents with the `https://schema.oihana.xyz` context.

> 🇫🇷 Cette page est aussi disponible en [français](../../fr/oihana/README.md).

---

## The guides

| Guide | Namespace | Coverage |
|---|---|---|
| [Appointments](appointments.md) | `…\appointments` | A meeting arranged with a customer and what gets written about it: `CustomerAppointment` (an `Event`), `VisitReport`, `FollowUp`, the `AppointmentStatus` enumeration. |
| [Authentication & RBAC](auth.md) | `…\auth` | OAuth2/OIDC, sessions, keyfiles, users, roles, permissions, Casbin-compatible policies. |
| [Business](business.md) | `…\business` | `BusinessIdentity` (typed account ↔ entity link) and `UserProfile` (provisioning template). |
| [Business documents](business-documents.md) | `…\business\documents` | The quote → purchase order → invoice cycle (and its neighbors): `BusinessDocument`, `Quote`, `PurchaseOrder`, `Invoice`, `CreditNote`, `DebitNote`, `DeliveryNote`, `GoodsReceiptConfirmation`, `Receipt`, `RemittanceAdvice`, `Statement`/`StatementEntry`, the `BusinessDocumentExporter`/`JsonLdExporter` export layer, plus the cross-cutting value objects `TaxDetail`, `Adjustment`, `EcoFeeRule`/`AppliedEcoFee`, `DocumentTotals`, `BusinessDocumentLine`, `PaymentSchedule`/`PaymentInstallment`/`PaymentReminder`, `DeliveryLine`/`ProofOfDelivery`, `GoodsReceiptLine`, `AgingSummary`. |
| [Commercial management](commercial-management.md) | *(business guide)* | The business-level read of the commercial cycle: the quote → order → delivery → invoice → payment → statement flow, what distinguishes each document, the mirror seller/buyer viewpoints, financial tracking. The conceptual companion to the *Business documents* reference. |
| [Texts to read or to accept](legal.md) | `…\legal` | The texts put before the users, their versions, the answers and the reminders: `LegalDocument`, `LegalDocumentVersion`, `LegalAgreement`, `LegalRecipient`, `LegalReminder`, the `LegalDocumentStatus` enumeration. |
| [Media library](medias.md) | `…\medias` | A media library managed as data: `MediaStorage` (where files are kept, the room it keeps free), `MediaCatalogue` (a collection of media with shared rules), `MediaSize` (a named size of the copies), `MediaProperty` (a property of a resource holding media) — with their `writes` / `can` maps; one media class per type of file (`ImageObject`, `PdfObject`…), the folders, the attachments, the shares and the journals. |
| [Business entities](organizations.md) | `…\organizations` | `Company` (French SIRET/APE, address + contact ingestion) and its `Customer`, `Provider`, `Subsidiary`, `Affiliate` flavors. |
| [People](people.md) | `…\people` | `Person` and its typed flavors `Seller`, `CustomerEmployee`, `Employee`, `ProviderEmployee`, `SubsidiaryEmployee`. |
| [Commerce layer](products.md) | `…\products` | `Product` (eligible-quantity tree, conversions, `resolveUnitCode()` hook) and its satellites. |
| [Places](places.md) | `…\places` | Operational locations: `Site`, `Office`, `Warehouse`, `JobSite`. |
| [Shipping](shipping.md) | `…\shipping` | Standing shipping arrangements: `DeliveryRouteAssignment` — which delivery route serves an address, and when. |
| [Statistics](statistics.md) | `…\statistics` | Bodies of already-measured figures: `Statistics` (subject, direction, year, step), `ObservationSeries` (one measure and its run), the ten trading measures, and the `CustomerStatistics` / `ProviderStatistics` families. |
| [Thesaurus (SKOS)](thesaurus.md) | `…\thesaurus` | SKOS concept trees and the registry layer (`ThesaurusScheme`, `ThesaurusDomain`). |
| [Help guides](help.md) | `…\help` | The help guides of an application, their draft and what they said before: `HelpGuide`, `HelpGuideMatch`, `HelpGuideRevision`, `HelpUnansweredSearch`, the `HelpGuideStatus` enumeration. |
| [HTTP](http.md) | `…\http` | Structured request metadata: `UserAgentInfo`. |
| [Cross-cutting types](core.md) | root | `Pagination`, `Log`, `AuditAction`, `InterfaceSettings`, audit enumerations. |

## The mechanisms

| Guide | Coverage |
|---|---|
| [Ingestion](ingestion.md) | The `__set` bridges hydrating a flat row into a nested object (address, contacts, geolocation, additional properties). |
| [Helper functions](helpers.md) | The autoloaded functions: hydrators (typed re-reading of documents) and account pivots. |

---

## See also

- [Schema.org vocabulary](../schema-org/README.md) — the `org\schema` foundation everything builds on.
- [Getting started](../getting-started.md) — installation, hydration, JSON-LD serialization.
