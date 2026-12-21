# Phase 139 — Homepage font preload and performance retest

**Date:** 21 December 2026 (Dubai, UTC+4)  
**Target:** https://zenithdeveloper.com/  
**Scope:** desktop homepage heading font priority; no theme-wide changes.

## Baseline and retest

Google PageSpeed Insights Lighthouse 13.8.0 laboratory reports, initial load. No field data was available.

- [Before, approximately 10:59 Dubai time](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/yda1ss90su29u2gbwh2d6r?form_factor=desktop)
- [After, 11:03:15 Dubai time, desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/i8qteem5mus62ntlb63q5d?form_factor=desktop)
- [After, mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/i8qteem5mus62ntlb63q5d?form_factor=mobile)

| Metric | Mobile before | Mobile after | Desktop before | Desktop after |
|---|---:|---:|---:|---:|
| Performance | 40 | 40 | 47 | 49 |
| SEO | 100 | 100 | 100 | 100 |
| LCP | 15.0 s | 15.0 s | 2.7 s | 2.6 s |
| CLS | 0.294 | 0.294 | 0.511 | 0.426 |
| FCP | 14.2 s | 14.2 s | 2.5 s | 2.5 s |
| TBT | 10 ms | 20 ms | 10 ms | 10 ms |

Desktop CLS was 16.6% lower in this one comparison. This is not a controlled repeated experiment, and does not prove causality or sustained improvement. Both CLS results remain poor. Mobile LCP remains poor; desktop-only preload did not address it. No organic traffic or ranking improvement is claimed.

## Implementation

A reversible, active WordPress Code Snippets entry adds a desktop-only preload of the existing Marcellus WOFF2 asset already used on mobile, scoped to the current front page (page ID 12407) in wp_head. Media conditions are mutually exclusive: mobile max-width 767px and desktop min-width 768px. The existing font origin preconnect was retained rather than duplicated.

Live DOM verification confirmed the two preloads, hero image priority, original canonical, H1 and existing contextual links. No Elementor draft or theme-wide asset settings were changed. Rollback: deactivate the Phase 139 desktop homepage heading font preload snippet.

## Remaining performance diagnostics

Baseline mobile estimates: render-blocking resources 8,150 ms; inefficient caching 4,271 KiB; unused CSS 1,757 KiB; unused JS 950 KiB; image delivery 192 KiB. Estimates are diagnostic and not additive. Hero image resource loading and layout shifts in hero/copy and font changes warrant further investigation. ACF CSS appeared in unused resource diagnostics; no global removal was performed because dependencies need staging and mobile testing.

## Validation boundaries

Live markup and PSI retest confirmed; full anonymous interactive and device testing, repeated performance measurements, field Core Web Vitals and organic traffic growth remain unverified. Next: isolate render-blocking homepage resources, test narrowly scoped changes and compare repeated runs before widening scope.
