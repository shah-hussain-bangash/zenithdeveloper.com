# Phase 201 — Legacy URL consolidation and canonical navigation recovery

**Date:** 22 December 2026 (Dubai)  
**Website:** https://zenithdeveloper.com/  
**Scope:** Public legacy destination, sitemap and page-list navigation verification; reversible implementation and regression test. This report omits newly retrieved private Search Console metrics and raw account data.

## Public legacy-URL verification

| Public source | Current browser destination or directive | Current XML |
|---|---|---|
| [Dated AI article](https://zenithdeveloper.com/2024/03/understanding-the-ai-revolution-impacting-jobs-and-economies-2/) | [Retained article](https://zenithdeveloper.com/understanding-the-ai-revolution-impacting-jobs-and-economies/) — matching self-canonical, index/follow | Source absent; retained URL in page sitemap |
| [Legacy homepage](https://zenithdeveloper.com/main/) | [Homepage](https://zenithdeveloper.com/) — matching self-canonical, index/follow | Source absent; retained URL in page sitemap |
| [Historical cryptocurrency article](https://zenithdeveloper.com/2024/04/the-impact-of-crypto-on-dubais-rental-market/) | Same URL, follow/noindex observed; no canonical observed. Preserve exclusion. | Absent |
| [Dated value-add article](https://zenithdeveloper.com/2024/03/how-does-zenith-add-value-to-the-property/) | [Retained article](https://zenithdeveloper.com/how-does-zenith-add-value-to-the-property/) — matching self-canonical, index/follow | Source absent; retained URL in page sitemap |
| [Short legacy off-plan article](https://zenithdeveloper.com/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations/) | [Retained buyer guide](https://zenithdeveloper.com/2024/03/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations-2/) — matching self-canonical, index/follow | Source absent; retained URL in post sitemap |

The browser reached all four retained destinations. Redirect HTTP status codes were not independently captured in this phase, so no new 301 status-code claim is made. Public XML was inspected at [sitemap index](https://zenithdeveloper.com/sitemap_index.xml), [page sitemap](https://zenithdeveloper.com/page-sitemap.xml) and [post sitemap](https://zenithdeveloper.com/post-sitemap.xml). The current index references two child sitemaps; 85 page entries and three post entries were counted from URL-level loc elements, excluding nested image loc elements. All five source URLs were absent. No sitemap, permalink, noindex, redirect or hosting setting was changed.

## Root cause and deployed improvement

The existing generated Astra mobile fallback page-list navigation included direct links to the retired homepage and short off-plan page. These links caused unnecessary navigation through existing redirects. Keep all existing menu labels and list-item classes, and point directly to the matching canonical URLs.

1. Initial trial used WordPress's documented [page menu link attribute filter](https://developer.wordpress.org/reference/hooks/page_menu_link_attributes/). It activated successfully but the original links remained on normal reload and a fresh query-variant response. The ineffective trial was deactivated and the inactive status verified.
2. Replaced the same snippet with an exact quoted-href substitution on the documented [wp_list_pages](https://developer.wordpress.org/reference/hooks/wp_list_pages/) and [wp_page_menu](https://developer.wordpress.org/reference/hooks/wp_page_menu/) output filters. Admin requests and unrelated HTML are left unchanged. Idempotent replacement; no full-page output buffering.
3. Activated the replacement and independently verified the active state. [Working implementation](../implementation/phase-201-canonical-fallback-menu-links.php).

## Rendered-page regression evidence

| Public retained page reopened at normal URL | Before | After | Canonical/labels/classes |
|---|---:|---:|---|
| AI article | 2 legacy fallback menu anchors | 2 direct canonical menu anchors | Preserved |
| Property value-add article | 2 legacy fallback menu anchors | 2 direct canonical menu anchors | Preserved |
| Off-plan buyer due diligence guide | 2 legacy fallback menu anchors | 2 direct canonical menu anchors | Preserved |

**Result:** six anchor instances across three sampled pages changed from exact legacy destinations to canonical destinations; 6/6 verified in rendered DOM. Both menu labels and list-item classes retained, and all three canonical tags remained unchanged. The homepage was separately confirmed to have matching canonical and no instances of the two legacy menu links before the trial. The filter targets page-list/menu output only; historical adjacent-post or related-post links outside that output may still require targeted review. Browser session QA is not proof of anonymous cache-hit parity or a sitewide crawl. No synthetic enquiries were submitted.

## Rollback and follow-up

Deactivate the snippet named **Phase 201 – canonical fallback page-menu links** in the existing snippet manager to restore the original menu-rendering behavior; the prior URL redirects were preserved throughout. Do not request indexing for deliberately retired or noindex URLs. Monitor refreshed Search Console coverage and inspect retained canonical URLs when appropriate. A successful live navigation correction does not show a newly indexed URL, higher rank, traffic or lead uplift.

No private analytics, account identifiers, or private dashboard screenshots are published.
