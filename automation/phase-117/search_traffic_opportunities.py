"""Rank observed query-page traffic opportunities from two matched Search Console exports.
Input CSV: query,page,clicks,impressions,position. Use matching filters and equal periods.
No API access, external dependencies, network requests, or automatic deployment.
"""
import argparse
import csv
import math
from collections import defaultdict
from pathlib import Path


def load(path):
    rows = {}
    with open(path, encoding="utf-8-sig", newline="") as f:
        reader = csv.DictReader(f)
        required = {"query", "page", "clicks", "impressions", "position"}
        if not required.issubset(reader.fieldnames or []):
            raise ValueError(f"{path}: required columns {sorted(required)}")
        for i, row in enumerate(reader, 2):
            key = (row["query"].strip(), row["page"].strip())
            clicks, impressions = int(row["clicks"]), int(row["impressions"])
            position = float(row["position"])
            if (not all(key) or key in rows or impressions < 1
                or not 0 <= clicks <= impressions or not math.isfinite(position)
                or position < 1):
                raise ValueError(f"{path}: invalid or duplicate row {i}")
            rows[key] = (clicks, impressions, position)
    return rows


def analyze(previous, current, min_impressions=20, min_share=0.15):
    # Only comparable rows can be classified as measured click losses.
    # Missing rows can be truncated/anonymized, not necessarily zero.
    losses, near, overlaps, unmatched = [], [], [], []
    for key in sorted(previous.keys() | current.keys()):
        q, p = key
        old, new = previous.get(key), current.get(key)
        if old is None or new is None:
            unmatched.append({"query": q, "page": p,
                              "observed_period": "current" if new else "previous"})
        if old and new and old[0] > new[0]:
            losses.append(dict(query=q, page=p, previous_clicks=old[0],
                               current_clicks=new[0], clicks_lost=old[0]-new[0],
                               previous_impressions=old[1], current_impressions=new[1],
                               previous_position=old[2], current_position=new[2]))
        if new and new[1] >= min_impressions and 4 <= new[2] <= 20:
            ctr = new[0] / new[1]
            near.append(dict(query=q, page=p, impressions=new[1], clicks=new[0],
                             ctr_pct=round(100*ctr, 3), position=new[2]))
    by_period = []
    for data in (previous, current):
        indexed = defaultdict(list)
        for (q, p), (c, impressions, pos) in data.items():
            indexed[q].append((p, c, impressions, pos))
        by_period.append(indexed)
    old_index, new_index = by_period
    for q, entries in new_index.items():
        volume = sum(e[2] for e in entries)  # observed query-page impressions, not site total
        candidates = sorted((e for e in entries
                             if e[2] >= min_impressions and e[2]/volume >= min_share),
                            key=lambda e: (-e[2], e[0]))
        if len(candidates) < 2:
            continue
        # A change in leader requires unique leaders in both periods.
        old = sorted(old_index.get(q, []), key=lambda e: (-e[2], e[0]))
        old_leader = old[0][0] if old and (len(old)==1 or old[0][2]>old[1][2]) else ""
        ranked = sorted(entries, key=lambda e: (-e[2], e[0]))
        leader = ranked[0][0] if ranked[0][2]>ranked[1][2] else ""
        overlaps.append(dict(query=q, qualifying_urls=len(candidates),
                             observed_query_page_impressions=volume,
                             current_leader=leader, previous_leader=old_leader,
                             leader_changed="yes" if old_leader and leader and old_leader != leader else "unknown" if not old_leader or not leader else "no",
                             urls=" | ".join(e[0] for e in candidates)))
    return (sorted(losses, key=lambda r: (-r["clicks_lost"], r["query"], r["page"])),
            sorted(near, key=lambda r: (-r["impressions"], r["ctr_pct"], r["position"], r["query"], r["page"])),
            sorted(overlaps, key=lambda r: (-r["observed_query_page_impressions"], r["query"])),
            unmatched)


FIELDS = [
    ("click_losses.csv", "query,page,previous_clicks,current_clicks,clicks_lost,previous_impressions,current_impressions,previous_position,current_position"),
    ("near_page_one.csv", "query,page,impressions,clicks,ctr_pct,position"),
    ("query_overlap.csv", "query,qualifying_urls,observed_query_page_impressions,current_leader,previous_leader,leader_changed,urls"),
    ("unmatched_rows.csv", "query,page,observed_period"),
]


def main():
    p=argparse.ArgumentParser(description=__doc__)
    p.add_argument("previous", type=Path)
    p.add_argument("current", type=Path)
    p.add_argument("output", type=Path)
    p.add_argument("--min-impressions", type=int, default=20)
    p.add_argument("--min-share", type=float, default=0.15)
    a=p.parse_args()
    if a.min_impressions < 1 or not 0 < a.min_share <= 0.5:
        p.error("minimum impressions must be positive and share between 0 and 0.5")
    results=analyze(load(a.previous), load(a.current), a.min_impressions, a.min_share)
    a.output.mkdir(parents=True, exist_ok=True)
    for (filename, fields), rows in zip(FIELDS, results):
        path = a.output / filename
        with path.open("w", encoding="utf-8", newline="") as f:
            w=csv.DictWriter(f, fieldnames=fields.split(","))
            w.writeheader()
            w.writerows(rows)
        print(f"{filename}: {len(rows)} rows")
    print("Observed query-page samples only. Review intent and evidence before changes; never publish private exports.")


if __name__ == "__main__":
    main()
