# Off-plan offer search intent and conversion alignment

Date: 29 December 2026

Target: https://zenithdeveloper.com/zenith-off-plan-offer/

## Diagnosis
The public-facing metadata and enquiry wording did not clearly distinguish off-plan property purchases from pooled investment. Search intent was reviewed in Search Console; confidential analytics and query counts are intentionally excluded. Broader non-brand discovery and meaningful traffic growth remain measurement objectives.

## Implemented change
| Element | Before | After |
|---|---|---|
| Search title | ZENITH OFF-PLAN OFFER - Zenith Developer | Dubai Off-Plan Homes and Payment Plans \| Zenith |
| Meta description | Own Your Property With Flexible Payment Options | Explore Zenith off-plan homes in Dubai South and Jumeirah Village Circle. Compare available payment plans and request project-specific pricing and terms. |
| Enquiry introduction | current pooled investment offer availability | current off-plan property availability |

The reversible page-specific Code Snippets implementation updates metadata and a single text widget. No project price, payment terms, enquiry fields, canonical or indexing directives were changed. No credentials, personal data or confidential analytics are included.

## Verification
- WordPress activation confirmed.
- Fresh live browser rendering confirmed the exact revised metadata and enquiry copy; prior Armas location correction and enquiry form remained intact.
- Google Search Console confirmed the URL was already indexed.
- Fresh Google live test passed on 29 December 2026 at 2:03 PM Dubai time: available to Google, page can be indexed, one valid breadcrumb.
- Google-fetched HTML independently confirmed the new title, description, social metadata, exact enquiry copy, self-canonical and index/follow.
- Separate anonymous-browser cache check and actual enquiry delivery have not been tested.

[Implementation](../implementation/2026-12-29-off-plan-offer-search-intent.php). Roll back by deactivating the named snippet, Zenith Off-plan Offer – Search Intent and Enquiry Copy. When the original Elementor editor is available, direct edits and removal of the fallback are preferable after validation.

## Measurement
Monitor search discovery, clicks, CTR, qualified inquiries and ranking changes after recrawl, excluding synthetic monitoring. No measurable uplift is claimed.
