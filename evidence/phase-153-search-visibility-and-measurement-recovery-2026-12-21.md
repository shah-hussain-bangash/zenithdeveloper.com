# Phase 153 — Search visibility and measurement recovery

**Date:** 21 December 2026 (Dubai)  
**Status:** Diagnostic verified; production deployment and conversion attribution blocked.

## Verified observations

- Accessed the correct Zenith Developer URL-prefix property in Google Search Console; reviewed the three-month web search report (20 September–19 December 2026) and the latest 28-day report (22 November–19 December 2026). Sorted the 28-day query table by impressions to identify opportunities. Several high-visibility non-brand investment and developer-comparison queries recorded no clicks. No query-level position assessment was completed in this phase; low CTR must be distinguished from low rankings before selecting changes.
- The overview reports both indexed and excluded URLs; the exclusion count is not itself a defect count. Core Web Vitals field report showed no data; historical Lighthouse lab results remain separate.
- WordPress Site Kit displayed Analytics connected, an inserted tracking snippet, exclusion of logged-in users, enabled plugin conversion tracking and insufficient permissions to view analytics data. The open Analytics tab pointed to a different property ID than the Site Kit connection. This does not establish that either property is incorrectly collecting data. The Analytics tab read was blocked by a browser security check; no property-level data stream or lead event verification was completed.
- WordPress displayed a session-expired notice. No production edits, tag changes, permission changes, new referrals, indexing requests or new Google Analytics events were made.
- Public evidence intentionally omits newly observed private report totals, query metrics, identifiers, account email addresses, raw admin screenshots and visitor-level data.

## Prioritized execution backlog

| Priority | Workstream | Evidence and next acceptance gate |
|---|---|---|
| P0 | Restore WordPress session | Sign in using existing authorized account; inspect exact original pages before editing. |
| P0 | Measurement integrity | Confirm Site Kit-connected GA4 property and web stream are the intended production destination; verify normal non-admin page view in the matching property; ensure no duplicate tags. Obtain owner approval before changing configuration or access. |
| P1 | Calculator discovery | Deploy [Phase 151](../implementation/phase-151-investment-calculator-inbound-links-draft.md) after checking for duplicate links. Validate both destinations, source title/H1/canonical/schema and mobile/desktop layout. |
| P1 | Non-branded query recovery | Map investment and developer comparison queries to existing canonical landing pages; review query-level average position, impressions and CTR; prioritize positions 4–20 and weak CTR. Preserve recent Phase 142–144 title edits during the observation window. |
| P1 | Independent referrals | Follow the verified [Phase 152](phase-152-external-referral-opportunities-2026-12-21.md) and Phase 145 research. Obtain specific outreach approval; validate any actual acquired links, editorial relevance and referral sessions. |
| P1 | Index coverage | Reconcile current sitemap entries with GSC exclusions; distinguish valuable canonical URLs from intended redirects, duplicate and noindex URLs. Validate only actual fixes. |
| P1 | Mobile performance | Run reproducible staged tests; compare median lab measurements and visual/function regressions, including inquiry form. Retain rollback; avoid repeating failed Phase 138/140 experiments without new evidence. |
| P2 | AEO/GEO and local discovery | Verify answerable buyer questions, authoritative sources, clear project facts and accurate structured data. Avoid unsupported ROI, rankings or guaranteed AI visibility claims. |
| P2 | Conversion tracking | Verify consent-respecting real contact intent versus successful enquiry events and deduplicated CRM-qualified leads. No fabricated sessions, automated clicks or test leads counted as acquired organic traffic. |

## Measurement and recruiter evidence

Use a matched **pre/post 28-day** window and preserve web-search type, property, query filters and device/country scope. Segment brand vs non-brand. Record clicks, impressions, CTR (clicks / impressions), average position, valid canonical indexing, organic landing sessions, verified leads and qualified lead rate once correct GA4/CRM attribution is established. Report absolute and relative deltas when denominators are nonzero; annotate deployment dates, seasonality, and recrawl/measurement limitations. Do not compare a 28-day total with three-month totals. Keep approved public metrics separate from private exports.

For each production release, preserve exact change/source, canonical URL, before/after validation, rollback instructions, Google live-test result (if performed), and outcome check after a sufficient observation window. Only mark a deployment complete when independently verified. Only claim traffic uplift when a matched-period result supports it.

**Outcome:** Search diagnostic and measurement blocker identified. Phase 151 remains prepared, not deployed. No measured ranking/organic traffic growth attributable to this phase.
