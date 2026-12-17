# Homepage architectural image and HTMega isolation — 17 December 2026

## Implementation
- Created five independent local WebP copies through WordPress image editor with source originals preserved. The temporary admin-only generator attempted one asset per admin page load, validating the source and retaining only outputs at least 10% smaller. Removed conversion routine after all five verified. Active WPCode snippet substitutes only exact image src and matching image preload links on homepage, excludes previews/feeds, validates local MIME and keeps original URL when replacement absent. Gallery anchor hrefs not rewritten.
- Manarina exterior 1500×850 → [1280×725](https://zenithdeveloper.com/wp-content/uploads/zenith-home-manarina-exterior.webp); J1 1473×1068 → [1280×928](https://zenithdeveloper.com/wp-content/uploads/zenith-home-j1.webp); Armas 1536×1024 → [1280×853](https://zenithdeveloper.com/wp-content/uploads/zenith-home-armas.webp); Manarina card 1529×1028 → [1280×861](https://zenithdeveloper.com/wp-content/uploads/zenith-home-manarina-card.webp); logo 429×236 → [160×88](https://zenithdeveloper.com/wp-content/uploads/zenith-home-logo.webp). One separately injected logo still uses original remote PNG.
- Live DOM confirmed image widths, hero display 683×547 at observed desktop viewport, both image preloads point to local optimized copies; title, H1, two direct enquiry forms and WebP avatar retained. Chatbot open/close verified, no lead or chat submission.
- Homepage widget inventory showed HTML and nav-menu only, no observed HTMega, ACF or WPVR classes. Separate scoped WPCode snippet dequeued `htmega-global-style-min` and `htmega-keyframes`; both absent on homepage and present on Zenith J1 after retry from transient HTTP2 error. Tour styles remaining via dependencies deliberately retained; no JS or plugin deactivation.
- Rollback: deactivate either isolated snippet; no plugin/theme file or source images overwritten.

## Public Lighthouse lab measurements
| Metric | Prior avatar-only mobile | Image-only mobile | Image + CSS mobile | Prior avatar-only desktop | Image-only desktop | Image + CSS desktop |
|---|---:|---:|---:|---:|---:|---:|
| Performance score | 43 | 40 | 40 | 43 | 43 | 40 |
| SEO / Accessibility | 100/100 | 100/100 | 100/100 | 100/100 | 100/100 | 100/100 |
| LCP seconds | 17.4 | 17.7 | 16.0 | 3.0 | 3.1 | 3.5 |
| CLS | .242 | .297 | .295 | .511 | .512 | .653 |
| Page payload KiB | 6898 | 6234 | 5875 | 8558 | 7128 | 6768 |
| Estimated render blocking ms | 11140 | 11150 | 9430 | 1950 | 1910 | 1720 |
| Estimated unused CSS KiB | 2177 | 2177 | 1823 | 2179 | 2179 | 1825 |
| Estimated image opportunity KiB | 871 | 192 | 192 | 1817 | 1075 | 1075 |

- [Prior mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/2f9s106m8wld26ygguvu6o?form_factor=mobile) · [Prior desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/2f9s106m8wld26ygguvu6o?form_factor=desktop)
- [Image-only mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/jq5oekxez0502v1rhxawj0?form_factor=mobile) · [Image-only desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/jq5oekxez0502v1rhxawj0?form_factor=desktop) (10:30 Dubai)
- [Image + CSS mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/0p7jp6i1fn0r1df9emqkm5?form_factor=mobile) · [Image + CSS desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/0p7jp6i1fn0r1df9emqkm5?form_factor=desktop) (10:32 Dubai)

Mobile payload fell 1,023 KiB (14.8%) from avatar-only baseline, and image delivery opportunity fell 679 KiB (78%). Desktop payload reduction 1,790 KiB (20.9%). Mobile FCP improved from 16.7s to 15.0s. Desktop performance, LCP and CLS worsened in this single-run comparison, and mobile overall performance remains 40. No field data or ranking change is claimed. Retain measured asset savings while investigating layout stability; no causal guarantee.

![Derived mobile payload graphic, not a screenshot](homepage-architectural-images-css-2026-12-17.svg)

## Backup blocker
UpdraftPlus lists 89 backups; Dec 16 at 21:20 database only and Sep 21 at 08:07 last full component set. 9.8 GB in UpdraftPlus directory. Latest log changed during earlier checks but no current full recovery point verified. No cache migration/deletion, no additional broad site changes. Need hosting-level complete files+database snapshot and restore verification. Content review, independent backlinks, field Core Web Vitals and Google indexing outcomes remain open.