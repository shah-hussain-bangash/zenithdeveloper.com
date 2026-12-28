# Phase 333 — Investment guide hero loading priority

Audit date: 28 December 2026 (Dubai).

## Public implementation evidence

- https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/ — the visible article image originally carried `loading="lazy"` and no `fetchpriority`. After the scoped WordPress correction it carries `loading="eager"` and `fetchpriority="high"`.
- https://zenithdeveloper.com/best-dubai-property-for-investors-uae/ — the visible article image originally carried `loading="lazy"` and no `fetchpriority`. After the same scoped correction it carries `loading="eager"` and `fetchpriority="high"`.
- Exactly one matching article image per page was targeted. A guarded, page-specific server-rendering filter was activated and both live rendered documents verified. Responsive image sources, existing SEO titles, self-referencing canonicals, enquiry sections and other lazy-loaded images were preserved.
- The homepage already had a prioritized first hero image and lazy-loaded subsequent media, including the atlas iframe; no change was made there.
- Google URL Inspection reported the opportunities guide indexed. A fresh live test on 28 December 2026 reported `URL is available to Google` and `Page can be indexed`. The second guide was verified in the browser; a new Google live test was not performed for it in this phase.

## Reliability and safety boundaries

The opportunities guide encountered a transient HTTP 503 upstream reset on one post-deployment retrieval, then loaded successfully after one reload. No causal link to the optimization or server root cause has been established.

Existing backup-set listings were reviewed, but restoration was not tested. Backup locations, private server configuration, account data and credentials are intentionally excluded. NitroPack subscription, database options, server cache, PHP, DNS and scheduled jobs were not changed. No paid upgrade, artificial traffic, or test enquiry was generated.

The correction addresses loading priority. No comparable before/after LCP, Core Web Vitals, response-time improvement, ranking or organic traffic recovery is claimed.
