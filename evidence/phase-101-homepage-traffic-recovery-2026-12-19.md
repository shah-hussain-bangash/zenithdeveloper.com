# Phase 101 — Homepage branded search recovery and property intent

**Date:** 19 December 2026 (Dubai)  
**Target:** [Zenith Developer homepage](https://zenithdeveloper.com/)  
**Status:** Live WordPress implementation; rendered browser checks passed. Subsequent search acquisition measurement pending.

## Diagnosis

Private matched-period search performance review identified the homepage as a significant click-recovery opportunity. Branded search intent is important alongside residential property discovery. The existing homepage was already optimized with a Dubai-focused title and project references, but its visible H1 was a generic brand slogan, and the title did not explicitly include both brand names. These observations motivated a controlled relevance improvement, not a claim that any specific element caused the performance decline.

New authenticated query figures, URL inspection observations and account details are not published here.

## Before and after

| Element | Before | After |
|---|---|---|
| SEO title | Zenith Developer \| Dubai Homes & Off-Plan Projects | Zenith Developer \| Zenith Group Dubai Off-Plan Homes |
| Meta description | Discover Dubai homes and off-plan projects by Zenith Developer. Explore Zenith J1, Armas and Manarina, flexible payment plans and our property development expertise. | Explore Zenith Group’s Dubai homes by Zenith Developer, including Zenith J1, Armas and Manarina. Compare off-plan residences and available payment options. |
| H1 (two styled lines) | From Vision to Landmark. / Excellence at Every Stage. | Dubai Homes by Zenith. / Excellence at Every Stage. |
| Canonical | https://zenithdeveloper.com/ | Unchanged |
| Robots | index, follow | Unchanged |

## Implementation and quality checks

- Activated a reversible, page-specific WordPress snippet restricted to the current front page ID 12407. Rank Math SEO and social metadata filters align with the new subject.
- Exact heading replacement preserves the existing span and emphasis styling. No layout rewrite or new pages.
- Authenticated rendered canonical URL check: revised title, description, one H1, matching Open Graph metadata, self-canonical, index/follow.
- Project links retained: Zenith J1, Armas, Manarina.
- Both original hero navigation anchor targets found. The H1 and its containing hero column each measured 420px at the sampled 946 × 847 viewport; this is not a complete responsive visual audit.
- No redirects, sitewide cache purge, plugin deactivation, payment terms or commercial claims changed.

## Measurement plan

Compare matched 28-day windows after Google recrawls the change: homepage clicks, impressions, CTR, query-level positions, branded versus nonbranded query mix, organic landing sessions and qualified enquiry events. Account for seasonality, query mix and the broader homepage redesign. Do not infer traffic impact from technical verification or a higher audit score.

No post-change traffic uplift claimed. Independent anonymous browser testing and full mobile visual QA remain open.

![Homepage relevance and conversion path](phase-101-homepage-recovery.svg)
