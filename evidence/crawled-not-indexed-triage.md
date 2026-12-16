# Crawled-not-indexed triage — 16 December 2026

Source: Google Search Console, zenithdeveloper.com URL-prefix property, report updated 11 Dec 2026.

## Historical all-known report
109 indexed, 118 excluded: 58 not found, 13 noindex, 10 redirects, 1 robots.txt blocked, 1 alternate canonical, 31 crawled-not-indexed, 4 discovered-not-indexed. Not all exclusions need remediation.

## Filtered report
31 crawled-not-indexed across all known URLs. Selecting All submitted pages yielded only three examples:
- dated AI article: prior redirect and live XML omission documented
- cryptocurrency article: prior intentional removal and sitemap omission documented
- /main/: old corporate landing page, live self-canonical/index-follow, no H1; Google URL Inspection currently reported crawled-not-indexed; last crawl 29 Sep 2026, page fetch successful.

Non-submitted examples include RSS feeds, static scripts, AJAX endpoints, tag/author archives, old PDFs and legacy article URLs. No credentials or query nonces included.

## Direct public browser URL checks
| URL | Observed result | Decision |
|---|---|---|
| /main/ | Legacy corporate landing page; no H1; self-canonical, index/follow | Decide whether to retain and improve or consolidate; do not redirect without confirming business use |
| /2024/04/a-beginners-guide-to-build-and-maintain-your-investment-portfolio-in-dubai/ | Page not found template, robots noindex/follow | No exact equivalent confirmed; preserve existing behavior until equivalent or restored article verified |
| /2024/04/what-makes-zenith-group-stand-out-in-the-real-estate-market/ | Page not found template, robots noindex/follow | No exact equivalent confirmed; preserve existing behavior until equivalent or restored article verified |
| /?p=3302 | Browser reached /2024/03/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations-2/ with matching canonical and index/follow | Existing normalization works; raw HTTP status unverified |

Sitemap retest navigation timed out. Previous XML and redirect evidence remains valid only as of its respective test. No new production edit, indexing request, HTTP status assertion, or ranking improvement in this checkpoint. Do not validate a whole category as fixed while intentional non-indexable resources and unresolved pages remain.
