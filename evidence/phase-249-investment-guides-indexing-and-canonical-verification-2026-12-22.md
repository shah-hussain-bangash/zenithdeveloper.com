# Phase 249 — Investment guide Google indexing and canonical verification

Date: 22 December 2026 (Dubai). Follow-up to [Phase 248](phase-248-commercial-keyword-recovery-audit-2026-12-22.md).

## Google indexed reports

Each exact URL was opened in Google Search Console URL Inspection and its Page indexing details expanded.

| Public target | Google index | Last crawl (date displayed) | Declared and Google-selected canonical | Discovery |
| --- | --- | --- | --- | --- |
| [Property buyer guide](https://zenithdeveloper.com/best-dubai-property-for-investors-uae/) | Indexed | 22 Dec 2026 | Exact target / inspected URL | sitemap_index.xml |
| [Luxury investment guide](https://zenithdeveloper.com/millionaires-invest-in-dubai-property/) | Indexed | 6 Dec 2026 | Exact target / inspected URL | Temporary processing error |
| [Investment opportunities guide](https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/) | Indexed | 22 Dec 2026 | Exact target / inspected URL | sitemap_index.xml |

All three: Googlebot smartphone; crawl allowed; fetch successful; indexing allowed; HTTPS and one valid breadcrumb item reported. **3/3 indexed and 3/3 canonical agreement** within this three-URL cohort, not a site-wide result.

## Stored and live HTML observations

- Buyer guide: Google's stored HTML displayed the current title and description, self-canonical and index/follow. Searching the crawled source for the hypothetical comparison-table caption returned the actual article source line with that caption. This is direct evidence for the comparison table in the stored snapshot.
- Opportunities guide: Google's stored HTML displayed the current title and description, index/follow and self-canonical. The source viewer located the actual heading "Potential benefits and trade-offs by investment route". Metadata showed a 21 December update, and the crawl was dated 22 December.
- Luxury guide: Google's 6 December stored copy showed an earlier title and description, not the currently deployed metadata. A fresh Google live test on 22 December returned "URL is available to Google" and "Page can be indexed". Tested HTML displayed the current title "Dubai Luxury Property Investment for High-Net-Worth Buyers", updated description, index/follow and exact canonical. A live test does not prove the updated version is indexed; current luxury content marker was previously verified in Phase 237.

## Recrawl decision

The buyer and opportunities guides already have recent crawls and matching content evidence; no new requests were needed. The luxury guide requires updated indexing, but the verified [Phase 237 record](phase-237-luxury-investment-guide-google-live-inspection-2026-12-22.md) documents a quota-exceeded request earlier on 22 December. No same-day retry was made; recheck the indexed crawl after the quota reset and request once if still stale. The luxury sitemap discovery message remains unresolved; other inspected pages report the sitemap.

No WordPress settings, content, redirects or canonical changes were made. Ranking, CTR, organic traffic and conversion recovery remain separate measurement tasks. This is sanitized technical evidence; no private analytics, account identifiers, credentials or full HTML dumps.
