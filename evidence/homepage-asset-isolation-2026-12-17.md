# Homepage asset isolation — 17 December 2026

Website: https://zenithdeveloper.com/  
PageSpeed retest: 10:12 Dubai (GMT+4). Scope: homepage only.

## Implementation and verification
- WordPress WPCode snippet “Zenith homepage — scoped tour CSS and font connection” saved active. The PHP uses `is_front_page()` and excludes previews; removes only the three observed tour CSS handles `wpvr`, `wpvr-stickers`, `wpvr-icons-fix` at enqueue priority 999; adds an early `fonts.gstatic.com` crossorigin preconnect.
- The three link IDs were present before and absent after on the live homepage; `wpvrfontawesome-css` and `wpvr-inter-font-css` remained. Existing hero image preload and other hints preserved.
- [Zenith J1](https://zenithdeveloper.com/zenith-j1-2/) retained all five observed WPVR stylesheet identifiers; homepage-only font hint absent there.
- Live homepage retained title, H1, hero image, two Zenith direct enquiry forms, 19 project links matching Manarina/J1/Armas, and working chatbot open/close. No form or chat message was submitted.
- Rollback: deactivate this isolated WPCode snippet; no theme or plugin files modified; no cache migration undertaken.

## Public Lighthouse comparison
[Before mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/uq1zxew5yjacxp4mlxolz6?form_factor=mobile) · [Before desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/uq1zxew5yjacxp4mlxolz6?form_factor=desktop)  
[After mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/xs4e0ceratme11q1vollhl?form_factor=mobile) · [After desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/xs4e0ceratme11q1vollhl?form_factor=desktop)

| Metric | Before mobile | After mobile | Before desktop | After desktop |
|---|---:|---:|---:|---:|
| Performance | 49 | 40 | 43 | 55 |
| SEO | 100 | 100 | 100 | 100 |
| Accessibility | 100 | 100 | 100 | 100 |
| LCP | 17.7 s | 17.4 s | 3.1 s | 3.0 s |
| CLS | 0.157 | 0.295 | 0.511 | 0.210 |

Mobile unused CSS estimated savings decreased from 2,249 KiB to 2,177 KiB; payload decreased from 8,562 KiB to 8,487 KiB. Remaining mobile render-blocking estimate 11,230 ms; unused JS estimate 942 KiB. Results are individual lab runs, not controlled experiment or field Core Web Vitals. Mobile score and CLS worsened despite reduced payload; do not treat this as an overall mobile performance win. No field data reported and no ranking claim.

![Derived comparison graphic, not a screenshot](homepage-asset-isolation-2026-12-17.svg)

## Remaining priorities / blockers
- Largest avoidable image: externally hosted chatbot avatar (1265 × 1243 actual, 46px CSS width, 1,595.8 KiB in pre-change Lighthouse report; estimated potential saving 1,594.8 KiB). Replace with visually equivalent small WebP/AVIF; access to source asset host or approved optimized image replacement needed. The new report still estimates 2,466 KiB total mobile image savings.
- Address remaining hero layout shifts and 11.23 s estimated blocking; audit dependencies before removing further styles or scripts.
- UpdraftPlus recheck showed latest listed database-only backup 16 December; latest listed full component set 21 September. Current complete files + database recovery point remains unverified; NitroPack unchanged.
- Repeat multi-run lab tests and monitor Search Console field data if available.
