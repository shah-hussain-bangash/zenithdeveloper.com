# Phase 111 — Competitor content gap and Armas buyer intent
19 December 2026 · Zenith Developer · Organic acquisition

## Objective
Improve qualified project discovery without duplicating existing landing pages or claiming competitor keyword volume/rankings. This is a public content benchmark, not a full third-party keyword database export.

## Public benchmark
| Official source | Observed feature | Zenith action |
| --- | --- | --- |
| [Emaar South community](https://www.emaar.com/en/our-communities/emaar-south) | Project cards with bedroom types, floor-plan and brochure access | Preserve existing Armas/Manarina assets; add contextual layout-comparison guidance to Armas |
| [Dubai South Properties construction announcement](https://www.dubaisouth.ae/en/newsroom/dubai-south-awards-aed-150-million-construction-contract-for-its-south-living-project) | Dated milestone announcement with residence mix and amenities | Request verified dated construction documentation from project team; do not invent status or delivery dates |
| [Armas](https://zenithdeveloper.com/zenith-armas/) | Existing catalogue, PDF floor plans, payment choices and embedded live project tool | Improve parent-page buyer context |
| [Manarina](https://zenithdeveloper.com/manarina/) | Existing catalogue, unit/layout navigation and payment options | Preserve current page pending approved project-specific evidence |

Private Search Console landing-page/query analysis informed selection; no authenticated numbers or inspection observations disclosed here.

## Implementation
Existing Armas residence overview initially described architecture and unit mix without guidance on comparing layouts. A narrowly scoped WordPress output snippet replaced exactly one paragraph with project-specific text naming Armas by Zenith, describing layout comparison by room arrangement and balcony space, and encouraging buyers to request current availability, dated progress, expected handover information and written terms. The contextual link reuses the existing published floor-plan PDF, opening in a new tab with noopener/noreferrer.

No new assertions about construction dates, inventory, price, or financing terms were introduced. No new URLs, redirects or cache adjustments.

## Rendered QA
- One replacement paragraph with marker `zenith-armas-buyer-context` observed on normal URL in an authenticated browser.
- Original title: Armas by Zenith | Dubai South Apartments.
- One H1: Armas.
- Self-canonical and index/follow preserved.
- Embedded availability/financing tool remained present.
- Manarina not edited.
- PDF destination content/download, full mobile UI and independent anonymous delivery not tested.
- Dated construction evidence pending project-team approval.

## Measurement
Compare equivalent 28-day windows after recrawl/measurement maturity: project page clicks and impressions, query mix (branded versus relevant non-branded), CTR and average position; separately measure successful enquiries in authorized Analytics/CRM. Do not infer traffic uplift from implementation or indexability. No new private inspection findings or metrics published. No rankings or competitor keyword volume claimed.

## Next
Build an approved project-specific construction progress evidence library and publish dated, factual updates on the existing project pages; then measure incremental search visibility.
