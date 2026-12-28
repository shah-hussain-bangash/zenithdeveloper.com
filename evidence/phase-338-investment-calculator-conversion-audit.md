# Phase 338 — Investment search and calculator conversion audit

Date: 2026-12-28 (Dubai).
Target: https://zenithdeveloper.com/best-dubai-property-for-investors-uae/

## Verified findings
The current 28-day Search Console comparison showed substantially more impressions, fewer clicks and a weaker average position for the investor comparison page. Its main investment queries had zero clicks during the latest window. Private report counts are omitted.

The public page shows a 26 December update date and has a descriptive title, self-canonical, worked comparison, clear risk qualifications, two calculator links and an existing visible local enquiry section with a form. Preserve the freshly updated metadata and content rather than make another immediate title change.

## Functional test evidence
- Purchase cost calculator: https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/
  - Hypothetical price AED 900,000, registration 2%, brokerage 2%, administration AED 4,500, other AED 0.
  - Observed total AED 940,500, additional costs AED 40,500, matching formula.
- Rental yield calculator: https://zenithdeveloper.com/dubai-property-rental-yield-calculator/
  - Hypothetical price AED 1,000,000, one-time costs AED 50,000, annual scheduled rent AED 80,000, vacancy 15%, expenses AED 15,000.
  - Observed gross rental yield 8%, net operating income AED 53,000, net operating yield 5.05%, matching formula.
These are calculator tests, not actual property quotes, visitor traffic, or financial forecasts.

## Pending conversion correction
Two exact contextual links, "Request current project-specific information from Zenith" and "Request current written project information", currently lead to the separate /contact/ page. Proposed change: page-scoped replacement of those two hrefs only with #zenith-enquiry (existing local buyer enquiry form). Preserve all other links and form behavior. This is a conversion-path improvement, not a demonstrated broken form.

The browser connection timed out during WordPress editor access, reset, and returned to the WordPress login form on reconnection. No production change was attempted or published. Fresh Google live retrieval and post-deployment link verification remain pending authenticated access.

No lead submission, indexing request, or traffic gain claimed. Sanitized public evidence only; no private metrics, credentials, account details or screenshots.
