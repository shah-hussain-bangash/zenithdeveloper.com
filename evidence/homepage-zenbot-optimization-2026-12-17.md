# Homepage Zenbot optimization and hero font priority — 17 December 2026

## Verified live implementation

- Existing external avatar PNG had dimensions 1265 × 1243 (46px displayed) and a pre-change Lighthouse resource size of 1,595.8 KiB.
- Used WordPress image editor to create a separate 128 × 126 WebP from the original; original preserved. The conversion routine was removed after success. Active homepage-only WPCode snippet now replaces the exact original src only if the local WebP is present and valid (100–50,000 bytes). Deactivate the snippet to roll back. Separate local file remains.
- [Live optimized avatar](https://zenithdeveloper.com/wp-content/uploads/zenbot-headset-128.webp). Browser verified the new src and natural dimensions, unchanged 46 × 46 display attributes, homepage H1/title, two direct enquiry forms and chatbot open/close. No submission sent.
- Added separate homepage-only preloads for the exact Marcellus and Manrope WOFF2 URLs that Lighthouse identified in the layout shift audit. Fresh live DOM confirmed both high-level font preload links with anonymous CORS, unchanged hero heading, avatar and form count.
- Latest UpdraftPlus inventory still has 89 backups; newest listed Dec 16 database only. No verified current complete backup; NitroPack unchanged.

## Public Lighthouse after avatar and before font preloads

[Mobile before](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/xs4e0ceratme11q1vollhl?form_factor=mobile) · [Desktop before](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/xs4e0ceratme11q1vollhl?form_factor=desktop)  
[Mobile after](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/2f9s106m8wld26ygguvu6o?form_factor=mobile) · [Desktop after](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/2f9s106m8wld26ygguvu6o?form_factor=desktop)

| Metric | Before mobile | After mobile | Before desktop | After desktop |
|---|---:|---:|---:|---:|
| Performance | 40 | 43 | 55 | 43 |
| SEO | 100 | 100 | 100 | 100 |
| Accessibility | 100 | 100 | 100 | 100 |
| LCP | 17.4 s | 17.4 s | 3.0 s | 3.0 s |
| CLS | 0.295 | 0.242 | 0.210 | 0.511 |
| Total page payload (KiB) | 8,487 | 6,898 | 9,380 | 8,558 |
| Image delivery estimated savings (KiB) | 2,466 | 871 | 3,406 | 1,817 |

Mobile total page payload fell 1,589 KiB (18.7%). Image delivery estimated opportunity fell 1,595 KiB. Desktop CLS and performance worsened in this individual lab run, despite lower transfer. No field data or ranking change claimed. Mobile render blocking remains estimated at 11,140 ms, unused CSS 2,177 KiB, unused JS 942 KiB.

## Font preload experiment and verified rollback

[Mobile test](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/tgep0z6bfiub6msgeg10y4?form_factor=mobile) · [Desktop test](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/tgep0z6bfiub6msgeg10y4?form_factor=desktop), 10:22 Dubai: performance 40 mobile / 42 desktop, CLS 0.294 / 0.649, LCP 17.4 / 3.0 seconds; SEO and accessibility 100 each. Mobile payload 6,898 KiB, desktop 8,557 KiB. No clear benefit in this single run, and CLS worsened on both devices. Deactivated the distinct font preload snippet; admin confirmed inactive, live DOM confirms zero font preload links and retained WebP, the same H1 and two enquiry forms. Existing font origin preconnect remains from earlier phase. No post-rollback Lighthouse run yet; preceding avatar-only report is the last measured matching configuration.

![Measured mobile payload visualization (derived graphic, not screenshot)](homepage-zenbot-optimization-2026-12-17.svg)

Remaining: repeated CLS measurements; further hero image optimization; identify critical CSS, safely reduce unused assets; complete full recovery backup before cache migration; monitor Google indexing and rankings. Outreach drafts remain unsent.