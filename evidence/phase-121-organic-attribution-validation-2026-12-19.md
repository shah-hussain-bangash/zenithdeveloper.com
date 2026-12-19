# Phase 121 — Organic acquisition to enquiry attribution (19 December 2026)

## Objective
Measure real search acquisition and distinguish contact intent from confirmed enquiries and qualified leads. Avoid duplicate tags, artificial visits and inflated conversion counts.

## Verified public-facing implementation evidence
- Project landing page: https://zenithdeveloper.com/zenith-j1/
- Read-only rendered DOM inspection found an existing Google tracking tag, visible WhatsApp, telephone and email routes, and a visible direct enquiry form. No contact was initiated and no test lead was submitted.
- The tracking tag was preserved. Existing destination identity and analytics access must be verified before any instrumentation is changed.
- No new tracking events, properties or links were deployed. The observed site state demonstrates availability of contact mechanisms, not successful delivery or measured conversions.

## Measurement architecture
| Layer | Measure | Acceptance criterion |
|---|---|---|
| Search acquisition | Search Console clicks, impressions, CTR, position | Matched, complete date windows and relevant landing pages |
| Site engagement | GA4 organic sessions and landing-page engagement | Existing web stream matches production tag |
| Contact intent | WhatsApp, telephone and email action | Distinct event definitions; no contact information or form values |
| Confirmed enquiry | Successful form acknowledgement | Verified successful outcome; deduplicated |
| Qualified lead | Authorized CRM outcome | Aggregate organic-source attribution only |

## Release gates
1. Obtain access to the existing matching property and confirm stream identity.
2. Inventory existing events and consent configuration. Do not install duplicate tags.
3. Approve a controlled QA method that avoids contaminating genuine reporting.
4. Verify successful enquiry events and record matched-period baseline.
5. Measure organic traffic and qualified leads separately; compare only comparable cohorts.

## Status
Read-only verification complete; instrumentation and performance measurement pending. No post-change traffic or conversion uplift claimed. Account-level findings, IDs, private metrics and private screenshots are intentionally excluded.
