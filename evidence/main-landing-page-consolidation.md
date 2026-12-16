# Legacy landing page consolidation — 16 December 2026

User confirmed /main/ is no longer used for campaigns and approved permanent consolidation with the homepage. Also elected to keep three outreach drafts unsent and preserve current cache setup pending full backup.

| Check | Before | After |
|---|---|---|
| https://zenithdeveloper.com/main/ | Separate old landing page, self-canonical, no H1; Google reported crawled-not-indexed | Rank Math exact active 301 rule saved; browser navigated to https://zenithdeveloper.com/ |
| Homepage canonical | https://zenithdeveloper.com/ | Verified unchanged |
| Page sitemap URL count | 87 | 86 |
| Old /main/ listed in XML | Yes | No |
| Homepage listed in XML | Yes | Yes |

Rank Math exclusion list preserved previous five entries and appended WordPress page ID 4371 (the preserved older HOME page). Public sitemap was parsed directly; no change to old page source. Raw HTTP redirect headers were not independently captured. Rollback: deactivate only the main/ redirect and remove only page ID 4371 from the XML exclusions.

Two previously observed not-found articles have pre-existing active Rank Math 410 removal rules; both preserved. No matching replacements confirmed. No new Google recrawl or index outcome asserted. No cache plugin changes, no full-backup claim, no outreach sent, and no screenshot of signed-in account uploaded.