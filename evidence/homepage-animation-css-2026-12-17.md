# Homepage HTMega animation CSS isolation — 17 December 2026

Site: https://zenithdeveloper.com/

## Diagnosis and implementation
- Prior public mobile Lighthouse reported HTMega animation.css transferring 69.6 KiB, all estimated unused; homepage DOM contained HTML and nav-menu widgets, no HTMega widget classes.
- Extended the existing homepage-only WPCode rule (ID 13006) to dequeue htmega-animation alongside the existing htmega-global-style-min and htmega-keyframes. Preview excluded; no change to plugin activation, files, NitroPack or other pages.
- Tested optional public-homepage-only dequeue of acf-input and acf-global; both remained in the new public audit (221.3 and 60.1 KiB) so the ineffective lines were removed. No forced deregistration or dependency changes. Final active snippet saved.
- Logged-in live homepage verified animation CSS absent, title and H1 retained, matching canonical, two direct enquiry forms and two WPForms present; Zenbot opened and closed without submitting data. Zenith J1 control page retained HTMega global and animation styles and matching canonical. The new public Lighthouse audit omitted the animation CSS unused-CSS row. Full form submission not tested.
- Hidden WPForms and popups exist; do not remove WPForms assets merely because the initial Lighthouse trace shows low coverage.

## Public lab results
| Metric | Previous mobile | Retest mobile | Previous desktop | Retest desktop |
|---|---:|---:|---:|---:|
| Performance | 40 | 45 | 40 | 49 |
| SEO | 100 | 100 | 100 | 100 |
| Accessibility | 100 | 100 | 100 | 100 |
| LCP s | 16.0 | 16.1 | 3.5 | 2.8 |
| CLS | 0.295 | 0.211 | 0.653 | 0.357 |
| Payload KiB | 5875 | 5806 | 6768 | 6700 |
| Estimated render blocking ms | 9430 | 9010 | 1720 | 1560 |
| Estimated unused CSS KiB | 1823 | 1753 | 1825 | 1755 |

[Previous mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/0p7jp6i1fn0r1df9emqkm5?form_factor=mobile) · [Previous desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/0p7jp6i1fn0r1df9emqkm5?form_factor=desktop) · [Retest mobile](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/87o9vg5kva51yg1ltxs156?form_factor=mobile) · [Retest desktop](https://pagespeed.web.dev/analysis/https-zenithdeveloper-com/87o9vg5kva51yg1ltxs156?form_factor=desktop)

Public retest 11:03 Dubai while no-op ACF dequeue lines were present; ACF styles remained, and no fresh test was run following removal of those ineffective lines. Individual lab tests fluctuate. The confirmed 69 KiB mobile payload reduction aligns with the removed 69.6 KiB CSS asset. No claim of causality for all performance/CLS changes, ranking gains, or field Core Web Vitals. PageSpeed field data unavailable. Mobile LCP slightly worsened.

![Derived visualization, not screenshot](homepage-animation-css-2026-12-17.svg)

## Follow-up
Prior mobile CLS report identified the hero section (0.155 and 0.054 of 0.295) and Marcellus, Manrope and Cormorant Garamond fonts. The remaining large unused assets include JEG CSS, ACF input/global, WPForms styles and the MetForm app bundle. Dependencies and popup interaction must be checked before changes; avoid global plugin removal. Full hosting-level backup still not verified. No cache migration. Rollback this repair by removing only the htmega-animation dequeue from the scoped snippet.
