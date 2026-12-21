# Phase 174 — Public mobile PageSpeed audit

Date: 21 December 2026 (Asia/Dubai).

This report contains only reproducible public PageSpeed Insights results.

| Metric | Homepage | Luxury investment guide |
|---|---:|---:|
| Performance | 40 | 44 |
| Accessibility | 100 | 93 |
| Best Practices | 96 | 100 |
| SEO | 100 | 100 |
| FCP | 13.9 s | 14.9 s |
| LCP | 15.0 s | 15.2 s |
| TBT | 0 ms | 40 ms |
| CLS | 0.294 | 0.232 |
| Speed Index | 14.0 s | 17.9 s |

- [Homepage public PSI report](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/8lsqq1yg10v5yfi6xipgm5?form_factor=mobile)
- [Luxury guide public PSI report](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com-millionaires-invest-in-dubai-property/2tp8e7tvt78racamvy0wi5?form_factor=mobile)

Reports use Lighthouse 13.8.0, Moto G Power emulation, slow 4G, initial load. Real-user field data was unavailable. TBT is not INP.

## Publicly measurable opportunities

| Estimated savings (Lighthouse) | Homepage | Luxury guide |
|---|---:|---:|
| Render-blocking requests | 8,110 ms | 12,060 ms |
| Cache lifetimes | 4,271 KiB | 5,423 KiB |
| Image delivery | — | 2,864 KiB |
| Unused CSS | — | 2,192 KiB |

The guide's total network payload was 8,109 KiB. Prioritize render-critical resource delivery, responsive images and explicit dimensions. Test each targeted change against mobile navigation, forms, layout, and matched cold/warm anonymous requests. Estimates are not achieved savings.

No live optimization setting change or measured performance uplift is claimed. This public report excludes all private dashboard findings.
