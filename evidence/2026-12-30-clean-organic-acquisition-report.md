# Clean organic acquisition reporting — verified

**Date:** 30 December 2026 (Asia/Dubai)

## Purpose

Measure search-driven discovery separately from labeled QA visits, direct traffic and non-search channels. The business objective is qualified organic traffic and enquiries, not inflated visitor totals.

## Verified implementation

A reversible, report-only traffic-acquisition filter was configured and verified in the production analytics property. The primary breakdown was changed to Session source / medium, and two AND conditions were applied:

| Dimension | Match | Value |
|---|---|---|
| Hostname | matches regex | `^(www\.)?zenithdeveloper\.com$` |
| Session medium | exactly matches | `organic` |

The refreshed report returned organic search-engine source rows only; the separately labeled QA-test source was absent. Verified a previous-period comparison over equally sized consecutive complete 28-day reporting windows. The filter was left in the browser report for review, not applied to property-level collection, tag routing or permanent data filters.

## Scope and limitations

- The filter is a reproducible reporting configuration, not a WordPress change or permanent saved property policy. It excludes the known QA medium from this organic-only report, but does not establish that every remaining session is human.
- Google Search Console organic clicks remain a distinct search-outcome measure. Sessions, clicks, engagement and enquiries must not be conflated.
- Review source-level engagement, matched-period change and key-event instrumentation privately. Audit the actual enquiry submission flow and event definition before claiming lead generation.
- No private analytics counts, percentages, property identifiers, screenshots, correspondence or credentials are included.
- No web page deployment, new backlinks, lead increase or ranking improvement is claimed.

## Reproduction

1. Open the intended production property and Traffic acquisition report.
2. Select Session source / medium as the primary dimension.
3. Add the two report filters above and confirm the summary before applying.
4. Verify the refreshed result no longer contains the known labeled test source.
5. Enable the previous-period comparison and confirm complete, equal-duration windows.
6. Review Search Console clicks separately, and verify any lead tracking at the event level.

Revisit the report daily, but evaluate traffic outcomes over comparable complete windows with allowance for processing latency.
