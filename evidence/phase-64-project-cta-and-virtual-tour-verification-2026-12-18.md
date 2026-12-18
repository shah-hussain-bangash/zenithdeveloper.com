# Phase 64 — Project CTA, brochure and virtual tour verification

18 December 2026 · Zenithdeveloper.com

## Results

- All seven tested asset URLs presented the exact requested URL and `application/pdf` document MIME type in the browser. Navigation wait timed out for these PDF viewers; HTTP response codes, complete downloads and document contents were not verified.
- Armas virtual tour: loaded panorama and canvas, zoom and fullscreen controls and keyboard guidance present. H1, self-canonical and index/follow observed. No panorama interaction tested.
- Responsive tour measurements: 5/5 body/root checks fit available viewport; canvas 400px high.

| Viewport | Available | Body | Root | Canvas |
|---:|---:|---:|---:|---:|
| 320 | 320 | 320 | 320 | 320 |
| 390 | 390 | 390 | 390 | 390 |
| 768 | 768 | 768 | 768 | 600 |
| 1025 | 1025 | 1025 | 1025 | 600 |
| 1440 | 1440 | 1440 | 1440 | 600 |

## Brochure and floor-plan assets

- [J1-Catalog-1.pdf](https://zenithdeveloper.com/wp-content/uploads/2025/09/J1-Catalog-1.pdf) — PDF MIME observed
- [J1-catalog-UP.pdf](https://zenithdeveloper.com/wp-content/uploads/2025/09/J1-catalog-UP.pdf) — PDF MIME observed
- [Specifications.pdf](https://zenithdeveloper.com/wp-content/uploads/2025/09/Specifications.pdf) — PDF MIME observed
- [Armas-Digital-Cataloge.pdf](https://zenithdeveloper.com/wp-content/uploads/2026/10/Armas-Digital-Cataloge.pdf) — PDF MIME observed
- [catalogue.pdf](https://www.zenith-investment.com/documents/armas/catalogue.pdf) — PDF MIME observed
- [layouts.pdf](https://www.zenith-investment.com/documents/armas/layouts.pdf) — PDF MIME observed
- [catalogue.pdf](https://www.zenith-investment.com/documents/manarina/catalogue.pdf) — PDF MIME observed

## CTA verification

- Armas and Manarina visible enquiry links use an existing `#zp-live` target; legacy enquiry targets also present. Shared contact page `#zb-enquiry` fragment exists, but a form was not found in the checked target and full contact functionality remains unverified.
- J1 desktop registration opened visible dialog with a form. No personal data was entered and no form was submitted. Mobile booking trigger and target exist; click interaction was not verified.
- J1 responsive brochure links use different PDFs on desktop and mobile; both presented PDF MIME. No assumption made that brochure contents match.
- A hidden legacy brochure placeholder uses `#` and has no identified popup trigger; hidden at 390, 768 and 1440px. Retained until intended destination confirmed.

## Change decision and limitations

No confirmed visible broken asset destination was found. No live site edits made; no cache, plugin, hosting or security configuration changes. Signed-in browser observations do not establish anonymous page parity. No ranking, indexing, Core Web Vitals or conversion outcome claimed. Previous provisional 86% readiness estimate unchanged; not independently retested.

Next: verify J1 mobile booking and the shared contact/enquiry interface without submitting personal information, then continue broader compliance and usability checks.

[Machine-readable observations](phase-64-project-cta-asset-verification-2026-12-18.json)
