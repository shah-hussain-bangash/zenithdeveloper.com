# Phase 228 — Legacy commercial URLs and internal link recovery

Date: 22 December 2026 (Dubai). Site: https://zenithdeveloper.com/

## Objective
Resolve Phase 227's unverified legacy D1 project route, establish whether historical 404s still require recovery, and identify user-facing broken and noncanonical links. Preserve intentional retirements and existing working redirects.

## Baseline and observed configuration
Source: direct public browser navigation, rendered document links/anchors, and authorized WordPress Rank Math redirect/404-monitor UI; prior [Phase 227](phase-227-commercial-index-exclusion-audit-2026-12-22.md).

| Legacy source | Configured result in Rank Math | Verification |
|---|---|---|
| /projects/zenith-d1/ | Active 301 to /residential-and-commercial-projects-in-dubai/ | Previously timed out; now public browser reached the portfolio and its expected heading |
| /projects/amal/, /projects/marble-arch-tower/, /projects/a1/, /projects/a2/, /projects/c1/, /projects/hera/ | Grouped active 301 to /residential-and-commercial-projects-in-dubai/#zr-portfolio | All six exact sources observed in rule editor; destination fragment exists in live DOM. Marble Arch destination was observed in Phase 227. Individual remaining aliases not separately HTTP-tested |
| /projects/ | Active 301 to current portfolio | Previous public destination verified |
| /services/ | Active 301 to homepage | Previous public destination verified |
| /2024/04/a-beginners-guide-to-build-and-maintain-your-investment-portfolio-in-dubai/ | Active intentional 410 | Confirmed retained retirement; do not resurrect speculatively |
| /assets/portfolio/zenith-dubai-portfolio-2026.pdf | Public page-not-found template, follow/noindex | Missing; current homepage/portfolio visible links do not reference this path. No equivalent PDF verified; do not redirect to unrelated file |

Configured HTTP codes are from the redirect manager, not a raw network capture. Public navigation validates destinations, not response headers.

## Current public internal-link tests

The homepage and portfolio visible navigation point to the current project pages. The following six target navigations resolved to the expected public pages with indexing permitted:

- https://zenithdeveloper.com/zenith-j1-2/
- https://zenithdeveloper.com/zenith-armas/
- https://zenithdeveloper.com/manarina/#zp-live (fragment ID exists)
- https://zenithdeveloper.com/contact/#zb-enquiry (fragment ID exists; enquiry submission not tested)
- https://zenithdeveloper.com/zenith-j1-tower/
- https://zenithdeveloper.com/blog/

The portfolio's own #zr-portfolio target exists. Visible project detail link inventories were inspected for J1, Armas, Manarina and the J1 construction archive.

### Direct-link optimization candidate
J1, Armas and Manarina each include two visible legacy homepage references: brand link /home-ai/ and collection link /home-ai/#zenith-projects. Public navigation verified /home-ai/#zenith-projects resolves to /#zenith-projects with the target element present. These are functioning redirects, not broken links. A direct-link optimization would replace the two exact references per affected project with / and /#zenith-projects. The J1 HTML widget source was identified in an Elementor template, but the editor did not load reliably (repeated timeouts); no speculative workaround, code injection or template overwrite was performed. Reopen the editor when stable, preserve the widget content and change only the exact URLs, then verify all affected public pages. No change is claimed now.

## 404 monitor
The visible current monitor listed low-frequency legacy-looking news/articles/resources paths and a project-like old HTML alias alongside icons and technical requests. These are observations, not confirmed referring backlinks or historical content. Do not blanket-redirect probes, missing assets or unrelated resources. Individual reported hits may be automated and cannot establish traffic quality or search demand. Investigate relevant historical page equivalence and referrers before adding exact redirects.

## Final outcome
Phase 227's D1 uncertainty resolved: existing rule and public destination verified. Existing grouped project 301 configuration and intentional 410 retirement verified. Six commercial destination checks passed; both target fragment IDs exist. Missing portfolio PDF remains unresolved and six legacy homepage references are identified for a future safe direct-link edit. No new confirmed user-facing 404 was found among the tested current commercial links. No production changes, new redirects, recrawl requests, or index/traffic gains are claimed. This evidence is a sanitized written record, not a raw private account export or screenshot. Scope is sampled commercial links, not an exhaustive site crawl.
