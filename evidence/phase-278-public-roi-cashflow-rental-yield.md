# Phase 278 — ROI, rental yield and cash-flow recovery

Date: 2026-12-23 (Asia/Dubai)

## Scope

A query-to-page review prioritized the established Dubai South ROI guide following loss of visibility. Its repetitive promotional copy included unsupported profitability, capital-growth and rental-income claims. The release replaces 39 targeted paragraphs with documented comparison criteria, clear definitions and illustrative arithmetic; it additionally improves two paragraphs on the existing rental-yield calculator. No new page, investment product or return guarantee was created.

## Public website evidence

| Page | Verified title | Canonical |
|---|---|---|
| [High ROI Projects in Dubai South](https://zenithdeveloper.com/high-roi-projects-in-dubai-south/) | High ROI Projects in Dubai South \| Compare Yield & Cash Flow | https://zenithdeveloper.com/high-roi-projects-in-dubai-south/ |
| [Dubai Property Rental Yield Calculator](https://zenithdeveloper.com/dubai-property-rental-yield-calculator/) | Dubai Property Rental Yield Calculator \| Gross & Net Yield | https://zenithdeveloper.com/dubai-property-rental-yield-calculator/ |

- ROI guide description: Compare Dubai South property ROI using rent, vacancy, expenses and purchase costs. See a worked net yield example, calculator links and project checks.
- Calculator description: Calculate Dubai property gross and net rental yield with rent, vacancy, purchase and operating costs. See estimated operating income and compare assumptions.
- Live marker count: 39 distinct `data-zenith-phase278="roi-01"` through `roi-39` on the guide, and `calculator-answer` plus `calculator-shortlist` on the calculator.
- New links connect the guide to the rental-yield and purchase-cost calculators, DLD data/project-status enquiry, strategies guide, Dubai South buyer guide, investment-risk guide, portfolio and contact. Calculator links back to the ROI guide and other relevant guidance.
- Qualified enquiry copy requests written project details and applicant preferences rather than promised results.
- The targeted legacy promotional claims were checked after deployment and no longer appeared in the selected paragraphs. This was not an audit of every claim elsewhere on the site.

## Functional calculator test

Existing illustrative public input values: AED 1,000,000 purchase price; AED 50,000 acquisition costs; AED 80,000 scheduled annual rent; AED 15,000 annual operating expenses.

| Vacancy | Gross yield | Net operating income | Net operating yield |
|---:|---:|---:|---:|
| 5% (initial and restored) | 8.00% | AED 61,000 | 5.81% |
| 15% (temporary test input) | 8.00% | AED 53,000 | 5.05% |

Arithmetic: annual rent after vacancy minus annual operating expenses, divided by purchase price plus acquisition costs. Gross yield uses scheduled rent divided by purchase price. Actual rendered results were observed after adjusting the vacancy input and restoring it. These are invented/illustrative figures, not market yields, return forecasts or investment recommendations. Financing, tax, resale and unplanned capital expenses are excluded. Calculation logic was not changed.

## Implementation and verification

One scoped WordPress snippet was activated. All 41 content replacements and both current titles/descriptions/canonicals were verified on the public rendered pages. Both URLs were already indexed and passed Google live retrieval; new HTML titles, descriptions and canonicals were observed in the retrieved HTML. This does not establish a ranking change, new indexing or post-release CTR improvement.

[Implementation evidence](../implementations/phase-278-roi-cashflow-rental-yield.php), commit 708548d4c0a78f966768c4bc61bc2583ef3e5fc5. Historical text is present in the source only as exact-match replacement keys, not as an endorsement. The transformations depend on exact source text and should be revalidated after future content edits.

## Evidence hygiene and remaining work

No private search/analytics data, authentication material, administrative screenshots, private account identifiers or leads are published. No form submission or artificial traffic test was performed. The related similarly named ROI guide requires its own query and content review before any canonical, consolidation or redirect decision. Monitor the target queries and pages over comparable post-release periods before assessing clicks, rankings, conversion recovery or AI citations.
