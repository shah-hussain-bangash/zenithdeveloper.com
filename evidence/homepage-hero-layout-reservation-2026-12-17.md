# SEO-001 — Hero layout reservation and measured Lighthouse improvement

Website: https://zenithdeveloper.com/  
Date: 17 December 2026 (Dubai).

## Root cause and bounded implementation
Live DOM exposed multiple inline body style blocks that alternately resize the hero image container: base height 590px, later 470px/clamp, final desktop clamp(510px,64vh,600px), 500px at ≤900px and 430px at ≤560px. Final grid minimum height 560px, 0 at ≤560px. These late declarations are a plausible contributor to layout shifts, not conclusive proof of causation.

Created and activated a separate WPCode Lite HTML snippet named “Zenith homepage — early hero layout reservation”, header auto-insert, conditional Show if Type of page Is Homepage. Actual saved status confirmed. Exact markup:
```html
<style id="zenith-hero-stable-geometry">
#zn2 .hero .hero-grid{min-height:560px}
#zn2 .hero .hero-picture{position:relative;height:clamp(510px,64vh,600px)}
#zn2 .hero .hero-picture>img.hero-fade{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
@media(max-width:900px){#zn2 .hero .hero-picture{height:500px}}
@media(max-width:560px){#zn2 .hero .hero-grid{min-height:0}#zn2 .hero .hero-picture{height:430px}}
</style>
```

Fresh live homepage head contains exact style. At 1920×911 viewport, hero section height 786.8125px, grid 608.03125px, hero copy 407.296875px, image container 583.03125px and trust section 154.78125px all match baseline precisely; 3 hero images complete, title / self-canonical / single H1 preserved. Pre-change mobile 390×844 hero image 430px and grid 812.515625px; post-change direct mobile viewport override did not take effect, so no direct mobile dimension equivalence claimed. Independently emulated mobile Lighthouse retest below was completed. Fresh JV page showed style absent. Existing resource hints retained. No cache settings, existing widget or plugins modified. Rollback: deactivate only this newly named snippet and reverify the page.

## Measured before and after
Previous report [mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/6m1z3zv7i73j18omm6cwls?form_factor=mobile) / [desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/6m1z3zv7i73j18omm6cwls?form_factor=desktop), captured 09:53 GMT+4. New report [mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/uq1zxew5yjacxp4mlxolz6?form_factor=mobile) / [desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/uq1zxew5yjacxp4mlxolz6?form_factor=desktop), captured 10:04 GMT+4. Lighthouse 13.8.0.

| Metric | Mobile before | Mobile after | Desktop before | Desktop after |
|---|---:|---:|---:|---:|
| Performance | 31 | 49 | 35 | 43 |
| LCP (seconds) | 26.2 | 17.7 | 4.4 | 3.1 |
| CLS | 0.939 | 0.157 | 1.262 | 0.511 |
| SEO | 100 | 100 | 100 | 100 |
| Accessibility | 100 | 100 | 100 | 100 |

Observed mobile CLS reduction 83.3%, desktop 59.5%; mobile LCP reduction 8.5 seconds and desktop 1.3 seconds. These lab runs are variable, not a guarantee or proof of causal impact; field Core Web Vitals unavailable. Further layout shift remains. Latest desktop CLS breakdown: hero section .219, hero copy .140 and .137, residential section .013, menu .000. Next investigate late typography and remaining hero geometry.

## Remaining render-blocking issues
Mobile Lighthouse estimated render-blocking savings 11,600 ms, cache lifetimes 4,192 KiB, image delivery 2,466 KiB, unused CSS 2,249 KiB, unused JS 942 KiB. Estimates overlap, not guaranteed savings. WPVR built-in script control exists but requires manually specified allowlist of all virtual tour pages; remains disabled, because unverified pages may depend on it. Full current backup not verified; preserve existing NitroPack. No ranking changes claimed.
