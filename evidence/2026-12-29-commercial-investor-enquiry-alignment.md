# Commercial real estate investor and B2B enquiry alignment

**Date:** 29 December 2026 (Dubai)  
**Status:** implemented and Google live-tested  
**Page:** https://zenithdeveloper.com/dubai-commercial-property-developers/

## Finding

The commercial investor guide already included asset-specific due diligence, project examples and partnership navigation. Its bottom-of-page shared lead form still used residential wording (home, residence, bedrooms), creating a mismatch with the commercial investor and business visitor. The investor assessment section also lacked a worked lease-income example.

## Implementation

- Add an explicitly illustrative first-year rent example deducting a rent-free period and owner-paid operating expenses, excluding financing, tax, capital expenditure and other costs. It is not market data or a forecast.
- Add a contextual anchor to the existing enquiry section.
- Change the shared enquiry's visible heading, introduction, form title, helper text and requirements placeholder to commercial and partnership language; instruct visitors to select the existing general option if applicable.
- Preserve form field names, existing project/payment option values, existing submission handler and page metadata. No new project availability is asserted.

A scoped `the_content` filter at priority 999 is limited to the main query/loop of page 9062, excludes admin and feed, and requires exactly one occurrence of each replacement phrase. The other tested strategy page retained its previous content and did not receive commercial-only enquiry copy. Roll back by deactivating **Zenith commercial investor – lease example and enquiry relevance**.

## Before and after

| Element | Before | After |
| --- | --- | --- |
| Form headline | Tell us about your next home | Tell us about your commercial property requirements |
| Requirement prompt | Bedrooms, budget or a question | Asset type, location, approximate area, budget or question |
| Initial investor assessment | General lease and cost factors | Includes illustrative rent/incentive/expense comparison and enquiry anchor |

## Verification

| Test | Observed result |
| --- | --- |
| WordPress | Snippet created and activated |
| Rendered page | Example, enquiry anchor, commercial copy and placeholder verified |
| Submission controls | Existing project and plan values retained; form present |
| Page isolation | Strategy guide previously implemented content retained and commercial-only heading absent |
| Canonical and robots | Self-referencing canonical; index, follow |
| Google indexed inspection | URL is on Google |
| Fresh live test | 29 Dec 2026, 2:45 PM — URL available to Google; page can be indexed |
| Google-tested HTML | Exact investor example, enquiry anchor and form title/helper confirmed |

## Visitor journey

```mermaid
flowchart LR
    A[Commercial investment search] --> B[Asset and lease assessment]
    B --> C[Illustrative first-year income calculation]
    C --> D[Commercial enquiry context]
    D --> E[Existing lead form]
```

## Limitations

The form still has residential project and payment selections, with general options retained; a genuinely separate B2B routing and form configuration is a potential follow-up that requires workflow validation. No test submission was sent and delivery, conversion and ranking uplift have not been measured. The report intentionally excludes confidential analytics, credentials and personal data.

[Page-specific PHP implementation](../implementation/2026-12-29-commercial-investor-enquiry-alignment.php).
