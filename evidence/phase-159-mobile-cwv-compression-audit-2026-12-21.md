# Phase 159 — Mobile Core Web Vitals and compression audit

**Date:** 21 December 2026 (Dubai)  
**Status:** fresh laboratory audit and tested repository diagnostic complete; production performance remediation pending hosting access / validated recovery point.

[Google PageSpeed Insights mobile test](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/8lsqq1yg10v5yfi6xipgm5?form_factor=mobile), captured 13:49 GMT+4 with Lighthouse 13.8.0, emulated Moto G Power, slow 4G, initial page load. Search Console field report last updated 20 December: insufficient usage data for both device types. PSI also reported no field data.

| Metric | Latest mobile lab |
| --- | ---: |
| Performance | 40/100 |
| SEO | 100/100 |
| Accessibility | 100/100 |
| Best practices | 96/100 |
| FCP | 13.9 s |
| LCP | 15.0 s |
| CLS | 0.294 |
| TBT | 0 ms |
| Speed index | 14.0 s |
| Total payload | 5,821 KiB |

TBT is a lab diagnostic, not field INP. Prior Phase 139 mobile LCP was also 15.0 s; Phase 140's problematic stylesheet deferral was rolled back. No before/after improvement claimed here.

## Diagnostic priorities

- HTML document: PSI reports **no compression applied**, estimated 674 KiB reduction, server response observed 446 ms. Verify negotiated Brotli/gzip and `Vary: Accept-Encoding` at host/edge.
- First-party render-blocking transfer 1,481.4 KiB; estimated 8,110 ms blocking savings. Large examples include Jeg Elementor Kit main CSS (276.3 KiB), ACF global (221.5 KiB) and WordPress block-editor stylesheet (126.6 KiB). Avoid blind dequeue; previous ACF trial worsened LCP.
- Inefficient cache lifetimes estimated 4,271 KiB; unused CSS 1,757 KiB; unused JavaScript 950 KiB; image delivery 192 KiB. Estimates overlap and are not guaranteed improvements.
- CLS report attributes 0.155 and 0.054 to the homepage hero section, 0.085 to an element no longer present, and identifies web fonts. Live signed-in DOM confirms optimized Manarina WebP is still preloaded with high priority. Signed-in inspection is not anonymous parity verification.
- LCP element identified as the Manarina hero image. The report's breakdown lists 450 ms TTFB, 2,660 ms resource delay, 560 ms duration and 270 ms render delay; these breakdown values are not treated as summing to the separately displayed throttled 15.0 s lab LCP.

## Implemented engineering deliverable

Added [scripts/compression_audit.py](../scripts/compression_audit.py), a dependency-free, read-only GET comparison utility for production homepage and two priority landing pages. It reports response status, final URL, compression negotiation, raw body size, cache-control, vary, age and elapsed time to headers. It does not generate repeated visits, transmit personal data, change the website, or claim Lighthouse/CrUX metrics.

```shell
python3 scripts/compression_audit.py --self-test
python3 scripts/compression_audit.py
```

Validation: four deterministic comparison unit tests passed; two local HTTP integration cases (gzip negotiated vs identity-only) passed. The utility was not executed against production from the restricted runner; the production compression finding is from the independent Google PSI report. Separate HTTP responses can differ dynamically; reported raw byte reduction is observational and not total transfer.

## Safe next release

1. Confirm hosting/CDN configuration and recoverable full backup. Previous backup/cache migration remained unverified.
2. Enable host-native compression for HTML/CSS/JS with correct negotiation, without a second competing cache plugin. Check anonymous headers before/after, avoid caching personalized or authenticated responses.
3. Rerun mobile PSI several times and verify enquiry, navigation, chat, translations, hero and metadata. Roll back any regression.
4. Stage dependency isolation and hero geometry changes separately. Track field CWV only when sufficient data exists.

No production settings changed in Phase 159; no ranking, traffic or conversion uplift claimed.
