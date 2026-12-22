# Phase 227 — Commercial indexing exclusion triage

**Date:** 22 December 2026 (Dubai)  
**Site:** https://zenithdeveloper.com/  
**Scope:** Search Console all-known-URL exclusions, prior submitted-URL reconciliation, current public routes and canonical portfolio inspection.

## Verified evidence

- Reviewed the current Page indexing overview and its seven exclusion reasons; the reporting snapshot had not advanced beyond the earlier same-day audit (last report update 18 December 2026).
- Reviewed all listed examples in the historic 404 and crawled-not-indexed categories, plus the two discovered-not-indexed examples. These are mixed URL populations, not a list of commercial pages that must all be indexed.
- Prior evidence: [Phase 220](phase-220-index-coverage-reconciliation-2026-12-22.md). Previously reconciled submitted exclusions include redirects, intentional noindex and removed duplicates; retained canonical pages had already been verified. This phase did not reverse those decisions.

| Public URL or class | Observation on 22 December | Decision |
| --- | --- | --- |
| /projects | Browser reached the current residential and commercial project portfolio; indexable robots directive and self-referencing canonical on destination | Preserve existing routing |
| /projects/marble-arch-tower/ | Browser subsequently showed the canonical portfolio with #zr-portfolio anchor, despite initial navigation timeout | Preserve; destination observed, exact HTTP status not captured |
| /services/ | Browser reached the current homepage | Existing routing observed; assess intent if a separate service page is warranted |
| /projects/zenith-d1/ | Navigation timed out | Unverified; retry separately, do not claim fixed |
| /2024/04/a-beginners-guide-to-build-and-maintain-your-investment-portfolio-in-dubai/ | Public page-not-found template with follow/noindex, no canonical observed | Candidate for historical-content and backlink equivalence review; no speculative redirect or resurrection |
| Old shop-like paths, missing technical assets, feeds, tags, query variants, PDFs and retired content | Mixed examples in the exclusion reports | Do not force indexing; evaluate real user-facing links or materially equivalent replacements before action |

## Retained commercial destination — Google verification

URL: https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/

- Public title: Zenith Developer Projects in Dubai | J1, Armas & Manarina.
- Public canonical: exact same destination; public robots directive permits indexing.
- Search Console indexed URL inspection: URL is on Google; page is indexed.
- Crawl: Googlebot smartphone; latest recorded crawl 21 December 2026; fetch successful, crawling and indexing allowed.
- User-declared canonical: exact portfolio URL; Google-selected canonical: inspected URL.
- HTTPS and one valid breadcrumb item reported.
- Discovery still displays a temporary sitemap processing error in the individual inspection. This does not negate the observed indexed status or successful fetch.

## Implementation and limits

No new production changes or indexing requests were made: the verified portfolio is already indexed and the tested legacy routes already reach retained destinations. An exact redirect response code was not recorded, and the D1 route was not verified. Historical missing article content was not recovered because content equivalence and legitimate search demand were not established. No blanket redirect, mass indexing request, or blanket validation was initiated. No new indexed URL, reduction in exclusions, backlink acquisition, ranking or traffic uplift is claimed. Evidence is a sanitized written transcription of observed browser and Search Console states, not a screenshot or raw account export.

## Next action

After the Search Console coverage report refreshes, compare the same scope with Phase 220/227; validate old project routes and missing portfolio download against current official equivalents and investigate any remaining public internal links or meaningful backlinks. Only implement exact, relevant redirects or unique content recovery when evidence supports them. Continue measuring commercial organic clicks, leads and indexing using comparable dates.
