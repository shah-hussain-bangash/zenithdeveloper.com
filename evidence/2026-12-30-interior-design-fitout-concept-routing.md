# Interior design services, fit-out scope and concept routing — 30 December 2026

## Scope
- [Luxury interior design services Dubai](https://zenithdeveloper.com/luxury-interior-design-services-dubai/) — page 9806.
- [Modern luxury interior design concepts Dubai](https://zenithdeveloper.com/modern-luxury-interior-designs-dubai/) — page 10414.

Search-intent review identified concentrated visibility across the service hiring and concept inspiration pages. Existing titles, useful guidance and reciprocal links were already differentiated; both pages had generic residence-purchase enquiry copy. This update preserves titles and self-canonical directives, differentiates the body and enquiry journey, and leaves the third interior page untouched.

## Implementation
- Service page: distinguish concept design, detailed design, and fit-out/procurement responsibilities, deliverables, scope exclusions and approvals coordination. Request confirmation of the actual service scope and contracting entity instead of asserting service availability.
- Concept page: four practical worksheet fields for layout, material palette, lighting and constraints; route ready-to-commission users to the service guide and its enquiry section.
- Tailor both form headings, copy and optional message prompt; preserve project/payment choices and submission mechanism. Existing general sales routing retained; standalone interior enquiries are guided to Help me choose and Discuss my options.
- Exact original raw HTML anchors failed safely on initial activation. Revised implementation checks the verified Elementor widget IDs and expected text, returning original HTML if anchors drift or match counts are not unique. Idempotent, restricted to the two target page IDs.

```mermaid
flowchart LR
  A[Concept inspiration] --> B[Room-by-room concept worksheet]
  B --> C[Service scope guide]
  C --> D[Concept / detailed design / fit-out]
  D --> E[Qualified project brief]
```

## Observed verification
| Check | Services | Concept |
| --- | --- | --- |
| Revised public content | Three scope stages | Four worksheet fields |
| Enquiry route and prompt | Present | Present |
| Existing form fields | Retained | Retained |
| Titles and canonical | Retained, self-canonical | Retained, self-canonical |
| Robots | Index, follow | Index, follow |
| Search Console indexed status | URL is on Google | URL is on Google |
| Live Google test | Available and indexable | Available and indexable |
| Google-fetched HTML | Revised scope present | Revised worksheet present |

Both Google live inspections observed 30 December 2026, 9:37 AM UAE. The unrelated third interior page contained no new marker and retained its original enquiry prompt.

## Rollback and limitations
Deactivate only the named two-page snippet if rollback is needed. Native Elementor content was not edited. Revalidate after widget-source changes. No standalone interior service contract, actual lead delivery or traffic uplift was verified; no test enquiry submitted. Monitor actual organic query and page performance and qualified enquiries after recrawl. No confidential analytics, credentials or personal data included.
