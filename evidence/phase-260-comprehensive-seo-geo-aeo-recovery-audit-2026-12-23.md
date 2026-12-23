# Phase 260 — comprehensive SEO, GEO, AEO and organic recovery audit

Date: 2026-12-23 (Dubai). Scope: zenithdeveloper.com.

## Public technical evidence

- Public unauthenticated GET: homepage, investment opportunities, best-property-for-investors, millionaires-invest-in-Dubai-property and safe-property-investment guide each returned HTTP 200, one H1, one self-referencing canonical, an index/follow robots meta directive and a nonempty meta description.
- Commercial developers and top-20-property-developers initially returned HTTP 503 in a small concurrent audit batch. Sequential retry with a browser-like user-agent returned HTTP 200 for both. This is a transient observation, not proof of a persistent outage or its cause. Monitor hosting/cache/WAF response logs and repeat controlled availability checks before changing production configuration.
- robots.txt returned HTTP 200, disallows /wp-admin/, allows /wp-admin/admin-ajax.php and links to the sitemap index. Sitemap index returned HTTP 200 and lists post and page sitemaps. Search Console reported successful processing.
- Legacy /projects/marble-arch-tower/ resolved in the browser to /residential-and-commercial-projects-in-dubai/#zr-portfolio, with the matching Marble Arch Tower heading. Independent HTTP regression check also passed. Existing Rank Math rules include project and legacy-home routing. Do not duplicate or blanket-redirect obsolete assets.
- The investor guide has a direct answer, hypothetical comparison table, caveated operating-income example, ready versus off-plan discussion, buyer due diligence and contextual links to both purchase cost and rental yield calculators. Retain the recent content rather than stacking overlapping snippets.

## Restricted-console findings, sanitized

- Web-search impressions increased but clicks, CTR and average ranking position deteriorated in the recent equal-period comparison. Prioritize actual qualified clicks and organic conversions, not impressions alone.
- Generative AI feature report is available. Multiple investor-focused landing pages receive AI impressions with little or no click-through. Monitor web and AI reports separately, without adding overlapping counts.
- Indexing report contains a mixture of legacy project paths, scripts/assets, intentional exclusions and crawled-but-not-indexed pages. One reported project 404 is already resolved; the report predates that correction. Review exclusions individually; do not validate an entire category on the strength of one sample.
- CrUX field data insufficient for both device types; no CWV pass/fail asserted. Collect separate mobile and desktop lab results.
- External link profile is heavily concentrated on the homepage. Independent editorial backlinks to useful, relevant deep landing pages are a priority. Reported link count does not establish quality.
- Raw private Search Console and analytics totals, visitor details, screenshots, credentials, identifiers and session URLs intentionally omitted from the public repository.

## Implementation and validation

Added [public regression checker](../implementation/phase-260-public-seo-regression.py), a standard-library Python utility with no credentials, write operations or analytics export.

- Four local fixture tests passed.
- Seven live public-page checks passed: guide canonical, no noindex, presence of H1, both contextual calculator anchors, legacy destination and matching portfolio content.
- No new production WordPress change was made: tested investor content and project routing are already present; the transient 503 responses recovered. No broad cache, redirect, security or indexing change was justified by this evidence.
- No new recrawl submission. The previous phase documented same-day request quota exhaustion. No bulk validation requested because the full 404 set was not resolved.

## Prioritized recovery backlog

1. P0: independently monitor intermittent 503s; correlate server and caching logs with requests and review only verified incidents.
2. P0: identify high-impression lost-click queries and their exact landing pages; compare like periods by device and country.
3. P1: individually inspect commercial crawled-not-indexed URLs; check HTTP status, canonical, content uniqueness and internal links before requesting indexing.
4. P1: retain Phase 257–259 content and measure post-change crawl and performance after an adequate observation interval.
5. P1: strengthen deep-page editorial citations and earned independent referring domains; no mass link exchange or paid link scheme.
6. P1: segment GA4 organic sessions, engaged sessions and qualified enquiry key events; separate internal/test traffic and confirm attribution before claiming lead growth.
7. P2: verify structured data and mobile/desktop lab performance; field data absent is not a fail.
8. P2: maintain public regression tests whenever changes are deployed; compare same-period web/AI clicks, CTR, rankings and qualified conversions.

Limitations: this is a targeted audit, not an exhaustive crawl, not a full backlink-quality review and not a complete GA4 conversion audit. No rank gain, AI citation gain or lead uplift is claimed. HTTP status observations are time-specific; PHP/snippet inventory, cache settings, server logs and field CWV are not comprehensively tested.
