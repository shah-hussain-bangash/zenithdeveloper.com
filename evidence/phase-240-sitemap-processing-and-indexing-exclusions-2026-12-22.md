# Phase 240 — Sitemap processing and commercial indexing exclusion audit

**Date:** 22 December 2026 (Dubai)
**Site:** https://zenithdeveloper.com/
**Scope:** Investigate the Phase 239 URL Inspection sitemap warning, reconcile live sitemap membership with historical indexing exclusions, and take a safe corrective action.

## Observed sitemap state

- Search Console's sitemap index detail reported successful processing of the parent index and both child sitemaps. The index was last read on 19 December; the page child on 16 December and the post child on 19 December.
- URL Inspection's earlier “Temporary processing error” discovery message is not equivalent to a failed sitemap index. It remains unverified as cleared.
- The live Rank Math XML index contains exactly two child sitemaps: [page sitemap](https://zenithdeveloper.com/page-sitemap.xml) and [post sitemap](https://zenithdeveloper.com/post-sitemap.xml).
- Counting XML page/post `<loc>` entries (excluding image loc entries) yielded 85 unique page URLs and 3 unique post URLs, 88 unique combined. No duplicate page/post loc entries were observed. The live page sitemap includes the Phase 239 investment opportunities guide and both investment calculators.
- Chrome displayed an XSLT presentation warning but exposed structured XML. This is a browser presentation observation, not an XML parsing failure reported by Google.
- Search Console's historical sitemap discovered count and page-indexing report date differ from the live inventory. Do not mix these snapshots to calculate current coverage.

## Historical exclusion reconciliation

Sitemap-filtered page indexing report last updated 18 December. Both crawled-not-indexed and discovered-not-indexed validations had already started on 21 December. Every example in these two submitted-sitemap exclusion groups was tested against the live URL and current sitemap membership.

| Excluded original path | Current live outcome | Decision |
| --- | --- | --- |
| /2024/03/understanding-the-ai-revolution-impacting-jobs-and-economies-2/ | Browser resolves to /understanding-the-ai-revolution-impacting-jobs-and-economies/ | Preserve retained indexable URL |
| /main/ | Browser resolves to / | Preserve homepage consolidation |
| /2024/04/the-impact-of-crypto-on-dubais-rental-market/ | Article remains accessible; robots meta follow, noindex; absent from sitemap | Preserve noindex; lower commercial priority |
| /2024/03/how-does-zenith-add-value-to-the-property/ | Browser resolves to /how-does-zenith-add-value-to-the-property/ | Preserve retained commercial URL |
| /how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations/ | Browser resolves to /2024/03/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations-2/ | Preserve retained buyer due diligence URL |

All five original exclusion URLs were absent from the live combined sitemap. All four retained destinations were present in the live sitemap, declared their exact destination as canonical, and had index, follow robots metadata. The browser final address was checked after redirects; HTTP redirect status codes were not captured in this phase.

The commercially important homepage, property-value explanation and off-plan due diligence destination are therefore candidates for monitoring as retained URLs, rather than restoring their obsolete source URLs. No new redirect, noindex or content change was justified by this audit.

## Corrective action and verification

Resubmitted the existing `sitemap_index.xml` to the same verified site property without removing the prior submission or altering WordPress. Search Console displayed **Sitemap submitted successfully**. The submitted date advanced to 22 December 2026 and status remained Success; the last-read date still showed 19 December immediately afterward. This verifies submission acceptance, not a fresh Google fetch or removal of the URL Inspection warning.

## Follow-up and limitations

- Monitor the sitemap's last-read date, then recheck the URL Inspection discovery warning and the two existing validation reports.
- Inspect retained commercial destinations after processing; do not request indexing for redirecting or intentionally noindexed originals.
- Individual indexing requests were not repeated in this phase because the daily quota was reported exhausted earlier the same day.
- The audit does not claim newly indexed URLs, resolution of the historical warning, or ranking or traffic gains.
- Sanitized technical evidence contains public URLs, live XML inventory and verification outcomes only; private account identifiers, private raw analytics, screenshots, and correspondence are excluded.
