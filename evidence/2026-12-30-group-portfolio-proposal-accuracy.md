# Group portfolio proposal accuracy and legacy-home routing
**Date:** 30 December 2026 (Asia/Dubai)

## Purpose and findings
Reviewed [the Zenith Group portfolio](https://zenithdeveloper.com/zenith/), the [current homepage](https://zenithdeveloper.com/), and the [older home URL](https://zenithdeveloper.com/zenith-home/). Search-performance prioritization was based on a private report; no confidential metrics are included.

The older home URL resolved in the browser to the current homepage, whose canonical points to the root. The group portfolio has a separate, self-canonical purpose covering development, construction, interiors and services. No redirect, canonical or indexing changes were warranted.

The portfolio's two responsive versions contained proposal wording presenting deposit protection, buyback terms, returns, project completion, ownership and sales assumptions too definitively. The actual current contractual terms were not independently established.

## Implementation
- Extended the existing page-specific snippet for WordPress page 9149; no new snippet or page.
- Qualified the proposal group as previously published examples rather than confirmed current offers.
- Reframed deposit, return, buyback, delivery, escrow and ownership language around written evidence and project-specific conditions rather than unsupported assurances.
- Preserved previously published price, fee and payment examples, with an explicit caveat and a qualified sales-price assumption.
- Added contextual routes to [development funding models](https://zenithdeveloper.com/real-estate-development-partnerships/) and [off-plan home options](https://zenithdeveloper.com/zenith-off-plan-offer/).
- Guarded each substitution so both original responsive variants must match before changing shared copy.

[Page-specific PHP](../implementation/2026-12-30-group-portfolio-proposal-accuracy.php)

## Production verification
| Check | Observation |
|---|---|
| Proposal qualification | Both responsive versions present; one visible at tested viewport |
| Targeted unsupported phrases | No remaining matches in tested paragraph/list elements |
| Conditional ownership language | Both variants present |
| Internal buyer routes | Both destination links present in each responsive variant |
| Existing pricing and payment examples | Sampled figures retained |
| Portfolio, contact and form | Existing portfolio headings, contact links and enquiry form present after load |
| Metadata | Existing title, description, self-canonical and index/follow retained |
| Responsive layout | No horizontal document overflow at tested viewport; existing two responsive H1s, one visible, retained |
| Legacy home route | Fresh navigation resolved to current homepage with root canonical and no new proposal links |

An initial save action timed out; a fresh editor and live-page check confirmed it had not persisted, and the retry was successful. The final introductory change was separately verified after the page completed loading. Current contractual terms, business portfolio quantities, fees, availability and pricing were not independently verified; the previously published examples remain subject to updated written confirmation. Signed-in rendering was verified, not anonymous cache behavior or other viewport sizes. Fresh Google live inspection was deferred after the previously reached quota. No ranking, traffic, lead or backlink uplift has been established.
