# Phase 122 — Mobile performance baseline and indexing triage
Date: 19 December 2026 (Dubai) · Status: diagnostic completed; remediation pending.

## Public homepage Lighthouse laboratory baseline
Source: [PageSpeed Insights, homepage mobile](https://pagespeed.web.dev/report?url=https%3A%2F%2Fzenithdeveloper.com%2F). Report captured 12:32 PM GMT+4, emulated Moto G Power, slow 4G, Lighthouse 13.8.0, initial page load. Single-run estimates, not real-user field measurements.

| Metric | Observed |
|---|---:|
| Performance | 40/100 |
| Accessibility | 100/100 |
| Best practices | 96/100 |
| Basic SEO checks | 100/100 |
| FCP | 14.8 s |
| LCP | 15.7 s |
| CLS | 0.295 |
| TBT | 20 ms |
| Total network payload | 5,826 KiB |

The lab report identified render-blocking requests (estimated 9,120 ms opportunity), unused CSS (1,757 KiB), unused JS (954 KiB), cache lifetime opportunity (4,275 KiB), and image delivery (192 KiB). Estimates overlap and cannot be added or treated as guaranteed savings. The homepage hero section was identified twice as a layout-shift contribution and its active Manarina image as the LCP element. Web fonts were also identified as contributing to layout shift. Basic Lighthouse SEO checks do not measure total SEO readiness or rank.

## Public URL check
- The historical source [projects](https://zenithdeveloper.com/projects) navigated to the existing [project collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/) and displayed the correct collection heading. Browser navigation verified; exact HTTP status not independently observed in this phase.
- Existing project collection links lead to J1, Armas and Manarina project information. Do not add a second redirect for an already-resolved source.

## Technical work queue
1. Capture a repeatable mobile/desktop baseline; preserve current cache configuration and verify backup before global changes.
2. Inspect the homepage hero CSS and reserve stable image/container geometry; preserve project content and navigation.
3. Inspect render-blocking resources and remove/defer only verified noncritical assets on a scoped basis; test forms, navigation, translations and booking.
4. Retest homepage on comparable lab conditions; test representative project and enquiry pages as regression checks.
5. Triage missing URL clusters: real legacy page with equivalent destination → exact redirect; obsolete assets → update referring page or retain valid 404; unrelated invalid URLs → retain appropriate 404/410 rather than blanket redirect. Check source and destination before change.
6. Restore access to the existing matching analytics property before event deployment; preserve existing tags.

## Scope and status
Read-only diagnostic; no production changes, configuration changes, form submissions, new analytics tags, cache migration or outreach performed. Private authenticated counts, screenshots and account identifiers excluded. No post-change performance, ranking, traffic or lead uplift claimed.
