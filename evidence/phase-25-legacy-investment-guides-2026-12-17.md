# Phase 25 — Legacy investment guides and sitemap verification

**Date:** 2026-12-17 (Dubai) · **Website:** https://zenithdeveloper.com/ · **Status:** 14 targeted text sections implemented and browser-verified.

## Scope and evidence

| Existing URL | Intent | Before | After |
|---|---|---|---|
| [Risk guide](https://zenithdeveloper.com/what-risks-are-involved-in-real-estate-investments/) | Development and counterparty risks | Two H1s; generic descriptions and unsupported broad assertions | Seven text sections, six practical risk checks, one H1 |
| [UAE investment guide](https://zenithdeveloper.com/how-to-invest-in-real-estate-in-uae/) | Buyer vs development participation decision | Two H1s, promotional content, unverified minimum, historical profit claims and market prices | Seven sections, written terms and cost/return scenarios, one H1 aligned with search intent |

- 14 verified rewritten widget sections, 9 internal link placements, 2 official DLD source placements (not acquired backlinks).
- Both original self-canonical URLs and index/follow directives preserved; no redirects or deletions. Five form elements per page at each sampled width; no forms submitted.
- Desktop 1440px document width 1425px; mobile 390px document width 375px; all 14 replacements visible at both widths. Signed-in browser DOM checks only, not signed-out, Lighthouse or Google crawl tests.
- Hypothetical budget test: AED 10 million plus AED 1 million cost overrun equals AED 11 million; no market forecast or guaranteed outcomes.
- Legacy graphics and tables retained, explicitly qualified in the investment buyer guide. Their figures and terms require separate written verification before reuse in current marketing. The risk guide's original adjacent graphic is also unchanged.

![Actual live risk-guide paragraph](screenshots/phase-25-investment-risk-guide-2026-12-17.png)

## Google Search Console evidence

The submitted /sitemap_index.xml shows **Success**, submitted and last read 17 December 2026, 96 discovered pages, zero discovered videos. This is the property report, not proof of 96 indexed URLs or ranking gains. No new recrawl or individual URL inspection was requested. The page sitemap separately contained 83 loc entries as observed in the browser. Search query/page-level performance was not reviewed in this phase; keyword overlap remains a content-based assessment, not proven query cannibalization.

![Sanitized Search Console table crop](screenshots/phase-25-gsc-sitemap-success-2026-12-17.png)

## Implementation and rollback

WordPress Code Snippets ID 9, **Zenith SEO - legacy investment and risk guides**, activated and subsequently updated for the final guarded widget. Exact page and widget IDs and original paragraph guards; CTA H1 changed to H2 only on target pages. No new plugin or changes to hosting/cache settings. Deactivate only this snippet to rollback. [PHP implementation](../implementation/phase-25-legacy-investment-guides.php) · [Responsive evidence JSON](phase-25-responsive-verification-2026-12-17.json).

## Sources and remaining priorities

Official [DLD project status enquiry](https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing). Review historic graphics, query-level performance and remaining overlapping landing pages; verify signed-out render and Google indexing before consolidation. Neither rankings nor conversion gains are claimed.
