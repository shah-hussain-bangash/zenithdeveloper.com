# Phase 235 — Commercial keyword recovery and safe rendering investigation

**Date:** 2026-12-22 (Dubai)  
**Website:** https://zenithdeveloper.com/

## Search performance diagnosis

Used the authenticated Google Search Console Web search performance report, comparing 23 November–20 December 2026 with 26 October–22 November 2026 (equal 28-day periods). Compared clicks, impressions, average CTR and average position; sorted current-period query impressions, opened the exact commercial query, and inspected its Pages breakdown. Private analytics figures, percentages, screenshots, account identifiers and exports are intentionally excluded from this public report.

- Sitewide search impressions increased, but clicks, CTR and average ranking performance deteriorated.
- The selected broad commercial property-investment query gained impressions yet had no clicks in the later period. Its average position improved but remained outside first-page averages.
- Several relevant pages appeared for the same query, including the luxury buyer guide, general buyer guide, opportunities guide and strategies guide. This is evidence of overlapping search visibility, not conclusive proof that cannibalization caused rank loss.
- Recommended intent separation: the opportunities guide for broad asset categories, buyer guide for shortlisting, strategies guide for cash-flow and exit objectives, and luxury guide for premium-property documentation and service comparisons.

## Public page and rendering inspection

Target: [Dubai Luxury Property Investment for High-Net-Worth Buyers](https://zenithdeveloper.com/millionaires-invest-in-dubai-property/).

Observed before and after the attempted change:
- Existing title: Dubai Luxury Property Investment for High-Net-Worth Buyers.
- Self-referencing canonical URL.
- Existing public metadata focuses on comparing developers, advisers, property managers, fees and due diligence.
- Existing contextual links to the investment overview, strategies guide and acquisition/rental-yield calculators; no duplicate links added.
- The page editor exposed a newer autosave, and its Rank Math preview did not match the live description.
- The active page-specific Phase 79 snippet is the rendering owner for the service comparison section and description. A one-paragraph change was prepared in that snippet while preserving its hooks, page guard, link destinations, canonical, title and metadata.

## Proposed narrowly scoped content improvement

Existing sentence:

> For a specific property, compare written service scopes and quotations side by side.

Proposed replacement:

> For a Dubai luxury property shortlist, request the same written evidence for each unit: comparable recorded sales, floor plan and usable area, itemised purchase costs, annual service charges, handover obligations and the scope of after-sales support. Mark unverified figures as pending instead of treating them as confirmed; compare total cost and service scope before making a decision.

The rest of the paragraph, including existing internal links and contact CTA, is preserved. This enhances the luxury-specific decision checklist without repurposing the page for generic investment queries.

## Implementation QA — blocked

- Baseline source inspected and a surgical replacement matched exactly once.
- Two save attempts through the existing Code Snippets editor were made. Before saving, the editor's source held the exact proposed replacement.
- After each save attempt, the live public page still contained the original sentence. Reloading the snippet editor also returned the original source. Therefore the proposed change was **not verified as persisted or deployed**.
- The original page and self-canonical remained accessible and intact. No new snippet, overlapping filter, URL change, redirect, schema change, or Google indexing request was made.
- Do not report the draft correction as live, or attribute ranking/traffic recovery to it. No improvement percentage can be attributed to this attempt.

## Next steps

1. Investigate the Code Snippets editor save/persistence behavior using the existing admin interface; avoid duplicating production filters or overwriting the newer Elementor autosave.
2. Apply only the proposed exact replacement using a verified supported editor workflow; confirm persistence after reload.
3. Verify the public paragraph occurs once, existing links/canonical remain intact, then test Google's live URL inspection if appropriate.
4. Compare the same query and landing-page cohorts after enough search data accumulates. A single day's changes cannot establish causal ranking gains.

**Status:** Search analysis and public baseline verification complete; implementation blocked by unverified save persistence. The record is a sanitized technical audit and recovery plan, not a claim of SEO improvement.
