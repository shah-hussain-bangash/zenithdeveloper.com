# Phase 336 — Developer comparison intent and CTR recovery

Date: 2026-12-28 (Dubai).

## Findings
Search Console's 28-day comparison shows the historical 2025 developer selection page lost clicks, impressions and average ranking position. The newer 2026 guide gained impressions and improved average position but still lost clicks. Both appeared for overlapping developer comparison searches; overlap is not proof of causal cannibalization.

The 2025 page explicitly labels its selection as historical and not an independent or official ranking. Its existing links direct readers to the newer 2026 editorial guide. The 2026 guide displays a 28 December update date and contains alphabetical developer profiles, source links, buyer comparison checks and publisher disclosure. No further edits were made to the freshly updated 2026 guide.

## Implementation
Target: https://zenithdeveloper.com/dubais-top-20-selected-developers/
A reversible page-scoped WordPress snippet was activated:
- Title and social title: Top 20 Dubai Property Developers (2025 Archive) | Zenith
- Description: Browse the 2025 editorial selection of 20 Dubai developers. For newer project examples, buyer checks and official source links, see the linked 2026 guide.
- H1: Top 20 Selected Dubai Property Developers — 2025 Archive
- Contextual request-current-written-project-details link points directly to /contact/#zr-enquiry.
- The historical disclosure, existing five links to the 2026 guide, self-canonical and index/follow directives were preserved. No redirects or noindex changes.

## Verification
WordPress confirmed activation. Reloaded public page showed the revised title, description, Open Graph and Twitter title, H1 and enquiry target. Google URL Inspection reported the archive indexed; a fresh live test at 1:16 PM Dubai time found the URL available to Google and page eligible for indexing. Google's displayed tested HTML confirmed the new title and description; the H1 was confirmed in the live rendered page, not in the displayed Google HTML. No lead submission or blanket indexing request was made.

## Measurement and rollback
Retain the updated current guide and monitor query/page attribution, clicks and CTR over a complete follow-up window. No claim of ranking or traffic recovery yet. Deactivate only the dedicated Phase 336 rule if rollback is required.

Sanitized evidence: no private Search Console metrics or account identifiers, credentials, screenshots, or admin data.
