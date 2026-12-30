# Organic traffic priority — visible portfolio and Armas buyer routes

**Verified:** 30 December 2026, Dubai time  
**Source pages:** [Zenith portfolio](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/) (5108) and [Armas](https://zenithdeveloper.com/zenith-armas/) (12041).

## Discovery gap

These existing organic landing pages already had offer and calculator links in menu markup; the browser's normal rendered view did not display those particular links. The portfolio also already linked the broad investment guide and buyer checklist. The improvement therefore adds a small contextual route near the portfolio's buyer comparison and Armas's payment-plan introduction, rather than duplicating the wider investment guidance.

| Origin | New visible destination |
|---|---|
| Portfolio buyer answer | [Off-plan homes and payment options](https://zenithdeveloper.com/zenith-off-plan-offer/) |
| Portfolio buyer answer | [Property purchase cost calculator](https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/) |
| Armas payment options | [Off-plan homes and payment options](https://zenithdeveloper.com/zenith-off-plan-offer/) |
| Armas payment options | [Property purchase cost calculator](https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/) |
| Armas payment options | [Dubai South investment property guide](https://zenithdeveloper.com/investment-properties-in-dubai-south/) |

The new links are standard same-tab anchors. Both pages ask users to confirm the dated unit-specific written terms. The calculator is an acquisition-cost tool, not a financing quotation. No project price, plan values, inventory, forms, buttons or contractual terms were changed.

## Production verification

| Check | Portfolio | Armas |
|---|---|---|
| Exact scoped marker | 1 | 1 |
| Visible new links | 2 | 3 |
| Other page's marker | 0 | 0 |
| Original title | Preserved | Preserved |
| Canonical and robots | Self, index/follow | Self, index/follow |
| Existing buyer answer | Preserved | Payment schedule link preserved (#zp-live) |
| Existing payment caveat | Not modified | Preserved |

The related Manarina page had neither new marker and retained its title and self canonical. The offer page and purchase cost calculator were separately rendered and confirmed as existing destinations; the Dubai South guide was verified earlier in the same daily work. Fresh Google live URL inspection remained deferred because the daily quota was reached earlier. Anonymous-cache, click tracking and lead submission were not separately tested.

```mermaid
flowchart LR
 A[Portfolio discovery] --> C[Off-plan payment options]
 B[Armas project entry] --> C
 A --> D[Purchase cost calculator]
 B --> D
 B --> E[Dubai South buyer guide]
 C --> F[Written unit-specific terms]
 D --> F
 E --> F
```

[One scoped PHP implementation](../implementation/2026-12-30-organic-traffic-visible-portfolio-armas-buyer-links.php) branches on page ID 5108 or 12041, checks precisely one existing paragraph and aborts unchanged when an anchor is absent or marker already present. Roll back by deactivating **Traffic priority – visible portfolio and Armas buyer routes (5108, 12041)**.

## Measurement

Monitor organic landing clicks, destination discovery, relevant internal navigation and qualified enquiries over complete comparable periods, allowing for search reporting lag. This is a user-navigation and discoverability improvement, not evidence of increased Google rankings or visits. No confidential analytics, private query metrics, personal data or credentials included.
