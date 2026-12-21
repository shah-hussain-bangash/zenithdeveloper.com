# Phase 163 — Direct traffic quality investigation

**Date:** 21 December 2026 (Dubai)  
**Status:** strong source correlation verified; exact attribution remains unverified.

## Evidence and method

- Reopened the authorized production GA4 property and confirmed the previously surfaced Direct-session anomaly on 18 December.
- Inspected the existing third-party traffic-test dashboard in the authorized account. A campaign explicitly targets `https://zenithdeveloper.com/`, is active, and labels its delivery as Direct. Detailed daily delivery is available from 18 December, with high delivery on 18–20 December. Recorded page-depth data shows only one page per visit.
- Compared GA4 Traffic acquisition for 18–20 December against the immediately preceding equal-length 15–17 December window. Used the same session primary channel group, event filter `submit_lead_form` and dedicated key-event selection.
- GA4 Direct sessions increased sharply and dominated the later interval. Campaign-reported visits and GA4 Direct sessions were closely aligned in magnitude during the completed campaign days. Organic sessions declined in the short comparison. No dedicated lead-form events were recorded in either three-day interval.
- Direct engagement rate increased despite the one-page test-campaign pattern; engagement duration alone is not evidence of genuine customer intent.

## Interpretation and limitations

The active test campaign is a strong, corroborated explanation for a substantial share of the spike. Third-party delivered visits and GA4 sessions are not equivalent and the campaign uses UTC while GA4's reporting timezone was not independently verified. No session-level join, server log reconciliation, or exact count of synthetic GA4 sessions was established. The adjacent intervals have different weekdays, so do not infer a durable organic trend from them. A campaign's own reported traffic is not proof of independently verified human visitors.

## Measurement hygiene

- Do not count traffic-test delivery, anomalous direct sessions, manufactured engagement, or synthetic visits as organic growth, qualified leads or recruiter-facing SEO achievements.
- Seek owner approval before pausing or changing the existing active test campaign. For future legitimate testing, isolate it from production marketing measurement using a dedicated test environment/property, or explicitly identified test traffic and separate report segments.
- Preserve historical data; do not retroactively subtract campaign counts from GA4 totals or activate irreversible exclusion filters without validation.
- Monitor Search Console organic clicks/impressions, GA4 Organic Search sessions and CRM-confirmed enquiries with consistent matched periods. Track verified editorial placements and referrals independently.
- No campaign controls, Analytics tagging, production settings or data filters changed during this phase.

Public documentation omits new private analytics numbers, campaign account identifiers and personal data. No genuine organic uplift, earned backlink, or confirmed conversion claimed.
