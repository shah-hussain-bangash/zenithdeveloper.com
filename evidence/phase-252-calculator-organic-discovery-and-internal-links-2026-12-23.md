# Phase 252 — Calculator organic discovery and contextual linking

Date: 2026-12-23 (Dubai). Scope: zenithdeveloper.com.

## Search Console and on-page findings

- Compared the latest 28-day and preceding 28-day Search Console performance windows, using exact page filters independently for the rental yield and purchase cost calculators.
- Neither calculator had recorded search exposure in either window. No meaningful page-level CTR, ranking, or query opportunity could be inferred. Recent publication makes early discovery monitoring more appropriate than a metadata rewrite.
- Phase 251 recorded index coverage for both calculators. This phase verified each calculator rendered distinct metadata, self-referencing canonical, index/follow instructions, distinct headings and a contextual link to the other calculator.
- The safe-property-investment-in-dubai-uae guide initially had no calculator links outside admin navigation. The risk guide at what-risks-are-involved-in-real-estate-investments had calculator links in hidden navigation, not visible contextual content. These are separate pages.

## Implemented change

- Activated an independent WordPress Code Snippets PHP snippet scoped to page ID 10814 (safe-property-investment-in-dubai-uae).
- Added two contextual links after the existing full-cost-of-ownership sentence, preserving its wording and existing investment overview and strategies links.
- Targets:
  - https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/
  - https://zenithdeveloper.com/dubai-property-rental-yield-calculator/
- The implementation uses exact single-match and marker guards; it is reversible by deactivating only the Phase 252 snippet. Source: [versioned implementation](../implementation/phase-252-risk-guide-calculator-links.php), commit 8816d12af107e606f16194f922effd360c0e934d.

## Verification

| Check | Observed result |
|---|---|
| WordPress snippet activation | Confirmed by editor activation state |
| Before: calculator links outside admin navigation on safe guide | None |
| After: rendered calculator links | Two, both visible in an existing paragraph |
| Marker count | One |
| Source canonical | https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/ |
| Source robots | index, follow; preview directives retained |
| Source title | Property Investment in Dubai \| Risk & Safety Guide |
| Destination pages | Both previously opened and audited during this phase |
| Verification surface | Reloaded signed-in WordPress frontend DOM |
| Anonymous cache and Google live render | Not independently verified this phase |

## Follow-up and measurement

Verify the updated guide in Google live URL inspection, check the anonymous/cached frontend, and request recrawl if appropriate and quota permits. No additional indexing request was submitted in this phase. Monitor exact calculator landing-page impressions, queries and clicks over comparable windows, plus engagement and genuine leads. New contextual links are verified, but incremental rankings, clicks, and conversions are not yet established.

Private raw GA4/Search Console metrics, screenshots, account identifiers, and private correspondence are intentionally excluded from this public evidence. No lead test or conversion claims were made.
