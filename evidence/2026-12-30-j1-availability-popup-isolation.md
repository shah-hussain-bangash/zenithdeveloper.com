# Zenith J1: remove automatic interruption from availability journey

**Date:** 2026-12-30 (Dubai)  
**Status:** deployed and verified in the live browser  
**Scope:** [main J1 project page](https://zenithdeveloper.com/zenith-j1-2/) only.

## Opportunity and finding

The project was selected as a commercially relevant search landing-page opportunity. The existing title, self-referencing canonical and index/follow directive were observed in the rendered page. The distinct booking page was not merged or redirected.

The project's "Explore available homes" link leads to the existing availability panel at `#zp-live`. Before the correction, the property and payment planner automatically opened a full-screen language/budget dialog at the 30% scroll threshold and obscured the availability journey.

## Implementation

The existing active WPCode PHP snippet containing the planner's JavaScript was edited in place. Only its automatic `trigger()` function gained an exact normalized-path guard for `/zenith-j1-2`. The original manual opening handlers, planner interface, and trigger logic on all other paths were preserved. The patch is a minimal change to the existing source, not a standalone plugin.

- [Exact implementation diff](../implementation/2026-12-30-j1-availability-popup-isolation.patch)
- Five path cases checked: J1 with and without a trailing slash excluded; Armas, distinct J1 booking and similarly named paths not excluded.
- Rollback: remove the single inserted guard in the existing trigger function and save.

## Production verification

| Check | Observed result |
| --- | --- |
| WordPress save | Snippet updated and active |
| Main J1 direct availability anchor | Availability/financing frame rendered; automatic dialog stayed closed |
| J1 manual "Find a home by budget" link | Planner opened on request and could be closed |
| Availability after closing planner | Buyer tools remained visible |
| Armas adjacent project | Automatic planner still opened after availability-link navigation beyond 30% scroll; dismissed after testing |
| J1 booking path isolation | Exact path guard does not match; separate live booking flow was not retested |

No project inventory, payment terms, pricing, page metadata or other commercial content was changed. No enquiry was submitted. Browser checks used the existing authenticated browser; anonymous cache variants, Google live URL inspection and wider device regression were not independently tested in this change.

## Outcome and follow-up

The verified deployment removes a navigation interruption on a relevant project landing page; it is a conversion-path improvement, not evidence of improved rankings or organic clicks. Measure genuine organic landing sessions, click-through and qualified enquiries using comparable complete periods, excluding internal and synthetic traffic.

This public record excludes private analytics, search-query metrics, credentials, personal data and inventory details.
