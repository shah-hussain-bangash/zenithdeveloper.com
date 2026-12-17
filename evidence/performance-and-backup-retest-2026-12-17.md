# SEO-001 — Performance and recovery-point retest

Date: 17 December 2026 (Dubai)  
URL: https://zenithdeveloper.com/

## Live Lighthouse test (9:16 AM Dubai)

[Mobile report](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/3sbccnqq2ieec1azd6ht40?form_factor=mobile) | [Desktop report](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/3sbccnqq2ieec1azd6ht40?form_factor=desktop)

| Metric | Mobile | Desktop |
|---|---:|---:|
| Performance | 31 | 35 |
| SEO | 92 | 92 |
| Accessibility | 100 | 100 |
| Best practices | 96 | 96 |
| FCP | 17.2 s | 3.0 s |
| LCP | 26.5 s | 4.5 s |
| TBT | 10 ms | 20 ms |
| CLS | 0.939 | 1.124 |
| Speed index | 18.8 s | 4.0 s |

Mobile field data unavailable. This is a lab diagnostic, not actual user CWV. Previous baseline had comparable poor performance; no uplift claimed.

Mobile audit estimated render blocking 11,690 ms; cache lifetimes 4,192 KiB; image delivery 2,466 KiB; unused CSS 2,249 KiB; unused JS 942 KiB; network payload 8,561 KiB. Estimated savings overlap. Homepage HTML inspection (signed-in view, includes admin images) found 68 IMG elements, 23 missing width or height attributes. Featured images are already WebP and first slide fetchpriority high; images served from a separate origin and missing dimensions. Natural sizes: Manarina 1500x850, J1 1473x1068, Armas 1536x1024. Existing context links to J1, Armas, Manarina and project collection were observed.

## Precise SEO failure

Lighthouse desktop identifies one uncrawlable link: Download catalogue in homepage dialog, anchor class textlink modal-catalogue, with target and rel but no href in initial markup. Fix by providing a valid matching static catalogue destination for the default project and confirming dynamic project selection updates it, or use an appropriately disabled control until a project is selected and expose crawlable project-specific catalogue links. Preserve modal and PDF functionality, verify all catalogue destinations, retest SEO. Not yet edited.

Agentic browsing diagnostics: 1/4; llms.txt fetch timed out, ARD manifest unavailable for validation. Neither is a Google ranking requirement; investigate separately from actual content/crawling, no visibility guarantee.

## Backup recheck

UpdraftPlus has 89 entries. Latest database-only entry 16 Dec 2026 21:20 (admin displayed time). Latest listed complete component set (database, plugins, themes, uploads, must-use plugins and others) 21 Sep 2026 08:07 (admin displayed time); another 9 Sep. Local rescan did not surface a recent full backup. The prior initiated full job is not confirmed complete. UpdraftPlus directory reports 9.8 GB; scheduled file/database run shown for 17 Dec 21:14. Storage capacity and restoration have not been verified. No new backup job, restore, deletion, cache deactivation or installation performed in this pass. Obtain fresh hosting-level recovery point and validate archive components before any cache migration.

## Next execution

1. Fix catalogue link and test modal; restore-safe edit.
2. Make current project details and source references accessible in visible content; add contextual internal links where useful.
3. After complete recovery point, address render blocking, CLS, image delivery and caching in controlled steps; retest.
4. Monitor Google indexed status, recrawl after quota reset and independently earned links. Prior outreach remains drafts. No new publication or screenshot claimed in this audit.
