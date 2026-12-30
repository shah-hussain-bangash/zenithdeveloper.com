# Commercial property and institutional mandate routing — 30 December 2026

## Scope
- [Commercial property developers](https://zenithdeveloper.com/dubai-commercial-property-developers/) — page 9062.
- [Real estate investment partnerships](https://zenithdeveloper.com/real-estate-investment-partnership/) — page 9131.

Search Console review indicated concentrated commercial search visibility on the commercial landing page, rather than sufficient evidence to justify redirects or canonical consolidation. Both pages had previously improved content and tailored enquiry forms. The institutional page retained a keyword-heavy project collaboration widget; the commercial page had repetitive brief guidance and could more clearly distinguish acquisition from development participation.

## Implementation
- Commercial title aligns commercial property investment and developer research; institutional title emphasizes partnership mandates. Updated matching description, Open Graph and Twitter metadata.
- Replace one redundant commercial paragraph with a concise acquisition-versus-co-investment route and direct institutional guide link.
- Replace the institution page's legacy widget and heading with mandate, project selection and governance guidance plus a link back to the commercial guide.
- Preserve project-specific qualifications, pre-existing enquiry fields, canonical URLs and index directives. No redirect or noindex was introduced.
- Page-conditional output filter, exact anchors, idempotent marker and rollback to original HTML if required anchors fail.

```mermaid
flowchart LR
  A[Commercial property guide] --> B[Acquisition evidence]
  A --> C[Institutional partnership guide]
  C --> A
  C --> D[Mandate and project due diligence]
  B --> E[Commercial enquiry]
  D --> F[Partnership enquiry]
```

## Verification
| Check | Commercial | Institutional |
| --- | --- | --- |
| Public title and description | Updated | Updated |
| Open Graph title | Updated | Updated |
| Revised content and links | Present | Present |
| Canonical | Self-referencing | Self-referencing |
| Robots | Index, follow | Index, follow |
| Existing tailored enquiry prompt | Retained | Retained |
| Indexed status | URL is on Google | URL is on Google |
| Google live test | Available and indexable | Available and indexable |
| Tested HTML | Revised acquisition routing content present | Revised institutional mandate content present |

Google live tests observed 30 December 2026 at 9:02 AM UAE. The unrelated development funding page retained its own title and enquiry prompt and contained no new marker.

## Rollback and outcome measurement
Deactivate only the named two-page snippet if rollback is necessary; native Elementor content was not modified. Revalidate after source changes. Monitor search impressions, clicks, landing-page attribution, query intent and genuine qualified enquiries after recrawl. No ranking lift or lead-delivery result is claimed; no enquiry was submitted. Confidential analytics, credentials and personal data are excluded.
