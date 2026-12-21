# Phase 147 — Sitemap inventory and legacy URL verification

Date: 21 December 2026

## Public sitemap inventory

Live Rank Math sitemap index contains two child maps: `page-sitemap.xml` (83 distinct page URLs) and `post-sitemap.xml` (3 distinct post URLs). Counted only `<url><loc>` entries, excluding image locations. Combined unique URL count: 86. This is not the complete WordPress inventory or Google index count.

## Verification

Recovered the sitemap-specific Search Console report via the submitted sitemap detail screen. Compared the previously reported exclusion examples against the current public sitemap inventory. Reviewed live destinations, canonical tags and robots directives. Historical URLs already redirect to relevant replacements or have a deliberate noindex directive. None of the reviewed legacy URLs appear in the live sitemaps. Preserved the existing configuration. Redirect HTTP status codes were not independently captured; browser navigation destinations were observed. Private Search Console counts and URL-specific exclusion reports are omitted from this public evidence.

## Decision

No production changes or fresh indexing requests. Do not index intentionally retired pages. Monitor canonical replacements and their clicks, and compare future Google sitemap refreshes with current published inventory. No new indexing or organic traffic increase is claimed.
