# Phase 16 — Live sitemap inventory, legacy landing audit and Google resubmission
17 December 2026 (Dubai). Website: https://zenithdeveloper.com/. Evidence: current public XML, public page DOM, Rank Math and Google Search Console. Sanitized text evidence, not screenshots.

## Live sitemap vs Google recorded report
The live sitemap_index.xml lists post-sitemap.xml (lastmod 2026-12-17T07:40:37+00:00) and page-sitemap.xml (lastmod 2026-12-17T09:32:52+00:00 at initial retrieval). Filtered website URL entries from image/plugin asset locs: 3 post + 86 page = **89**. [Full current inventory](phase-16-live-sitemap-inventory-2026-12-17.csv). This is an inventory of XML-listed URLs, not an independent status audit of each.
Prior GSC read and submission Dec 16: Success, 96 discovered pages, 0 videos. Detail showed 3 child sitemaps successfully read, including services-sitemap.xml, absent from current live index following Phase 2 service placeholders noindex. The difference is an older recorded report, not proof of seven new indexing errors.
Resubmitted exact sitemap_index.xml Dec 17 after validating its public index and children. Google displayed “Sitemap submitted successfully”. After dismissal: Submitted Dec 17, last read Dec 16, Success, 96 discovered pages, 0 videos. New processing/discovered count and individual URL temporary sitemap error resolution pending. No sitemap setting changes.

## Legacy landing-page sample
| Path | Public title before phase | H1 count | Visible text chars* | Decision |
|---|---|---:|---:|---|
| /home-zenith-developer/ | HOME ZENITH DEVELOPER - Zenith Developer | 1 | 3599 | Home-variant candidate |
| /home-new/ | HOME NEW - Zenith Developer | 1 | 3559 | Home-variant candidate |
| /zenith-home/ | ZENITH HOME - Zenith Developer | 1 | 3591 | Home-variant candidate |
| /zenith/ | ZENITH - Zenith Developer | 0 | 7843 | Assess distinct corporate overview |
| /project-zenith-developer/ | PROJECT ZENITH DEVELOPER - Zenith Developer | 1 | 3681 | Retain project directory, metadata updated |
| /zenith-j1/ | ZENITH J1 - Zenith Developer | 0 | 1352 | Compare with current project J1-2 |
| /zenith-j1-apartments/ | Zenith J1 Apartments for Sale in JVC Dubai \| Zenith Group | 0 | 1869 | Unit availability purpose; retain pending review |
| /zenith-j1-tower/ | Not verified, navigation timeout | — | — | Retry |
| /zenith-j1-plan/ | Zenith J1 Plan - Zenith Developer | 0 | 1152 | Floor-plan purpose; metadata updated |

*Includes shared site chrome; not a similarity or word-count measurement. Eight successful public page observations all have self-canonical and index/follow. Three home variants share “ZENITH GROUP” H1 and similar integrated-development sections; /home-zenith-developer/ and /zenith-home/ even had identical snippet descriptions. Strong candidate for canonicalization/redirect review but not proven interchangeable with current homepage: check page/query performance, backlinks, marketing use and destination parity before redirecting. No redirects made. J1 folder has several distinct intents (main project, apartment availability, floor plan); avoid indiscriminate consolidation. Four of the eight pages have no observed visible H1. Tower navigation did not finish. Raw HTTP statuses not checked.

## Published two metadata improvements
Project directory before: “PROJECT ZENITH DEVELOPER - Zenith Developer” / “OUR DEVELOPMENT”.
After: “Zenith Projects in Dubai | Residential Developments” / “Explore Zenith’s current, upcoming and completed property developments in Dubai. Compare project locations, residential options and delivered work.”
J1 plan before: “Zenith J1 Plan - Zenith Developer” / “Zenith Developer provides integrated solutions for projects, from cutting-edge design to full construction and property management.”
After: “Zenith J1 Floor Plans | 1, 2 & 3 Bedroom Layouts” / “Review Zenith J1 apartment layouts in Jumeirah Village Circle, Dubai. Explore floor plans for one, two and three-bedroom homes and request unit details.”
Fresh public DOM confirms all four fields, both matching self-canonicals and index/follow; directory H1 preserved, plan H1 still absent. No change to body, URL, sitemap settings, cache, hosting, plugins or redirects. No Google URL-indexing requests or ranking gains claimed. Full page-level metadata audit still ongoing: sample of 9 attempted, 8 verified, not all 89 individually.

## Next
Inspect home variants' GSC performance and usage before proposing redirects, distinguish J1 entry points, audit additional sitemap clusters (partnership, design, developer pages), recover Elementor with verified backup before body edits. Monitor Google reprocessing after resubmission and matched query performance. Independent backlink outreach drafts remain unsent per prior owner decision; no acquisitions claimed.
