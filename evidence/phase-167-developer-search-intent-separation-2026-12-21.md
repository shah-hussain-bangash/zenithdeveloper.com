# Phase 167 — Developer search-intent separation

Date: 21 December 2026
Status: Two page-level metadata pairs implemented and verified; continued body-content cleanup and measurement pending.

## Decision map

Reviewed Search Console query-to-URL overlap privately and inspected publicly rendered pages. Multiple developer pages have overlapping search intent; overlap is not proof of detrimental causal cannibalization. The public URL intent map:

| URL | Intended role | Action |
|---|---|---|
| /top-20-property-developers-in-dubai/ | Current 2026 editorial comparison | Preserve recently revised title and body |
| /dubais-top-20-selected-developers/ | Historical 2025 criteria and review | Preserve dated title and links to 2026 guide |
| /one-of-the-top-10-developers-in-dubai/ | Buyer selection criteria | Differentiate search metadata |
| /one-of-top-20-developers-in-dubai/ | Zenith project and investment overview | Differentiate search metadata without unverified ranking claim |

## Implementation

Updated Rank Math metadata on two existing WordPress pages only.

### Buyer guide

https://zenithdeveloper.com/one-of-the-top-10-developers-in-dubai/

Before title: Key Qualities of One of the Top 10 Developers in Dubai

After title: How to Choose a Dubai Property Developer | Buyer Guide

After description: Assess Dubai property developers by construction quality, delivery record, financial stability, transparency, location and after-sales support.

Rank Math snippet preview: title 54 characters and 517px; description 143 characters and 858px.

### Zenith overview

https://zenithdeveloper.com/one-of-top-20-developers-in-dubai/

Before title: Why Our Company Is One of Top 20 Developers in Dubai - 2026

After title: Zenith Developer Dubai | Projects & Investment Overview

After description: Explore Zenith's Dubai developments, property investment options and construction approach. View residential projects and contact the team for details.

Rank Math snippet preview: title 55 characters and 510px; description 151 characters and 942px (approximately 22px over the plugin's illustrative description width estimate; search snippet may truncate or be rewritten).

## Live verification

After each save, navigated to the public target URL and confirmed exact new title and single description, one self-referencing canonical, index/follow robots and existing article content. Both pages retain an existing same-tab related-guide link targeting the primary 2026 comparison. Historical 2025 guide already links to the 2026 comparison.

No new internal links, H1, post body, permalink, canonical configuration, redirect, indexing directive, analytics or global plugin setting intentionally changed. Existing repetition and unsupported ranking/promotional wording remain in the article H1s and bodies and should be reviewed in a separately scoped content rewrite; meta-only work cannot establish resolution. No recrawl request or Google live test in this phase. No traffic or ranking uplift claimed.

## Next verification

Monitor each query-to-URL distribution privately over matched reporting periods after Google has recrawled. Compare click and impression trends, CTR and position alongside actual page intent. Consider further article differentiation and contextual linking; only consolidate after confirming content equivalence and historical value. Preserve dated historical guide as such.

Public evidence omits authenticated Search Console performance figures and account information.
