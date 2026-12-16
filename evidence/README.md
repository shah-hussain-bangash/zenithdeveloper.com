# SEO-001 evidence — zenithdeveloper.com

Captured 16 December 2026 (Dubai). Actual screenshot crops of the authorized property omit account details and other property names.

- [Live homepage](screenshots/live-homepage-2026-12-16.jpg)
- [Three-month Search Console performance](screenshots/gsc-performance-2026-12-16.jpg) (15 Sep–14 Dec: 968 clicks, 98,155 impressions, CTR 1%, position 20.6)
- [Historical page indexing](screenshots/gsc-indexing-2026-12-16.jpg) (11 Dec update: 109 indexed, 118 excluded)
- [58 GSC historical not-found examples](gsc-404-examples.csv), transcribed from the authorized report, not live response status.
- [Sitemap inventory](sitemap-inventory.csv), extracted visible URL locators from three child sitemaps, excluding image locations.

## Implementation proof
- [Rank Math rule updated to 301](screenshots/rank-math-risk-redirect-2026-12-16.png) — actual sanitized saved rule row, not a mockup.
- [Implementation and live navigation verification](../docs/implementation-log.md).

- [Saved sitemap exclusion field](screenshots/rank-math-sitemap-exclusion-2026-12-16.png) — actual cropped Rank Math settings after reload; the live post sitemap was independently inspected and contains six remaining URLs.

- [Actual saved AI article 301](screenshots/rank-math-ai-redirect-2026-12-16.png).
- [Actual saved sitemap exclusion IDs 4229,3171](screenshots/rank-math-ai-sitemap-setting-2026-12-16.png) — setting persisted but public XML still listed old AI post at repair 03; repair 04 resolved this.

- [Five post sitemap URLs after repair 04](post-sitemap-after-refresh.csv) — extracted from public XML; both excluded articles absent. XML screenshot upload failed, so not included. Google recrawl not verified.

- [Four discovered-not-indexed URL review](gsc-discovered-url-review.csv): historical report URLs, live canonical observations, targeted redirect and sitemap verification, and successful Google priority crawl request. Actual screenshot crops captured for the redirect and Google dialog but upload failed; not included.

- [Value-add consolidation audit](value-add-consolidation.csv) — verified configured 301, browser destination/canonical, post and page sitemap observations, existing Google-indexed status. New Google screenshot publication blocked by privacy review; not included.

- [Repairs 07–09 public verification](repair-07-09-public-verification.md) — actual browser, metadata, content and public sitemap observations; no new signed-in screenshots.
- [Homepage Lighthouse baseline](homepage-lighthouse-2026-12-16.csv) — public report and measured mobile/desktop lab data.

- [Performance phase 1](performance-phase-1.md) — verified setting and public laboratory retest, unresolved blockers and limitations.
- [Latest mobile and desktop retest](homepage-lighthouse-retest-2026-12-16.csv) — measured results; no uplift established.

- [Cache migration checkpoint](cache-migration-checkpoint.md) — backup safety gate and actual verified readiness; no migration completion claimed.

- [Google recrawl checkpoint](google-recrawl-checkpoint.md) — observed pre-request states and priority-queue confirmations for three URLs.
- [Google recrawl outcomes CSV](google-recrawl-checkpoint.csv) — verified actions, no new ranking claims.
