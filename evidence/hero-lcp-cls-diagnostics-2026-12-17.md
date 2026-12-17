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

## Safe implementation retry — 17 December 2026

A fresh Elementor session allowed the HTML widget source to be copied and the three exact hero image tags to be located. The first bounded replacement could not be confirmed because the editor repeatedly timed out during the update and subsequent verification. No publish was attempted. A fresh public homepage check confirmed the unchanged production state: Manarina high priority, J1 and Armas lazy loaded, all three without explicit dimensions. The title and single visible H1 remained intact. Treat the proposed change as pending, not an implemented optimization.

Next controlled trial: add intrinsic width/height to the three existing tags (1500×850, 1473×1068, 1536×1024 respectively), change Armas from lazy to eager, retain Manarina high priority, confirm the exact source diff and responsive layout before publish, then rerun both Lighthouse viewports. Evaluate the hero container's layout stability separately; dimensions alone may not address the measured shifts. No cache changes until a verified full backup is available.
