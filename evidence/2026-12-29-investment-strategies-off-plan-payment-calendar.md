# Investment strategies: off-plan payment calendar and navigation

**Date:** 29 December 2026 (Dubai)  
**Status:** implemented and Google live-tested  
**Source:** https://zenithdeveloper.com/dubai-property-investment-strategies/  
**Destination:** https://zenithdeveloper.com/zenith-off-plan-offer/

## Finding

The strategy guide already had a decision worksheet, cost/yield calculators and a project-status section, but the short off-plan section lacked a practical payment-calendar method and direct navigation to Zenith's off-plan options. The separate project-comparison article already contained named-project content, so no duplicative rewrite was made.

## Implementation

Added guidance to record contractual payment dates and amounts, test delayed rental commencement, and request current written project terms. The internal link is a contextual same-tab HTML anchor rather than a new promotional block. The existing project comparison link, canonical, title, calculators and enquiry elements were retained. No new financial or return guarantee is made.

A narrowly scoped WordPress `the_content` filter runs at priority 999 for page 8350 only, excludes admin/feed/non-main-loop contexts, and requires one exact sentence match and no existing destination URL. Rollback: deactivate **Zenith investment strategies – off-plan payment calendar**.

## Verification

| Test | Result |
| --- | --- |
| WordPress | Snippet created and activated |
| Publicly rendered page | New guidance and one exact internal destination anchor confirmed after reload |
| Existing investment project guide link | Preserved |
| Existing calculator links | Present |
| Enquiry anchor and form elements | Present; no submission or delivery test |
| Canonical and robots | Self-canonical; index, follow |
| Google index inspection | URL is on Google |
| Fresh Google live test | 29 Dec 2026, 2:36 PM — URL available to Google; page can be indexed |
| Tested HTML | Exact payment calendar guidance, destination URL and original project guide anchor confirmed |

## Intended visitor journey

```mermaid
flowchart LR
    A[Property strategy search] --> B[Strategy guide]
    B --> C[Payment calendar and delay scenario]
    C --> D[Off-plan project options]
    D --> E[Request documented terms]
```

## Measurement and confidentiality

Accessibility and implementation are verified; no ranking, traffic or lead uplift is claimed. Review genuine organic search performance and qualified enquiries after sufficient time, using comparable periods. Confidential analytics, personal data and credentials are excluded.

[Reversible PHP implementation](../implementation/2026-12-29-investment-strategies-off-plan-payment-calendar.php).
