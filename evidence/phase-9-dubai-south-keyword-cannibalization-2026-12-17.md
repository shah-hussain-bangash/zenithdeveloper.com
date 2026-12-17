# Phase 9 — Dubai South keyword overlap and URL decision audit

**Website:** https://zenithdeveloper.com/
**Date:** 17 December 2026 (Dubai)
**Source:** authenticated Google Search Console Web performance and Links reports, fresh public browser DOM on seven requested pages. No credentials or account-identifying screenshots published.

## Three-month page performance and links

Page performance date range 15 Sep–14 Dec 2026; property total 968 clicks, 98,155 impressions, 1% CTR and average position 20.6. Overview separately showed 109 indexed and 117 not indexed. All seven URLs opened at their expected paths, declared self-canonicals and index/follow. HTTP response headers and individual Google-selected canonical/index status were not inspected.

| Path | Clicks | Impressions | CTR | Position | Internal links reported | External links reported | Visible text length (chars, including shared template) |
|---|---:|---:|---:|---:|---|---|---:|
| /dubai-south-property-developers/ | 20 | 1365 | 1.5% | 15.2 | 95 | Not listed | 26390 |
| /best-dubai-south-property-developers/ | 0 | 550 | 0% | 21.5 | 96 | Not listed | 23295 |
| /investment-properties-in-dubai-south/ | 3 | 1580 | 0.2% | 16.1 | 94 | Not listed | 14962 |
| /high-roi-projects-in-dubai-south/ | 0 | 432 | 0% | 16.6 | Not listed | Not listed | 17586 |
| /high-roi-property-projects-in-dubai-south/ | 3 | 476 | 0.6% | 22.7 | Not listed | Not listed | 17363 |
| /top-investment-projects-in-dubai-south/ | 0 | 141 | 0% | 51.7 | Not listed | Not listed | 1090 |
| /top-investment-projects-in-dubai/ | 3 | 1784 | 0.2% | 38.0 | 96 | 1 from 1 site | 18875 |

Sum of page-level metrics: 29 clicks and 6,328 impressions (not deduplicated searches). Full observed Links tables contained 23 external target rows and 56 internal target rows; “not listed” does not prove zero links. GSC overview reported 1,682 external and 5,110 internal links sitewide.

## Search-query overlap (16 Sep–15 Dec 2026, page-filtered reports)

Each exact page filter was inspected; examples are visible top query rows. Page totals and query date windows differ by one day, so do not merge these as one matched-period dataset.

| Shared query | First URL and impressions | Second URL and impressions |
|---|---|---|
| dubai south properties developer | developer guide 88 | best developer guide 55 |
| dubai south developers | developer guide 66 | best developer guide 29 |
| best property developers in dubai south | developer guide 18 | best developer guide 12 |
| dubai south developer | developer guide 142 | best developer guide 10 |
| high roi properties dubai | high ROI projects 162 | high ROI property projects 20 |
| high roi apartments for sale in dubai south | high ROI projects 5 | high ROI property projects 8 |
| invest in dubai south property | investment properties 94 | high ROI property projects 27 |
| investment in dubai south | investment properties 57 | top investment projects Dubai South 24 |
| new residential projects dubai south | high ROI property projects 21 | top investment projects Dubai South 9 |

The broad Dubai page has a separate audience: its top recorded query, “best real estate projects in dubai,” had 217 impressions. The thin Dubai South project page also has Arabic project-search queries and some specific project names. These are not evidence that Zenith offers those projects.

## Decisions and next implementation plan

| URL | Decision | Reason and condition |
|---|---|---|
| /dubai-south-property-developers/ | Retain and rewrite | Strongest developer candidate; remove repetitive headings, develop factual developer-selection criteria and verified Zenith project links. |
| /best-dubai-south-property-developers/ | Merge and redirect candidate | Shared developer queries, zero clicks, similar topic. Preserve any distinctive useful material; replace 96 reported internal references where controlled. |
| /investment-properties-in-dubai-south/ | Retain and rewrite | Broad Dubai South investment pillar, 1,580 impressions, relevant property and investment queries; include project selection, ready/off-plan evaluation and cost/risk framework. |
| /high-roi-projects-in-dubai-south/ | Merge and redirect candidate | Repetitive investment themes, zero clicks, overlap with other ROI guide. Integrate unique ROI/risk methodology into retained investment pillar before redirect. |
| /high-roi-property-projects-in-dubai-south/ | Merge and redirect candidate | Duplicate audience and subject, but 3 clicks and several project-specific queries; preserve useful content and consider retaining a distinct ROI method page if a fuller query review substantiates it. |
| /top-investment-projects-in-dubai-south/ | Thin-page redirect candidate | Fresh rendered page only 1,090 visible text characters, few headings and no substantive project guide; 0 clicks, overlapping query intent. Map to strengthened Dubai South investment guide after ensuring coverage of current projects and Arabic users. |
| /top-investment-projects-in-dubai/ | Retain and rewrite | Broad Dubai intent, 1,784 impressions and 1 reported external link; provide an area/project comparison with independent sources, not a duplicate Dubai South page. |

This would reduce the seven URLs to three core destinations only if all four proposed consolidation decisions pass individual URL Inspection, current campaign/business-use checks and equivalence review. Redirects must be exact 301s; preserve source records/rollback; update sitemap and direct internal links; verify destinations, HTTP headers, canonicals, no chains, mobile rendering and Google recrawl. Query overlap is evidence of competing visibility, not proof of harmful causal cannibalization. Do not redirect unrelated specific project terms.

Additional Dubai South pages appeared in GSC beyond this seven-page scope, including Dubai South real estate developers (4 clicks, 1,079 impressions), Dubai South investment projects for investors (2 clicks, 497 impressions), Dubai South residential developers (2 clicks, 363 impressions), Dubai South developer projects (1 click, 213 impressions), top developers in Dubai South (0 clicks, 91 impressions) and Dubai South property development (0 clicks, 54 impressions). Audit them before finalizing sitewide keyword ownership.

**Status:** audit and conditional decision map complete. No page text, redirects, sitemap, hosting or cache changes in this phase; no Google ranking gains claimed. Individual URL Inspection, ownership approval where needed, content development and production validation remain outstanding.
