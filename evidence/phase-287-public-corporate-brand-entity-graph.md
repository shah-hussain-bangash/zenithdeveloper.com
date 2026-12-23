# Phase 287 — Corporate entity disambiguation and reference evidence

Date: 2026-12-23 (Dubai). Sanitized public implementation evidence.

## Diagnosis
The preceding branded Search Console comparison showed declining branded CTR and clicks, despite increased impressions. Multiple pages appeared for the group query. This is an overlap observation, not proof of causal cannibalization. The homepage represents residential development, the About page introduces the developer and wider group, and /zenith/ is a distinct group-services portfolio. The separate group website https://zenithholding.com/ represents the wider corporate group. No redirect, canonical consolidation or changes to other domains were made.

The existing Rank Math graph contained a stable developer organization identifier, published logo, phone and address. Its homepage WebPage title had not been synchronized with the live title, and its WebSite alternateName was the group name. Group-named social references were bundled with the developer node.

## Public references
- https://zenithholding.com/ — first-party group corporate site, not independent editorial coverage.
- https://www.propertyfinder.ae/en/new-projects/zenith-developers/armas-by-zenith and https://www.propertyfinder.ae/en/new-projects/zenith-developers/manarina — third-party platform project entries under the Zenith Developers name, not independent editorial endorsements or inventory/price/completion certification.
- https://dcca.my.salesforce-sites.com/ActiveConsultantContractor — public contractor directory listing Zenith Smart Contracting L.L.C.; contractor status is not evidence of the developer brand's licence or project completion.
- https://developers.google.com/search/docs/appearance/structured-data/organization — organization markup guidance. Knowledge Panel display is not guaranteed.

## Deployed implementation
[Reversible WordPress snippet](../implementations/phase-287-corporate-brand-entity-graph.php), commit 6fbeb8145e43191c91b94f1147dbe4cdb3761185.

- Preserve https://zenithdeveloper.com/#organization and existing logo/address/telephone/publisher.
- Add alternateName Zenith Developers and a memberOf reference to https://zenithdeveloper.com/zenith/#group; group node points to the group website. Affiliation is first-party content, not a claim of legal ownership.
- Assign first-party footer group-named Facebook and LinkedIn profiles to the group node, retaining developer-named Instagram on the developer node. Profile ownership was not independently authenticated.
- Synchronize homepage WebPage name/description and WebSite alternateName with the residential developer brand.
- Add group CollectionPage and Organization to the group portfolio graph while preserving BreadcrumbList.
- AboutPage about references both entities. Two unique paragraphs and six contextual links verified, separating first-party, project-listing and contractor references. External links use new-tab security attributes.

Three target pages were verified through live website DOM and parsed JSON-LD. The graph hook also applies to other existing developer graph nodes when present; sitewide exhaustive validation was not performed. No new commercial claims, redirects, tracking changes, form submissions, invented citations, or third-party profile edits.

## Google live verification
Homepage fresh live URL test completed with available/indexable status. Google's retrieved HTML showed memberOf, the group ID and group website, and the corrected WebSite alternate name Zenith Developers. About and group portfolio were checked live on the website, not separately re-inspected through Google. Structured data parsing and retrieval do not constitute Rich Results Test certification or proof of Knowledge Panel appearance.

Monitor equivalent branded 28-day windows after recrawl; track landing-page distribution, CTR and legitimate organic leads. Further opportunity: independently authored trade/real estate editorial coverage and consistent verified corporate profiles. No private analytics rows, credentials, customer records or account screenshots included. No independent editorial backlink acquisition or guaranteed ranking/AI citation claim.
