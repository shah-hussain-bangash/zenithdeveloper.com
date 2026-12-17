# SEO-001 — Homepage-only resource hints implementation and retest

Website: https://zenithdeveloper.com/  
Date: 17 December 2026 (Dubai). Scope: single reversible HTML snippet, no modification of the original Elementor widget, cache settings or other plugins.

## Implemented
Existing WPCode Lite, snippet “Zenith homepage — hero image resource hints”, HTML type, Auto Insert / Site Wide Header, smart conditional logic Show if Type of page Is Homepage. Active status and “Snippet created & Saved” verified in admin. Prior live inspection showed no preconnect or preload hints for the existing cross-origin hero image host. Exact markup:

```html
<link rel="preconnect" href="https://zenith-investment.com">
<link rel="preload" as="image" href="https://zenith-investment.com/img/manarina-catalog-exterior.webp" fetchpriority="high">
<link rel="preload" as="image" href="https://zenith-investment.com/img/armas.webp" media="(min-width: 1024px)" fetchpriority="low">
```

This anticipates the initial visible Manarina image and, on desktop only, the prior LCP candidate Armas. Low priority for the latter is intended to limit competition; no guarantee of performance improvement. No third-party script or new host added. Fresh live homepage DOM confirmed all three links in head with exact attributes, one H1, unchanged title/self-canonical/index-follow and all three existing hero images complete. Fresh joint-venture page confirmed zero matching hints, title and canonical intact. Logged-in browser DOM inspection and externally run Lighthouse are separate tests. Elementor widget still unresponsive; its dimensions and original lazy flags remain unchanged.

## Lighthouse before/after (lab)
Previous report: [mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/n1f025jm03ejvb1u881tjf?form_factor=mobile) / [desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/n1f025jm03ejvb1u881tjf?form_factor=desktop). Retest captured Dec 17 9:53 AM GMT+4: [mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/6m1z3zv7i73j18omm6cwls?form_factor=mobile) / [desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/6m1z3zv7i73j18omm6cwls?form_factor=desktop).

| Metric | Mobile before | Mobile after | Desktop before | Desktop after |
|---|---:|---:|---:|---:|
| Performance | 31 | 31 | 34 | 35 |
| LCP seconds | 26.4 | 26.2 | 4.6 | 4.4 |
| CLS | 0.939 | 0.939 | 1.124 | 1.262 |
| SEO | 100 | 100 | 100 | 100 |
| Accessibility | 100 | 100 | 100 | 100 |

No meaningful overall improvement established by this single test; desktop layout shift worsened, small LCP variation cannot be causally attributed. Field data unavailable. Post-change mobile FCP 17.1s, total network transfer 8,561 KiB, render-blocking estimated savings 11,500 ms, cache lifetimes estimated savings 4,192 KiB, unused CSS estimated savings 2,249 KiB, images estimated savings 2,466 KiB. Desktop network transfer 9,455 KiB. These opportunities overlap and must not be added as guaranteed savings.

### Next measured bottleneck
Mobile Lighthouse lists 2,185.4 KiB first-party blocking resources (11,520 ms aggregate duration); examples include WP block editor CSS 126.6 KiB, components CSS 113.2 KiB, WPVR Font Awesome CSS 137.7 KiB and ACF input CSS 60.3 KiB. Determine whether used on homepage, then selectively optimize on staging; do not indiscriminately disable scripts or styles (forms, virtual tours and interactive elements depend on them). Layout stabilization still pending. Retest after each bounded change. No verified current full backup; NitroPack remains unchanged.

Rollback: deactivate only the newly named WPCode snippet if repeated controlled testing indicates regression, then verify hints absent and retest. No existing code/settings modified. No ranking gain or completed Core Web Vitals fix claimed.
