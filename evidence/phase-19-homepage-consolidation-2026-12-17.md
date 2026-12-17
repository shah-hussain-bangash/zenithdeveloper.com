# Phase 19 — Homepage consolidation, XML sitemap and internal links

Date: 17 December 2026 (Dubai)  
Website: https://zenithdeveloper.com/

## Owner-approved scope
Owner confirmed all three variants obsolete and approved 301 redirects, internal link correction, sitemap verification and GitHub evidence. No hosting/cache migration, deletions or unrelated project redirects.

## Implementation and verified results
Rank Math: one active rule with three Exact source paths, HTTP 301 Permanent Move, destination https://zenithdeveloper.com/. Active rules increased from 14 to 15 (one multi-source rule). WordPress page records retained as Draft, not deleted, to prevent fallback page-list navigation from exposing them.

| Source | WP page ID | Previous status | New status | Fresh browser final URL |
|---|---:|---|---|---|
| /home-new/ | 12379 | Published | Draft | https://zenithdeveloper.com/ |
| /home-zenith-developer/ | 11070 | Published | Draft | https://zenithdeveloper.com/ |
| /zenith-home/ | 12156 | Published | Draft | https://zenithdeveloper.com/ |

Rank Math explicitly showed 301 and active status. Browser navigation tested all three before and after draft changes, reaching the preferred homepage and its matching canonical. The pre-draft destination also reported index/follow. Raw HTTP headers and exact hop counts were not independently measured; the existing server-side checking tool tested only predefined unrelated routes. Google reprocessing and ranking changes are not yet verified.

## XML sitemap
Page-sitemap.xml before: 86 URL locs including all three legacy URLs and the preferred homepage. Existing Rank Math exclusion IDs preserved (4229,3171,2819,2941,2854,4371); appended exactly 12379,11070,12156. Fresh XML DOM after saving: 83 URL locs, preferred homepage present, all three obsolete entries absent. Recheck after draft changes: 83 locs and zero legacy locs.

## Internal linking
The Contact page contained three obsolete links within Astra mobile fallback navigation (ast-mobile-site-navigation, page_item entries, not visible in the sampled desktop state), even though the curated Main menu already used HOME front page and had no obsolete links. No redesign or change to the existing curated Main menu was needed. Moving the three owner-approved records to Draft corrected fallback links at the source without deleting content. Fresh Contact DOM: zero matching legacy links, self-canonical intact. Fresh main homepage DOM from each of the three redirect visits: zero matching legacy links. This is a verified sample, not a complete site crawl.

## Rollback
If an unexpected campaign requirement arises, restore only the relevant page record to its previous Published status, remove its ID from the exclusion field while preserving other IDs, and remove only that source from the multi-source Rank Math rule; verify sitemap, canonical and public URL afterwards. Avoid doing this without renewed owner approval.

## Remaining
Google recrawl/sitemap reprocessing, full internal-link crawl, independent HTTP status/hop test, J1 intent and links, missing/duplicate headings, content/AEO/GEO, authoritative backlinks and deferred hosting/backup/performance. No traffic, ranking or backlink uplift claimed. Sanitized textual verification only; no screenshot represented as evidence.
