# Phase 177 — WordPress performance experiment

Date: 2026-12-21 (Dubai, UTC+4)

## Outcome

Reviewed existing builder performance configuration and conducted a reversible, targeted video-library loading experiment without modifying hosting files or migrating page caching. The configuration save and restoration were both verified. Public homepage and luxury investment guide rendered with their expected titles, canonicals and primary headings; both contextual calculator links remained on the guide. These were browser smoke checks, not form submission or a complete interactive regression suite.

The experiment was rolled back after the mobile test failed to establish a reliable improvement. No persistent performance change, traffic increase or Core Web Vitals field improvement is claimed.

## Reproducible public Lighthouse evidence

| Mobile lab metric | Baseline, 16:05 | Experimental state, 16:26 |
|---|---:|---:|
| Performance | 54 | 50 |
| First Contentful Paint | 13.6 s | 13.6 s |
| Largest Contentful Paint | 14.4 s | 14.4 s |
| Total Blocking Time | 70 ms | 20 ms |
| Cumulative Layout Shift | 0.054 | 0.138 |
| SEO | 100 | 100 |
| Accessibility | 100 | 100 |
| Total payload | 5,821 KiB | 5,821 KiB |

Both runs used mobile Lighthouse 13.8.0, emulated Moto G Power and slow 4G. Field data was unavailable in the reports. Single-run variability prevents causal attribution, and the experimental-state report is not a post-rollback test.

- [Baseline public PageSpeed report](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/j7h6u8opzlggiu34jevycx?form_factor=mobile)
- [Experimental-state public PageSpeed report](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/0whew123xf5na7bv2cg3y8?form_factor=mobile)

## Prioritized opportunity backlog

The experimental-state Lighthouse report estimated 8,120 ms render-blocking savings, 1,757 KiB unused CSS, 950 KiB unused JavaScript, 674 KiB document-latency savings and 192 KiB image-delivery savings. These are audit estimates, not additive savings or guarantees. The highest-impact next step is a URL-scoped asset inventory and dependency mapping, followed by a small reversible change and repeated anonymous mobile tests. Preserve enquiry forms, navigation, image tours and SEO markup. Hosting-level cache migration remains deferred.

Reference: [WP VR video library loading controls](https://rextheme.com/docs/wpvr-control-video-js-loading-360-video-tour/).
