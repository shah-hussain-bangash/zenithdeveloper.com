# Commercial project comparison: direct enquiry and search verification

**Date:** 29 December 2026 · **Website:** [Zenith Developer](https://zenithdeveloper.com/) · **Status:** Deployed, rendered and Google live HTML verified; outcomes pending.

## Search diagnosis

A signed-in Search Console web report covering 30 November–27 December 2026 showed approximately 0.5% overall CTR and average position 30.6. The two largest-impression investment guides accounted for over one-third of site impressions (combined), but generated very few clicks. Both had sitewide page-average positions beyond the first page. The top buyer guide's leading non-brand query ("best property investment in dubai") had hundreds of impressions and no clicks, ranking around position 26. The separate generative AI search report showed the same buyer guide had low-hundreds impressions and zero clicks. These are observations, not evidence of AI exclusion or post-change performance. Absolute private analytics counts have been omitted.

## Implemented correction

[Project comparison article](https://zenithdeveloper.com/top-investment-projects-in-dubai/) already contains a buyer shortlist, named Zenith examples, answer-focused content and a shared enquiry form. Its contextual link for project-specific enquiries previously navigated to the separate contact page. The correction links directly to the existing in-page form, reducing one page transition without changing the form, success event, data handling, canonical, or metadata.

- Before: `<a href="https://zenithdeveloper.com/contact/">request a project-specific comparison from Zenith</a>`
- After: `<a href="#zenith-enquiry">request a project-specific comparison from Zenith</a>`
- [Reversible, narrowly scoped PHP implementation](../implementation/2026-12-29-project-comparison-enquiry.php).
- Guard: only the selected page, only one exact existing link, only if the unique existing enquiry anchor is present. Deactivate the snippet to restore the original route.

## Verification

| Check | Result |
| --- | --- |
| WordPress snippet saved and active | Pass |
| Reloaded rendered production page in connected browser | New exact href found |
| Existing target ID and form | Present |
| Page title and self-canonical | Unchanged |
| Search Console existing index status | URL is on Google |
| Google fresh live test, 29 December 2026, 12:16 PM (shown in report) | URL available to Google; page can be indexed |
| Google live tested HTML | Exact updated href and CTA text confirmed |
| Robots directives and canonical in tested HTML | Index/follow; self-canonical |
| Breadcrumb enhancement | One valid item |

No form submission was made; lead delivery, GA4 event delivery, anonymous-cache parity beyond the Google retrieval, increased CTR, rankings, conversions or clicks have not been demonstrated. No recrawl request was made.

## Next measurement

Track matched 28-day non-brand clicks, impressions, CTR and query positions; evaluate indexed changes and genuine organic enquiry completions separately. Preserve recent substantive content revisions while allowing crawl and measurement time. Continue independent authority and source-reference work; do not artificially inflate traffic.
