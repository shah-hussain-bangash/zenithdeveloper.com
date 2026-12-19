# Phase 107 — Organic lead measurement readiness

**Date:** 19 December 2026  
**Status:** Readiness audit completed; event configuration and end-to-end validation pending verified property access.

## Objective
Connect organic landing-page performance with measurable buyer actions and CRM-qualified leads, rather than reporting traffic volume as commercial success.

## Public website observations
- The existing homepage contains a Google tag supplied through Site Kit; preserve its configuration rather than add a competing tracker.
- The rendered homepage contains telephone, email and WhatsApp links, enquiry forms and WordPress form integration.
- These UI surfaces are measurement candidates, not proof that any particular event is collected.
- Preserve administrator exclusion and consent settings; no test enquiries were submitted.

## Measurement specification (proposed, not deployed)
| Signal | Candidate event | Meaning | Validation |
|---|---|---|---|
| Telephone link activation | phone_click | Contact intent | Controlled link test; not a completed call |
| WhatsApp link activation | whatsapp_click | Messaging intent | Controlled link test; not a delivered message |
| Email link activation | email_click | Contact intent | Controlled link test; not a sent email |
| Successful enquiry completion | generate_lead | Confirmed form success | Verified success callback, once per submission; coordinate a labelled test |
| Qualified buyer lead | CRM-qualified lead | Genuine qualification | Match CRM source, avoid duplicate counting |

Use the existing consent-aware Google tag, inspect events first, reuse existing equivalent events where present, distinguish micro-conversions from successful lead submissions, and exclude raw names, phones, email addresses, messages, full query strings and other personal data from event parameters. Do not use a button click or form start as a confirmed lead.

## Implementation gate
The matching Analytics property could not be verified using available access. No new tag, event, property, association, plugin or cache changes were made. No private analytics figures, identifiers, screenshots or inspection results are published here. Before implementation, confirm the correct active property/domain and measurement ID, existing event inventory and permission. Then test event collection without sending unintended live enquiries and verify key events and organic channel/landing-page reports.

## Reporting
Track matched 28-day periods: Search Console clicks and impressions; GA4 organic sessions and engaged sessions; successful enquiries; qualified CRM leads. Keep acquisition, contact intent, lead completion and qualification separate. No traffic or conversion improvement claimed.

![Organic lead measurement architecture](phase-107-organic-lead-measurement.svg)
