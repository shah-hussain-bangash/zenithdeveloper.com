# Phase 117 — Search traffic opportunity automation

**19 December 2026 | Implemented and tested in a local environment; production traffic analysis pending**

## Business objective

Identify recoverable organic clicks and high-visibility existing content opportunities before making more WordPress changes. This supports the pending Phase 116 intent-separation audit without relying on historical public crawl estimates.

```mermaid
flowchart TD
 A[Previous and current matched-period query-page CSVs] --> B[Validate and compare]
 B --> C[Observed click losses]
 B --> D[Positions 4 to 20 and visibility]
 B --> E[Multiple URL overlap signals]
 B --> F[Unmatched rows]
 C --> G[Human review and prioritized backlog]
 D --> G
 E --> G
 F --> G
 G --> H[Scoped SEO change and subsequent measurement]
```

## Reproduce locally

Use Python 3.9+ and the [analyzer](../automation/phase-117/search_traffic_opportunities.py) plus [tests](../automation/phase-117/test_search_traffic_opportunities.py). No additional dependencies or API credentials required.

Prepare two CSVs from reliable Search Console exports with joint query and page dimensions and identical search type, country, device and other filters. Use equally sized, non-overlapping date windows. Standard exports with separate query/page tabs do not automatically provide joint rows: obtain query-page rows through authorized reporting/export tooling or individually filtered page/query reports without duplicated keys. Use columns exactly `query,page,clicks,impressions,position`; one row per query-page pair in each period. Exports and results are private; keep them outside the public repository.

```bash
cd automation/phase-117
python -m unittest -v
python search_traffic_opportunities.py /private/previous.csv /private/current.csv /private/results
```

## Output and interpretation

| Report | Logic | Decision |
|---|---|---|
| click_losses.csv | Comparable rows with lower current clicks; sorted by lost clicks | Investigate ranking, demand and snippet changes |
| near_page_one.csv | Current average positions 4–20, at least 20 impressions by default; sorted by impressions then CTR | Prioritize high-visibility queries; review intent/CTR manually |
| query_overlap.csv | At least two URLs with minimum impressions and share of observed query-page impressions; unique impression leader switch signal | Review topical overlap; not proof of harmful cannibalization |
| unmatched_rows.csv | Rows present in only one export | Distinguish missing export data from measured click loss |

Default 20 impressions and 15% observed share are screening heuristics, not Google thresholds. A URL's impression leader is not necessarily its ranking leader. Query-page impression sums are not site-wide impressions. Unmatched rows may reflect anonymization or export limits, not zero traffic. Filters, completeness, dates and query-level CTR benchmarks must be reviewed separately; tool does not infer causality or automatically make any site changes.

## Test evidence (synthetic example.com data only)

Local unit tests: **5 passed**. Verified comparable click-loss classification, two-URL leader change, unmatched rows, ties, low-share secondary URL, and invalid or duplicate input. CLI smoke test produced one click-loss row, three ranking candidates, one overlap signal and two unmatched rows. Synthetic example: query "partner" lost seven clicks on example.com/a while example.com/b became the unique impression leader. No metrics from Zenith or private Search Console data were used.

## Next deployment gate

Restore authenticated browser access or provide authorized matched-period query-page exports. Run the analyzer on private inputs; manually confirm target URL and intent before implementing Phase 116 or other page improvements. Monitor post-change matched periods and actual qualified enquiries.

**No live WordPress edits, new Search Console inspections, verified traffic uplift, or score change claimed.**
