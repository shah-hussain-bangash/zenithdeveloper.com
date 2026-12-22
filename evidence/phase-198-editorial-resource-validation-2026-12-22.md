# Phase 198 — Editorial resource validation

Date: 22 December 2026 (Dubai)  
Site: https://zenithdeveloper.com/  
Related work: [Phase 197 independent backlink opportunity audit](phase-197-independent-backlink-opportunities-2026-12-22.md)

## Scope
Validate public editorial opportunities and the user-facing educational resource proposed for those audiences. This report uses public-source research and a functional test of the public website only.

## Public editorial relevance

| Publication | Existing coverage | Official editorial contact source | Proposed reader benefit |
|---|---|---|---|
| Emirates 24/7 | [Dubai buyer/renter survey, 29 October 2026](https://www.emirates247.com/business/dubai-property-survey-2026-46-of-buyers-expect-prices-to-rise-and-45-of-renters-are-considering-buying/7231) | [Official Contact Us / Editorial section](https://www.emirates247.com/contact-us-1.131) | Help renters considering ownership distinguish the negotiated price from total acquisition costs. |
| What's On | [Additional upfront costs for Dubai property buyers, 26 January 2025](https://whatson.ae/2025/01/dubai-property-buyers-may-now-need-to-pay-6-per-cent-extra-upfront/) | [Official Contact Us / Editorial section](https://whatson.ae/contact-us/) | Explain the distinction between a whole-property acquisition budget and a mortgage down payment. |

Both contact pages list an editorial mailbox separate from commercial advertising. Emirates 24/7's editorial mailto was confirmed on the rendered public contact page; What's On's editorial mailbox was available on its official contact page. Relevance is a qualitative assessment, not a domain-authority metric or endorsement.

## Linkable public resource

[Dubai Property Purchase Cost Calculator](https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/)

Public-page inspection confirmed the calculator, adjustable cost inputs, calculation formula, limitations and contextual links to further investment resources. It references the [Dubai Land Department property sale registration service](https://dubailand.gov.ae/en/eservices/property-sale-registration/). The government page lists a 2% seller fee and a 2% buyer fee for that service, as well as other applicable charges. A buyer's agreed payment share may differ; the calculator is a scenario tool rather than an authoritative fee quote.

### Functional browser verification

| Hypothetical inputs / results | Default case | Alternative case |
|---|---:|---:|
| Agreed property price | AED 1,000,000 | AED 1,000,000 |
| Buyer registration share assumption | 2% | 4% |
| Brokerage assumption (including applicable VAT) | 2% | 2% |
| Administration assumption | AED 4,500 | AED 4,500 |
| Other upfront costs | AED 0 | AED 0 |
| Observed total additional costs | AED 44,500 | AED 64,500 |
| Observed total purchase cost | AED 1,044,500 | AED 1,064,500 |
| Observed additional costs as percentage of price | 4.45% | 6.45% |
| Outcome | PASS (default rendered result) | PASS (edited registration field and clicked Calculate; result matched the formula) |

Formula: price × (registration percentage + brokerage percentage) / 100 + administration + other upfront cost; add this result to the price for total acquisition cost.

These are synthetic test cases, not purchase recommendations or fee quotations. They do not establish performance for all possible calculator inputs. No enquiry form submission was needed.

## Editorial quality and measurement
- Offer an optional reader-useful educational resource, with the developer affiliation transparent.
- Keep regulatory references official and distinguish hypothetical assumptions from actual transaction-specific charges.
- Do not imply guaranteed returns, editorial approval, or a backlink in exchange for consideration.
- Verify any eventual public backlink by inspecting the actual destination, link attributes and redirect behavior. Monitor qualified referral visits and organic landing page performance separately.
- This resource validation does not prove a backlink placement, referral-traffic increase, ranking improvement or conversion lift.
