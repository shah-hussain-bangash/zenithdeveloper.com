# Phase 210 — Commercial keyword and CTR recovery

**Date:** 22 December 2026, Dubai. **Property:** https://zenithdeveloper.com/  
**Status:** targeted live internal-link improvement verified; ranking, CTR and Google crawl outcomes pending.

## Search Console baseline

Web search, site-wide, unfiltered comparison of last 28 days vs previous 28 days, viewed 22 December. UI labels used; precise calendar boundaries not independently verified. All values are pre-deployment, not causal uplift.

| Metric | Previous 28 days | Last 28 days | Change |
|---|---:|---:|---:|
| Clicks | 342 | 223 | -34.8% |
| Impressions | 30,938 | 43,973 | +42.1% |
| Average CTR (rounded UI) | 1.1% | 0.5% | -0.6 percentage points |
| Average position | 20.2 | 25.5 | 5.3 positions worse |

Actual click/impression ratios are approximately 1.105% and 0.507%. Greater visibility alone did not translate into clicks; averages are influenced by query mix and do not prove a single cause.

Selected site-wide declining query examples (previous → current):

| Query | Impressions | Clicks | Position |
|---|---:|---:|---:|
| best property investment in dubai | 412 → 634 | 3 → 0 | 22.7 → 23.5 |
| best real estate investment in dubai | 331 → 387 | 4 → 0 | 21.3 → 25.5 |
| top developers in dubai | 203 → 306 | 2 → 0 | 17.5 → 19.2 |

The investment and developer-directory guides have recently received targeted interventions, so chose an additional commercial-intent page with near-page-one visibility rather than repeatedly editing those pages before recrawl.

## Target: [Dubai commercial property developer guide](https://zenithdeveloper.com/dubai-commercial-property-developers/)

| Metric | Previous 28 days | Last 28 days | Change |
|---|---:|---:|---:|
| Clicks | 5 | 0 | -100% |
| Impressions | 630 | 1,183 | +87.8% |
| Average CTR (rounded) | 0.8% | 0% | -0.8 percentage points |
| Average position | 11.4 | 15.4 | 4.0 positions worse |

Page-filtered queries, previous → current (all zero clicks in both periods):

| Query | Impressions | Average position |
|---|---:|---:|
| commercial real estate investors in uae | 26 → 68 | 10.3 → 16.7 |
| commercial real estate development | 29 → 63 | 2.9 → 4.6 |
| commercial property developers | 33 → 50 | 12.0 → 12.2 |
| commercial developer in dubai | 19 → 42 | 12.9 → 23.4 |
| commercial property investment dubai | 19 → 41 | 13.2 → 19.1 |

The guide already addresses commercial formats, project due diligence, costs and example operating yields. Live inspection found no calculator anchors in the guide. The current title is relevant to commercial real estate development, and the guide's H1 and description address developer comparison; replacement was not necessary without stronger evidence.

## Production implementation

Added a contextual paragraph after the existing operating-yield example, with two same-tab internal links and explicit caveats about using commercial-specific inputs and verifying applicable charges. Preserved the existing illustration, heading hierarchy, title, meta description, canonical and robots directives. Used a narrowly scoped Elementor render filter, page ID 9062 and text-editor widget 4b95868, with duplicate guards. WordPress Code Snippets ID 95, active and saved.

An attempted Rank Math description override did not alter the rendered metadata; it was removed from the saved snippet. Reloaded editor and confirmed the final active code contains only the Elementor filter. No claim of a successful metadata update.

[Deployed reversible PHP implementation](../implementation/phase-210-commercial-guide-calculator-links.php). Rollback: deactivate only this Phase 210 snippet; do not deactivate other SEO changes.

## Verification after deployment

| Check | Result |
|---|---|
| New paragraph count | 1 |
| Contextual anchors | 2 |
| Purchase-cost destination | https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/ |
| Rental-yield destination | https://zenithdeveloper.com/dubai-property-rental-yield-calculator/ |
| Target attribute | absent (normal same-tab navigation) |
| Title | Commercial Real Estate Development in Dubai \| Developer Guide |
| Meta description | Compare Dubai commercial property developers and investment projects across offices, retail, warehouses and mixed-use assets. Check delivery, costs and risks. |
| H1 | Dubai Commercial Property Developers and Investment Guide |
| Canonical | https://zenithdeveloper.com/dubai-commercial-property-developers/ |
| Robots | index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large |

Connected Chrome authenticated frontend reload showed both anchors in the new paragraph once. Public web retrieval confirmed both destination calculator pages and their editable input/formula content; no fresh calculator interaction test was run. Anonymous-cache and Google live inspection of the revised source page have not yet been verified. No recrawl request was made this phase.

## Measurement and next steps

Google live-test the page, verify both contextual anchors in fetched HTML, and request indexing only if warranted. Recheck after Google recrawl and compare page-specific clicks, impressions, CTR, position, and commercial keyword cohort using equal time windows. Monitor qualified GA4 traffic/leads independently. No ranking uplift, CTR recovery, traffic or leads attributable to this change are claimed. No private account details or personal identifiers are published.
