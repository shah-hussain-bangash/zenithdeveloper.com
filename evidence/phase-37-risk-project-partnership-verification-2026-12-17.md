# Phase 37 — Risk, project comparison and partnership guides
**Date:** 17 December 2026 (Dubai)  
**Website:** https://zenithdeveloper.com/  
**Status:** Three live pages updated and browser verified.

A separate reversible WordPress content filter scoped to the three specific pages was activated. Original widget text and paragraph count must match before replacing content; no earlier snippets or page records changed. [Implementation source](../implementation/phase-37-risk-project-partnership-intent.php).

| Live page | H1 before | H1 after |
|---|---|---|
| [Risk guide](https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/) | Safe Property Investment in Dubai UAE \| Secure & High ROI Real Estate Opportunities | Property Investment Risks in Dubai: Due Diligence and Safety Checklist |
| [Project comparison](https://zenithdeveloper.com/top-investment-projects-in-dubai/) | Investment Projects in Dubai: How to Compare | unchanged |
| [Partnership guide](https://zenithdeveloper.com/property-investment-partnership-in-dubai/) | Property Investment Partnership in Dubai: High ROI Opportunities | Property Investment Partnerships in Dubai: Structures, Terms and Risks |

## Verified new H2s
- How can investors assess property investment risks in Dubai?
- What should a property investor verify before committing?
- How should buyers compare luxury investment projects?
- What is a property investment partnership in Dubai?
- What terms and risks should development partners compare?

## Observed post-release checks
| Check | Risk | Projects | Partnership |
|---|---:|---:|---:|
| H1 count | 1 | 1 | 1 |
| New content sections | 2 | 2 | 2 |
| New paragraphs | 4 | 4 | 4 |
| New internal anchor placements | 3 | 3 | 2 |
| Self-canonical | yes | yes | yes |
| Index/follow | yes | yes | yes |
| Horizontal overflow at 943px | 0 | 0 | 0 |

Each guide now contains a contextual link to the primary [investment overview](https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/). The risk page also links to strategies and project comparisons, the project comparison page also links to luxury and risk, the partnership page also links to risk. Anchor placements verified in the live DOM, not fresh HTTP target tests.

## Remaining work and rollback
Risk and project-comparison metadata retained. The partnership SEO title still reads "Property Investment Partnership in Dubai - High ROI 2026" and its description remains promotional; revise in a future phase to align with the new main heading. Other legacy sections and table-of-contents alignment have not been fully verified. Mobile, signed-out preview, HTTP target checks, Google recrawl, ranking and CTR outcomes remain unverified. No hosting, caching, plugin configurations, sitemap, redirect or canonical changes. No authenticated search metrics published, no claims of guaranteed returns or ranking gains.

Rollback: deactivate the named Phase 37 content snippet only. Earlier content is preserved.