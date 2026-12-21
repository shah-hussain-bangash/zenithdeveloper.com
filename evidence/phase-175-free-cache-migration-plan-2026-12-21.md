# Phase 175 — Free cache migration plan and public mobile retest

Date: 21 December 2026 (Asia/Dubai).

## Public PageSpeed results

| Mobile metric | Phase 174 baseline | Phase 175 retest |
|---|---:|---:|
| Performance | 40 | 40 |
| Accessibility | 100 | 100 |
| Best Practices | 96 | 96 |
| SEO | 100 | 100 |
| FCP | 13.9 s | 13.8 s |
| LCP | 15.0 s | 14.7 s |
| CLS | 0.294 | 0.294 |
| TBT | 0 ms | 40 ms |
| Speed Index | 14.0 s | 13.8 s |

[Baseline](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/8lsqq1yg10v5yfi6xipgm5?form_factor=mobile) · [Fresh test](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/ovy697n5qazri2d13ifvqa?form_factor=mobile)

Both are Lighthouse 13.8.0 mobile initial-load lab tests, emulated Moto G Power, slow 4G; field data unavailable. Small timing differences without a deployed change must not be attributed to optimization.

Fresh report estimates: render-blocking savings 8,150 ms, cache lifetimes 4,271 KiB, unused CSS 1,757 KiB, unused JavaScript 949 KiB, image delivery 192 KiB. Network payload 5,821 KiB. Estimates are not achieved savings.

## Evaluation of free alternatives

- [WP Super Cache](https://wordpress.org/plugins/wp-super-cache/): self-hosted static HTML; proposed Simple mode avoids expert rewrite-rule configuration. Confirm compatibility and exclusions before enabling.
- [Cache Enabler](https://wordpress.org/plugins/cache-enabler/): disk-backed static HTML alternative.
- [LiteSpeed Cache](https://docs.litespeedtech.com/lscache/lscwp/installation/): page cache depends on compatible server or CDN; do not assume availability.

## Proposed reversible change sequence

1. Verify fresh recovery point and ownership of any existing cache drop-ins; preserve current settings and confirm rollback access.
2. Deactivate the old page cache without deleting its settings; verify its page-cache drop-in is cleared using documented plugin controls. Preserve object cache.
3. Install the official WP Super Cache plugin. Use Simple mode only initially. Do not enable preload, expert rewriting, HTML/CSS/JS optimization or CDN changes during the initial pilot.
4. Do not cache logged-in users, previews, personalized content, form submissions, admin, REST, or pages requiring dynamic behavior. Verify calculator functionality and enquiry forms (no real submissions for testing).
5. Verify cold and repeat anonymous GET responses, content and cache markers; repeat matched mobile tests, monitor regressions. Roll back by disabling the new cache and restoring previous settings if needed.

No production migration or new optimization was deployed, no paid plan purchased, and no speed/traffic uplift is claimed. This public evidence contains no private administrative or account findings.
