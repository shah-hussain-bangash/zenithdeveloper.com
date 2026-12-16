# Baseline audit — 16 December 2026

## Scope
Public homepage, robots.txt, three child sitemaps, authorized Search Console web performance and all-known indexing drilldown. No changes published.

## Indexing categories
| Reason | Pages | Initial action |
|---|---:|---|
| Not found (404) | 58 | Separate 43 unrelated shop-like URLs from 15 legacy project/navigation/asset examples; retest |
| Noindex | 13 | Identify intentional vs accidental on important pages |
| Page with redirect | 10 | Check destinations; exclude from sitemap if appropriate |
| Blocked by robots.txt | 1 | Verify URL purpose |
| Alternate with proper canonical | 1 | Usually expected; confirm intended canonical |
| Crawled currently not indexed | 31 | Review candidate content, internal links and canonical consistency |
| Discovered currently not indexed | 4 | Check sitemap, quality and crawl discovery |

All categories are historical as of 11 Dec, not current crawl results. The 43 unrelated URLs are not evidence of compromise by themselves; investigate security if other indicators exist. Leave truly nonexistent pages 404/410.

## Homepage observed DOM
- Title: Zenith Developer | Dubai Homes & Off-Plan Projects
- Description: Discover Dubai homes and off-plan projects by Zenith Developer. Explore Zenith J1, Armas and Manarina, flexible payment plans and our property development expertise.
- Canonical: https://zenithdeveloper.com/
- Robots: index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large
- H1: From Vision to Landmark. Excellence at Every Stage.
- JSON-LD scripts: 1 (not yet validated).
- Primary linked URLs: best-real-estate-developer-in-dubai, residential-and-commercial-projects-in-dubai, zenith-j1-2, zenith-armas, manarina, contact, blog.

## Priority query baseline
| Query | Clicks | Impressions |
|---|---:|---:|
| zenith developer | 74 | 237 |
| zenith group | 60 | 1392 |
| zenith developers | 39 | 181 |
| zenith developer dubai | 27 | 144 |
| property development funding uae | 21 | 46 |
| top 20 developers in uae | 14 | 645 |

Brand visibility is established; non-brand opportunity requires page/query mapping. No Google ranking result or salary guarantee.

## Implementation access
WordPress / Rank Math detected through live XML. Site source and admin access are not verified; no production changes attempted. Maintain current brand, lead forms, paths and legal/payment content.
