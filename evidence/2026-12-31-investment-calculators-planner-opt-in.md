# Investment calculator usability and planner opt-in

Date: 31 December 2026 (Dubai).
- https://zenithdeveloper.com/dubai-property-rental-yield-calculator/
- https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/

## Diagnosis
Broad property investment search visibility rose while average rank and clicks declined. Existing linked calculators offer distinct useful investor tools. Both calculators had correct documented scenario outputs, but at a 390px emulated viewport, keyboard navigation from their cross-tool links opened an automatic property planner, interrupting the related guidance. Confidential query metrics excluded.

## Correction
Append both exact calculator paths to the existing automatic trigger exclusion array. Add one voluntary budget-planner CTA beside each existing related tool link, guarded by pathname and a single ID. Existing calculation logic, inputs, formulas, lead handling, previous route exclusions and shared footer behavior unchanged. Saved code matched prepared code exactly.

## Verified in live 390px Chrome emulation
- Rental yield: 15% vacancy with existing illustrative inputs returned 5.05% net yield and AED 53,000 annual net operating income. Related-link keyboard navigation reached 61% scroll with no planner modal.
- Purchase cost: 4% buyer-paid registration assumption with existing illustrative inputs returned AED 1,064,500 total and AED 64,500 additional costs. Related-link keyboard navigation reached 70% scroll with no planner modal.
- One explicit budget CTA on each page; keyboard activation opened planner; close restored focus on both pages. No document horizontal overflow.
- Both URLs already indexed. Google live tests 11:24 Dubai: available to Google and indexable. Tested HTML on both contained CTA identifier and calculator-specific selectors.
- No personal data input or enquiry submission.

## Limits
Illustrative calculations are verification scenarios, not market estimates or official fee quotes. Signed-in emulation, not physical-device or anonymous tests. No lead delivery, full planner calculations, query ranking or organic growth claim. No private analytics, credentials or personal details are included.

[Scoped implementation patch](../implementation/2026-12-31-investment-calculators-planner-opt-in-patch.md)
