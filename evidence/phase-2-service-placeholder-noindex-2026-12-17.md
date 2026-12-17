# Phase 2 — Thin service placeholder indexing repair

17 December 2026 | https://zenithdeveloper.com/

## Prior state
Google Search Console sitemap success: submitted and last read 16 Dec 2026, 96 discovered pages, 0 videos. All-known indexing report last updated 14 Dec: 109 indexed, 117 not indexed. Exclusions: 57 not found, 11 noindex, 10 redirects, 1 robots exclusion, 1 alternate canonical, 33 crawled not indexed, 4 discovered not indexed. These historical exclusions are not all defects. Submitted-only filter could not be refreshed successfully.

Live XML sitemap index initially included post, page and services sitemaps. Post sitemap retained three articles. Services XML contained exactly two URL entries:
- https://zenithdeveloper.com/services/service-1/ (ID 8198)
- https://zenithdeveloper.com/services/service-2/ (ID 8199)

Both had generic H1/title, no meta description, no substantive main-content body, self-canonical and index/follow. Rank Math displayed 8/100 for each.

## Change and verified results
Set only the individual Rank Math robots directives to No Index. Index checkbox was deselected by Rank Math; Nofollow left unchecked. Saved both posts without deleting, redirecting or modifying their content, URLs, images or data. Fresh public navigation confirmed both still render and each serves meta robots **follow, noindex**. Live sitemap index after changes lists post-sitemap.xml and page-sitemap.xml only. The now-empty services sitemap renders the WordPress not-found template. This is expected removal of an empty child sitemap; raw HTTP status was not independently measured. Larger page sitemap navigation repeatedly timed out, so its current exact count is not claimed. Google recrawl and updated index count not yet confirmed. The earlier GSC sitemap count predates this change.

## Rollback
If either page is developed into a substantive public service page, re-enable Index in Rank Math for the specific post, verify metadata, public HTML and sitemap inclusion, then request recrawl as appropriate.

No cache changes or backup changes were performed. Recent full backup still unverified. No new ranking or field performance claim.
