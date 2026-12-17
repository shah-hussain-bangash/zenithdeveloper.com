# SEO-001 — Hero LCP and CLS root-cause diagnostic

Date: 17 December 2026 (Dubai). Website: https://zenithdeveloper.com/.

Source: [current post-catalogue desktop Lighthouse report](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/n1f025jm03ejvb1u881tjf?form_factor=desktop), SEO 100, performance 34, CLS 1.124, LCP 4.6s.

## Desktop layout shift components

| Element | Diagnostic score |
|---|---:|
| Hero section | 0.832 |
| Hero copy (first reported shift) | 0.140 |
| Hero copy (second reported shift) | 0.137 |
| Residential collection section | 0.013 |
| Header menu | 0.000 |

Total as reported: 1.124 (rounding applies). This identifies shifted elements, not proof of underlying cause.

## LCP breakdown observed

| Subpart | Duration |
|---|---:|
| Time to first byte | 450 ms |
| Resource load delay | 2,870 ms |
| Resource load duration | 260 ms |
| Element render delay | 1,110 ms |

Lighthouse identified the Armas carousel image as desktop LCP, with loading=lazy. Delay is more significant than resource transfer duration.

Live DOM inspection confirmed three hero WebP images, with no explicit width/height, CSS object-fit cover and rendered 682.5 x 547.1875 at observed viewport. Natural sizes: Manarina 1500x850 (fetchpriority high), J1 1473x1068 (loading lazy), Armas 1536x1024 (loading lazy). Current explicit styles provide a fixed display box; intrinsic dimensions alone may not solve CLS. Test image dimensions and eager loading of the above-fold LCP candidate in a bounded change, balance carousel resource competition, inspect responsive container and font/style timing, then repeat Lighthouse. Do not infer guaranteed performance gain.

## Implementation status

Elementor source widget opened but session stalled during read-only source selection; no edit or publish was performed. Existing cache and website remain unchanged. Current recovery point still unconfirmed, cache migration deferred. No new ranking, screenshot, or performance score uplift claimed.
