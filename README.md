# SEO-001 | Zenith Developer

**Website:** [https://zenithdeveloper.com/](https://zenithdeveloper.com/)  
**Assessment:** 16 December 2026 (Dubai) · **Status: Implementation in progress**  
**Platform:** WordPress / Elementor / Rank Math SEO. Two redirect rules have been saved and browser destination navigation verified. The earlier cryptocurrency omission from XML was verified; the AI article sitemap omission was verified after a settings refresh. Independent HTTP header checks, Google recrawl and rankings remain open.

[Master portfolio](https://github.com/shah-hussain-bangash/END-TO-END-SEO-ZENITH-GROUP) · [Detailed technical baseline](docs/baseline-audit.md) · [Evidence register](evidence/README.md)

![Actual Zenith Developer homepage](evidence/screenshots/live-homepage-2026-12-16.jpg)

## Search Console baseline

Web search, 15 Sep–14 Dec 2026; all-known indexing report last updated 11 Dec.

| Metric | Actual result |
|---|---:|
| Clicks | 968 |
| Impressions | 98,155 |
| CTR | 1% |
| Average position | 20.6 |
| Indexed (all known) | 109 |
| Not indexed (all known) | 118 |
| HTTPS | 45 HTTPS / 0 non-HTTPS |
| Breadcrumbs | 41 valid / 0 invalid |
| Core Web Vitals field report | No data |

![Actual performance baseline crop](evidence/screenshots/gsc-performance-2026-12-16.jpg)

![Actual historical indexing report crop](evidence/screenshots/gsc-indexing-2026-12-16.jpg)

## Published improvements

**16 December 2026:** replaced an obsolete 410 rule with a 301 permanent redirect from the legacy investment-risk article to its current equivalent. The browser reached the intended guide; raw HTTP headers still require independent testing.

![Actual Rank Math saved 301 rule](evidence/screenshots/rank-math-risk-redirect-2026-12-16.png)

[Implementation log](docs/implementation-log.md) · [Live legacy route](https://zenithdeveloper.com/2024/03/what-risks-are-involved-in-real-estate-investments-2/)

**Earlier repair 02 (16 December 2026):** removed the intentionally 410-blocked cryptocurrency post (ID 4229) from the XML post sitemap only. The source post and active removal rule were preserved. At the repair-02 test, the public sitemap contained six articles and omitted the cryptocurrency URL. Repair 03 initially still showed six articles; repair 04 subsequently verified five. [Actual saved exclusion](evidence/screenshots/rank-math-sitemap-exclusion-2026-12-16.png). Google previously accepted the sitemap and discovered 97 URLs; updated Google discovery count remains pending. Provisional SEO readiness: 60–65% (qualitative estimate, not an official Google score).

**Duplicate consolidation 03:** the dated AI article now redirects to its [existing Google-indexed equivalent](https://zenithdeveloper.com/understanding-the-ai-revolution-impacting-jobs-and-economies/). All 13 noindex archive/search exclusions reviewed and preserved. AI article sitemap exclusion was initially saved in admin only; repair 04 subsequently verified removal in live XML; [implementation log](docs/implementation-log.md).

![Actual saved duplicate AI article redirect](evidence/screenshots/rank-math-ai-redirect-2026-12-16.png)

**Sitemap refresh 04:** Rank Math sitemap URL limit changed temporarily from 200 to 199 and restored to 200. Retested the [public post sitemap](https://zenithdeveloper.com/post-sitemap.xml): five non-image URLs; both excluded articles absent. [Complete observed URL list](evidence/post-sitemap-after-refresh.csv). Test page remains noindex and was absent from public page XML. Google recrawl not verified. A screenshot of the live XML was captured but could not be uploaded; the earlier admin screenshots remain available.

## Critical findings

- Google reported 58 historical not-found URLs. The exported visible example inventory contains 43 unrelated shop-like paths and 15 other legacy routes/assets. Do not redirect unrelated URLs to the homepage or treat all exclusions as defects.
- 31 crawled-currently-not-indexed and 4 discovered-currently-not-indexed URLs need intent, canonical and quality review.
- Current robots.txt has WordPress admin exclusion, allows admin-ajax, and references sitemap_index.xml. Baseline inventory: 97 unique non-image URL entries (7 posts, 88 pages, 2 services). Post sitemap now has five; full updated inventory not retested.
- Homepage uses a self-canonical, index/follow and a descriptive title and description; one H1 and one JSON-LD script are present. The H1 emphasizes brand messaging, not explicit main topic. Check semantic suitability before changes.
- Candidate duplicate themes: dated post versus page variants for off-plan expectations, value-add, AI article, and top developers. Similar slugs alone do not prove duplicate content.

## Next steps

1. WordPress, Rank Math and Elementor access confirmed. Preserve current design and functionality while applying fixes.
2. Audit current URL HTTP/canonical status and prioritize active project pages and sitemap entries.
3. Restore relevant missing assets or replace existing broken references; map legacy pages only to semantically equivalent destinations.
4. Evaluate noindex, robots, redirects, duplicated content, and submitted URL coverage. Do not remove intentional exclusions.
5. Review mobile/desktop Lighthouse, metadata, content, AEO/GEO and structured data. Measure after release.
6. Request Google validation only after fixes are confirmed; track matched-period outcomes.

[Observed 58 historical 404 examples](evidence/gsc-404-examples.csv) · [Sitemap URL inventory](evidence/sitemap-inventory.csv). Historical report observations are not new HTTP tests. No private Search Console identifiers or credentials are published.
