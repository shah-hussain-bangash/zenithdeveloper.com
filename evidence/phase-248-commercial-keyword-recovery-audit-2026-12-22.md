# Phase 248 — Commercial keyword recovery and search-intent audit

Date: 22 December 2026 (Dubai).

## Method

Reviewed the live Search Console Web search performance comparison (last 28 days vs previous 28 days); sorted query rows by current impressions. Inspected exact-query landing-page reports for the buyer-intent query "best real estate investment in dubai" and broad query "dubai property investment". Compared rendered article content, titles, descriptions, headings, canonical URLs, robots directives, article update dates and relevant contextual links. This public record deliberately omits private Search Console values, identifiers and screenshots.

## Verified findings

- Overall impressions increased while clicks and click-through rate declined; average position worsened. Impressions are visibility, not visits or conversions.
- Several high-impression investment phrases had no clicks in the current comparison. The buyer-intent query lost clicks, had higher impressions and a worse average position. The individual-property buyer guide was the leading displayed landing page by impressions for that exact query.
- Broad property-investment searches appeared across several guides, including the luxury, buyer and investment-opportunities guides. Page-level impressions can overlap and should not be added to compute query-level shares. Shared query visibility alone does not prove cannibalization.
- Observed comparison chart accessibility text included an invalid date range, so no exact calendar endpoints were inferred; conclusions use the explicitly labelled 28-day comparison cards and table only.

## Rendered SEO verification

| Public landing page | Observed title | Content role | Last content update shown |
| --- | --- | --- | --- |
| [Buyer comparison](https://zenithdeveloper.com/best-dubai-property-for-investors-uae/) | Best Property Investment in Dubai \| Compare Areas & Costs | Compare individual units; illustrative cost/rent table, shortlist checklist, ready/off-plan checks and both contextual cost/yield calculator links | 18 Dec 2026 |
| [Luxury investment](https://zenithdeveloper.com/millionaires-invest-in-dubai-property/) | Dubai Luxury Property Investment for High-Net-Worth Buyers | Specialized luxury services and due diligence; contextual property buyer guide link | 18 Dec 2026 |
| [Investment opportunities](https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/) | Dubai Property Investment: Opportunities, Costs & Risks | Compare residential, commercial, off-plan and development partnership structures; contextual links to buyer guide | 21 Dec 2026 |

All three documents displayed relevant descriptions, one page-specific H1, a self-referencing canonical and `index, follow` robots directives. These are rendered-page signals, not proof of Google indexing or ranking.

## Decision and next measurement

Preserved the recently optimized pages rather than stacking speculative rewrites or applying redirects/canonical consolidation. No new WordPress change, recrawl request, or ranking recovery claim was made in this phase. The distinct commercial roles and internal paths already address the identified overlap; do not merge them solely because of shared search terms.

- Keep individual-unit comparison, luxury-specific due diligence and cross-structure opportunities as distinct intents.
- Recheck Google-selected canonicals and last crawls where appropriate, then compare a complete post-change window with a comparable preceding window, using exact queries and landing pages.
- Monitor clicks, impressions, CTR and average position, and independently verify lead delivery. Prioritize title/description or content revisions only if persistent losses and fresh page-level evidence justify them.

**Disposition:** Recovery diagnosis and three-page live verification complete. Search ranking recovery and lead conversion remain unproven.
