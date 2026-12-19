# Phase 123 — Homepage mobile render-path optimization
19 December 2026 · Implemented, rendered-page verified, and public laboratory retested.

## Problem and scoped implementation
Phase 122 public mobile Lighthouse identified a slow homepage, hero shifts, and considerable render-blocking CSS. An existing early geometry rule, first hero image preload and a desktop-only low-priority secondary image preload were preserved rather than duplicated.

1. Added one early mobile-only preload for the measured Marcellus WOFF2 hero font on the homepage, with crossorigin anonymous. Its standalone test did not yield a material score improvement.
2. The next public lab report listed six WPVR-specific stylesheets in the blocking list. The rendered homepage contained no corresponding WPVR/pannellum/video.js/owl-carousel widget. Used a homepage-only WordPress stylesheet filter restricted to the six exact observed handles and WPVR source path. Changed their initial media to print, restored all on stylesheet load, and retained a no-JavaScript original-link fallback. No general plugin deactivation, tracking changes, cache migration or removal of CSS content.
3. Initial stylesheet update did not persist; retried the same scoped snippet and verified the saved active update. Source includes six onload attributes and six fallback links. After load all six have media=all. One font preload observed, early in head. J1 booking page had neither change.

## Public Google PageSpeed Insights lab results
[Homepage mobile test](https://pagespeed.web.dev/report?url=https%3A%2F%2Fzenithdeveloper.com%2F). Same reported conditions: Lighthouse 13.8.0, emulated Moto G Power, slow 4G, single initial page load. Baseline at 12:32, font-only at 12:39, combined change at 12:43 GMT+4. Single runs vary; no causal certainty or field CWV claim.

| Metric | Baseline | Font-only | Combined |
|---|---:|---:|---:|
| Performance | 40 | 40 | 45 |
| FCP | 14.8 s | 14.9 s | 14.2 s |
| LCP | 15.7 s | 15.6 s | 15.1 s |
| CLS | 0.295 | 0.293 | 0.209 |
| TBT | 20 ms | 0 ms | 30 ms |
| Basic SEO | 100 | 100 | 100 |
| Accessibility | 100 | 100 | 100 |
| Best practices | 96 | 96 | 96 |
| Total network payload | 5,826 KiB | 5,824 KiB | 5,826 KiB |
| Render-blocking savings estimate | 9,120 ms | 9,110 ms | 8,110 ms |

First-party render-blocking transfer size (font-only vs combined): 1,684.1 → 1,481.3 KiB (202.8 KiB, 12.0% reduction). Six WPVR stylesheet URLs absent from post-change blocking list. Total page payload did not decrease; delivery timing changed. Relative CLS reduction 29.2%; LCP remains poor. Estimated savings are not guaranteed or additive. No real-user field data available.

## Regression evidence
- Homepage canonical and SEO title, one H1, three hero images and one form preserved; J1 slideshow choice activated its corresponding image and aria-pressed control, then initial slide restored.
- Homepage three contact links and seven form controls present; J1 booking page still renders with existing form surfaces. No form submission or outbound contact initiated.
- Responsive viewport override did not alter observed desktop width; manual mobile breakpoint QA remains outstanding. PageSpeed mobile lab is not proof of comprehensive device usability.
- Rollback: deactivate only the newly added Phase 123 homepage font and virtual tour stylesheet priority snippet. This restores prior blocking links and removes font preload, leaving Phase 122 and other active snippets unchanged.

## Next priorities
Reduce remaining verified render-blocking ACF, block editor, theme and add-on CSS only after dependency and interaction checks. Investigate header/font shifts and image loading, preserving current cache configuration until backup and migration decision. Re-run multiple matched tests, anonymous desktop/mobile checks, and monitor real organic traffic and conversions separately. No new private metrics or account details published, no measured organic traffic uplift claimed.
