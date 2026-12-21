# Phase 140 — Mobile render-blocking stylesheet trial and rollback
21 December 2026 (Dubai). Target: https://zenithdeveloper.com/

## Verified laboratory measurements
- [Baseline mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/i8qteem5mus62ntlb63q5d?form_factor=mobile), 11:03:15.
- [Trial mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/dyvfpi52vgra6zrzoch6g9?form_factor=mobile), 11:13:50.

| Metric | Before | Trial |
|---|---:|---:|
| Performance | 40 | 40 |
| SEO | 100 | 100 |
| FCP | 14.2 s | 12.7 s |
| LCP | 15.0 s | 16.6 s |
| CLS | 0.294 | 0.294 |
| TBT | 20 ms | 70 ms |
| Render-blocking savings estimate | 8,120 ms | 6,730 ms |
| First-party blocking transfer | 1,481.4 KiB | 1,199.6 KiB |
| Total network payload | 5,822 KiB | 5,821 KiB |

## Experiment
Homepage-only WordPress filter targeted exact acf-global and acf-input stylesheets (221.5 + 60.3 KiB) using print media until load, then restored screen media; original stylesheet retained as noscript fallback. No plugin disabling or global dequeue. Existing rendered forms had no ACF field elements in authenticated DOM; this is not proof of no dynamic dependencies. On live homepage both fallback tags and load handlers were observed and media returned to all. The anonymous PageSpeed blocking audit no longer listed those ACF files. FCP improved, but LCP and TBT were worse in this single measurement. No repeated trials or field data; causation and sustained performance are not established.

## Rollback
Deactivated the Phase 140 snippet (kept inactive). Confirmed switch changed to Activate and live markup restored original ACF links with media all, no added onload and no ACF fallback tags. Existing H1, canonical and six rendered form elements remained. Phase 139 separate change preserved. No new persistent optimization or traffic improvement claimed.

## Next
Investigate hero resource competition, image load timing and plugin stylesheet dependencies on a staging copy; compare repeated mobile tests and validate anonymous mobile navigation, forms and booking UI before production release. Current results do not establish a reduction in real-user Core Web Vitals or organic traffic growth.