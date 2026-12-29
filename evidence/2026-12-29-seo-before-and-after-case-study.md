# Zenith Developer — Before and after SEO case study

**Website:** https://zenithdeveloper.com/  
**Original assessment:** 16 December 2026 (Dubai)  
**Latest documented implementation:** Phase 349, 29 December 2026  

## Scope and progress

The original audit identified indexing exclusions, legacy URLs and duplicate content, sitemap inventory issues and a need to map non-brand commercial search intent. Subsequent work has implemented and verified technical SEO, on-page SEO, GEO/AEO, internal linking and conversion-navigation improvements. Technical readiness has improved, but traffic recovery is not yet demonstrated. The historic provisional overall readiness estimate was qualitative; no comparable weighted re-audit exists, so no invented overall SEO completion percentage is presented.

## Measurable before-and-after technical outcomes

| Indicator | Historical observation | Later verified observation | Improvement / boundary |
| --- | --- | --- | --- |
| Submitted sitemap indexing | 90/97 (92.8%), 17 Dec | 88/88 (100%) in submitted summary, 25 Dec report checked 29 Dec | +7.2 percentage points; inventory was curated, not a net gain in indexed URL count |
| Public sitemap inventory | Duplicates, obsolete and intentionally excluded paths needed reconciliation | 85 page URLs plus 3 post URLs; both child XML files and Google sitemap processing verified (Phase 344) | Clean submitted inventory; does not mean every known URL is indexed |
| Mobile Lighthouse performance | 31/100 | 54/100 (21 Dec individual lab retest) | +23 points, approximately +74% relative; not a current field measurement or proof of causation |
| Mobile LCP | 25.7 s | 14.4 s (21 Dec lab retest) | Approximately 44% lower; remains slow |
| Mobile CLS | 0.801 | 0.054 (21 Dec lab retest) | Approximately 93% lower; individual lab observations |
| Mobile Lighthouse SEO audit | 92/100 | 100/100 (historical lab observation documented Phase 250) | +8 points; automated checklist, not a sitewide SEO score or ranking guarantee |
| Commercial guide canonical and retrieval sample | Canonical and commercial mapping required review | 3/3 inspected commercial guides indexed, matched Google-selected canonicals, successful fetches (Phase 249/250) | Verified sample only |
| Host accessibility | Intermittent retrieval warnings required investigation | Google host status healthy in the 90-day report, DNS/robots/server connectivity acceptable (Phase 344) | Intermittent browser HTTP/2 issue still unconfirmed; not a server repair claim |

Sources: [original baseline audit](../docs/baseline-audit.md), [17 December indexing baseline](google-search-and-geo-verification-2026-12-17.md), [Phase 250 milestone](phase-250-comprehensive-seo-performance-audit-2026-12-22.md), [Phase 344 fresh crawl and sitemap audit](phase-344-crawl-reliability-sitemap-audit.md). The controlled cache migration was rolled back and is not credited as a durable improvement. No current Core Web Vitals field pass is established.

## Problem-to-resolution register

| Problem identified before or during the audit | Verified correction / disposition | Status |
| --- | --- | --- |
| Obsolete investment-risk legacy URL | Exact permanent redirect saved and destination reached | Corrected, historical route evidence in README |
| Dated AI article duplicated an indexed clean equivalent | Exact 301 and removal of dated source from public XML verified; destination returned HTTP 200 in public automated check | Corrected |
| Intentionally removed cryptocurrency article in sitemap | Excluded from live XML while preserving removal rule | Corrected |
| Thin off-plan duplicate and repeated value-add article | Consolidation redirects saved and public XML exclusions verified; retained destinations preserved | Corrected examples, not all legacy URLs |
| Unclear sitemap association/processing | Live robots directive, XML index, child URL counts and successful Google processing confirmed | Verified healthy; earlier individual warning not proven root cause |
| Missing or weak commercial search alignment | Scoped metadata and content changes for developer comparison, off-plan, investment project, strategy, commercial investment and business-investment search intent | Published and Google-live-tested |
| Missing direct enquiry pathways | Off-plan and strategy CTAs now connect to existing on-page forms; commercial/business investor routes lead to relevant B2B funding guides | Navigation verified; lead delivery and conversion uplift not established |
| Broad overlap between commercial topics | Distinct comparison, strategy, opportunity, business and funding intents made explicit; contextual internal links preserved or added | Improvements deployed; query cannibalization not universally resolved |
| Weak answer/citation readiness | Clear answer-first headings, specifically named project examples, risk boundaries and official references preserved or added | GEO/AEO-ready content; new AI citation gains unmeasured |
| Lead attribution and enquiry delivery | GA4/Search Console integration and success-only tracking/fallback documented, isolated tests passed | Production positive lead receipt remains unverified in the cited milestone; requires fresh verification |
| Slow mobile experience | Historical lab improvement observed; unsafe or incompatible cache trial rolled back | Partially improved, LCP remains a priority |
| Earned authority / backlinks | Targeted owner-approved source-reference outreach documented in earlier phases | Acquired independent links and referral gains unverified |
| All-known indexing exclusions (404, noindex, crawled/discovered not indexed) | Submitted inventory curated; preserve legitimate 404 and noindex exclusions | Remaining URL-level triage; do not equate submitted coverage with all-known coverage |

Historical evidence is in the [repository implementation log](../docs/implementation-log.md), [README](../README.md), [Phase 250 milestone](phase-250-comprehensive-seo-performance-audit-2026-12-22.md) and [recent Phase 344–349 evidence register](2026-12-29-seo-organic-traffic-progress-and-recovery.md).

## Organic traffic: original baseline versus now

The approved historical baseline is 15 September–14 December 2026 (91 days), documented in the [baseline graphic](organic-search-traffic-baseline-2026-12-18.svg): 968 clicks, 98,155 impressions, approximately 1% CTR, average position 20.6. The latest reviewed export is 30 November–27 December 2026 (28 days). Comparing raw totals from windows of different length is misleading. Normalized daily rates are descriptive only, not a treatment-effect measurement; the windows overlap and the latest data predates the newest deployments.

- Relative daily organic click rate: approximately 26% lower than the historical 91-day baseline.
- Relative daily impression rate: approximately 38% higher than the historical 91-day baseline.
- The separate matched adjacent 28-day comparison shows approximately 14% more impressions and 30% fewer organic clicks, with lower CTR and worse average position.
- No proven organic traffic or lead growth can be attributed to the recent deployments yet.

New private absolute counts and the raw export are not published. See [current sanitized traffic progress report](2026-12-29-seo-organic-traffic-progress-and-recovery.md).

## Remaining priorities

1. Recover relevant non-brand page-one zero-click and near-page-one commercial queries with verified query-to-page mapping.
2. Investigate rank losses and competing landing pages, avoid repeated title edits before Google recrawls.
3. Publish original dated project/construction evidence, independently verifiable comparisons and relevant case studies.
4. Build earned, relevant editorial backlinks and independent citations; do not use artificial traffic.
5. Verify desktop/mobile and UAE search segmentation, current repeatable performance measurements and production enquiry tracking/delivery.
6. Reconcile after non-overlapping matched 28-day measurement windows, following Google recrawl; preserve sanitized evidence and rollback instructions.

**Conclusion:** Technical improvements are measurable and recent content deployments are verified. Organic traffic remains below both reference comparisons. SEO completion and actual business growth must remain separate metrics. No guarantee of ranking or traffic growth is made.
