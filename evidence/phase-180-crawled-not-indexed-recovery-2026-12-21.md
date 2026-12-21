# Phase 180 — Crawled but not indexed recovery audit

Date: 2026-12-21 (Dubai). Scope: https://zenithdeveloper.com/.

## Method

- Reviewed the full example table for the Search Console "Crawled – currently not indexed" category (report last updated 2026-12-18).
- Extracted exact URL cells and compared them with the current Rank Math XML sitemap locations, not URL substring matches.
- Public sitemap index contains 85 page URLs and 3 post URLs (88 total). No exact URL in the reviewed exclusion table matched the current live sitemap.
- Reviewed commercially relevant old article aliases in the browser, checked rendered page titles, robots meta and canonical links, and inspected existing Rank Math redirect rules.

## Verified public URL behavior

| Historical path | Observed behavior | Decision |
| --- | --- | --- |
| /main/ | Redirects to /, self-canonical and indexable | Retain existing rule |
| /2024/03/what-risks-are-involved-in-real-estate-investments-2/ | Redirects to /what-risks-are-involved-in-real-estate-investments/; target indexable and self-canonical | Retain existing rule |
| /2024/03/understanding-the-ai-revolution-impacting-jobs-and-economies-2/ | Redirects to /understanding-the-ai-revolution-impacting-jobs-and-economies/; target self-canonical and indexable | Retain existing rule |
| /?p=3302 | Resolves to /2024/03/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations-2/; target self-canonical, indexable and in sitemap | Retain canonical destination |
| /2024/04/a-beginners-guide-to-build-and-maintain-your-investment-portfolio-in-dubai/ | Not-found screen; active Rank Math 410 Content Deleted rule | Preserve intentional removal unless redirect recovery approved |
| /2024/04/what-makes-zenith-group-stand-out-in-the-real-estate-market/ | Not-found screen; active Rank Math 410 Content Deleted rule | Preserve intentional removal unless redirect recovery approved |
| /2024/04/the-impact-of-crypto-on-dubais-rental-market/ | Browser displayed a noindex page; active Rank Math 410 rule; Google live test reported Not found (404), not indexable | Preserve exclusion; investigate response discrepancy if necessary |

Potential replacements for the two removed commercial articles were inspected: /dubai-property-investment-strategies/ (includes beginner and portfolio-building sections) and /2024/03/why-choose-zenith-group-for-real-estate-investment-in-the-uae/ (explains the developer and partnership offering). Both are self-canonical, indexable and in the live sitemap. They were not redirected because the existing 410 removals are deliberate; changing them should follow a separate decision based on old-link value and relevance.

Other examples included feeds, tag/author archives, script assets, search/administrative endpoints and historical PDFs. They are not automatically targets for search indexing. No administrative parameters, private analytics counts or account identifiers are reproduced.

## Outcome

No new production redirect or indexability change was justified by the verified findings. An add-redirect editor was opened and canceled without saving; no duplicate rules were created. Existing canonical consolidation was preserved. The retired crypto URL was live-tested without requesting indexing. This audit is not proof of a drop in the Google exclusion report, current index coverage, new organic traffic or ranking gains.

## Next

Monitor the current sitemap-submitted pages, rather than attempting to force all historical exclusions to index. Recheck the pending calculator indexing/discovery after quota reset. Consider the two retired commercial redirect candidates only if independent demand/backlink evidence or an explicit consolidation decision supports replacing the old 410 rules.
