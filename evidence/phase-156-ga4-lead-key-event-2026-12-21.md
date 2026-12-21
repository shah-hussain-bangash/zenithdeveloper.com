# Phase 156 — GA4 production stream and lead key event

**Date:** 21 December 2026 (Dubai)  
**Status:** Production GA4 property/stream verified; existing dedicated lead event marked as key event and verified in key event list.

## Verified before and after

- The initially open Analytics dashboard was for a different website. Used the account/property picker and exact Site Kit-connected property ID to open Zenith Developer's existing property. A stalled load was resolved by one reload.
- GA4 Admin > Data streams confirmed the existing stream URL matches https://zenithdeveloper.com, its measurement ID matches the earlier observed WordPress Site Kit setting, enhanced measurement is enabled, and data collection was active within the preceding 48 hours. The dashboard showed Zenith Developer page titles.
- GA4 Admin > Events initially listed only the built-in purchase key event, without stream data. Recent events contained `submit_lead_form` on the correct web stream as well as `contact_link_click`, `form_start` and `form_submit`.
- Marked only the existing `submit_lead_form` as a key event (no new tag, event creation or website code). Opening the Key events tab verified the starred/pressed status and correct stream. Preserved the default purchase key event. Ordinary contact clicks and generic form activity were not marked as key events.
- [Google Site Kit lead-generation documentation](https://sitekit.withgoogle.com/documentation/features/site-goals/) identifies submit_lead_form as a lead-generation event; [plugin conversion tracking](https://sitekit.withgoogle.com/documentation/features/plugin-conversion-tracking/) documents supported plugins. Not all site forms necessarily use supported plugins.
- GA4's Search Console links table for this property showed no existing links. Linking the exact Search Console URL-prefix property to the existing stream is proposed separately with owner approval.

## Verification boundaries and next gates

The Analytics UI confirms prior event reception and saved key-event classification. It does not independently establish that every event corresponds to a successful CRM lead; no test submission, DebugView success test, deduplication check, or lead-to-CRM reconciliation was performed. No duplicate tracking tag was added or changed, no form contents or personal data were transmitted, and no newly observed private metrics or property identifiers are published.

1. Test successful and invalid form journeys in a controlled QA workflow without counting test leads as acquisition; confirm one event per success, zero for failed validation, and no personal data in Analytics parameters. Verify plugin coverage.
2. Separate contact intent from submitted leads and CRM-qualified leads. Use verified organic source/medium and landing page reports; exclude known QA/automated traffic where appropriate and do not assume every event represents a genuine visitor.
3. Compare matched 28-day periods only after activation and adequate data. No actual conversion uplift is claimed.
4. Rollback: unstar only the newly marked submit_lead_form key event if validation reveals a fault; preserve measurement ID, stream and other existing events.
