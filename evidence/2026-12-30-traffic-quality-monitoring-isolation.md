# Traffic quality — monitoring isolation and staff exclusions
**Date:** 2026-12-30 (Dubai)

## Verified finding
A read-only review of the site's WP Statistics visitor reports confirmed that deliberately labeled synthetic browser monitoring is included in recorded page views. The campaign identifies a monitoring service, not an organically acquired human visitor. This explains at least part of the disproportionate page-view growth; it does not establish the proportion of all traffic attributable to tests.

## Production configuration
In WP Statistics → Settings → Filtering & Exceptions:
- Administrator exclusion was already enabled and was preserved.
- Enabled exclusions for logged-in Editor, Author, Contributor, SEO Manager and SEO Editor roles (internal editorial activity).
- Preserved normal tracking for anonymous visitors and subscribers.
- Added narrowly scoped monitoring-service user-agent tokens for Checkly (case variants) to the previously blank custom bot exclusions.
- WordPress displayed a successful settings-save message, and the saved settings were re-read to verify the changed role states and explicit monitoring token.

The user-agent rule excludes requests only where the configured token matches. Existing synthetic browser checks may present a standard browser user-agent, so the confirmed monitoring campaign is not yet proven excluded. The monitor account required separate authentication; its configuration was not modified. Source-side correction should explicitly mark the browser or suppress analytics collection while retaining uptime and functional assertions. Validate with one bounded labeled monitoring run and one normal control visit; verify GA4 independently before claiming end-to-end isolation.

## Safeguards
No broad IP/country exclusions, visitor deletion, reset of analytics, global tracking disablement, new plugins, or monitoring schedule changes. Historical reports remain intact. No claim of search ranking or traffic growth; measure genuine search clicks and qualified enquiries separately.

## Reference
- [WP Statistics filtering and exceptions](https://wp-statistics.com/resources/filtering-exceptions-settings/)
- [WP Statistics campaign tagging](https://wp-statistics.com/resources/track-utm-parameters/)
- [Checkly browser check overview](https://www.checklyhq.com/docs/detect/synthetic-monitoring/browser-checks/overview/)

Public evidence deliberately excludes traffic counts, personal/visitor identifiers, account details, credentials, and private screenshots. No PHP implementation was required for the native settings change.
