# Phase 22 — Priority project and investment heading hierarchy

**Website:** https://zenithdeveloper.com/  
**Date:** 17 December 2026 (Dubai)  
**Status:** Four page repairs published and verified at 1440px and 390px; seven priority pages audited.

## Heading inventory and outcome

| Page | H1 before (DOM) | H1 after (DOM) | Visible on desktop / mobile after | Action |
|---|---:|---:|---|---|
| [Armas virtual tour](https://zenithdeveloper.com/armas-zenith-virtual-tour/) | 0 | 1 | 1 / 1 | Added visible H1 and link to main project; existing tour component retained |
| [Armas](https://zenithdeveloper.com/zenith-armas/) | 2 | 1 | 1 / 1 | Hidden legacy H1 demoted to H2; active hero retained |
| [Manarina](https://zenithdeveloper.com/manarina/) | 2 | 1 | 1 / 1 | Hidden legacy H1 demoted to H2; active hero retained |
| [Investment opportunities](https://zenithdeveloper.com/property-investment-opportunities-in-dubai/) | 3 | 2 | 1 / 1 | Desktop section H1 demoted; matching descriptive H1 on separate responsive heroes |
| [Joint venture partnership](https://zenithdeveloper.com/joint-venture-partnership/) | 2 | 2 | 1 / 1 | Responsive duplicates deliberately preserved; desktop and mobile variants visible independently |
| [Zenith projects](https://zenithdeveloper.com/project-zenith-developer/) | 1 | 1 (unchanged) | Not retested | No change |
| [Pooled investment](https://zenithdeveloper.com/zenith-pooled-investment-offer/) | 1 | 1 (unchanged) | Not retested | No change |

The investment page had two *simultaneously visible desktop H1s* before repair; one visible H1 is now confirmed at both breakpoints. Two DOM H1s are intentional responsive alternatives. The new heading is Dubai Property Investment Opportunities, and the desktop subheading is Explore project-specific investment options. This removes the unverified guarantee phrase from the hero headings only; other legacy commercial content remains subject to accuracy review.

![Actual public-content crop of the new Armas virtual-tour heading and contextual link](screenshots/phase-22-armas-virtual-tour-2026-12-17.png)

## Implementation and verification

- Used existing WordPress Code Snippets plugin, a new reversible snippet scoped to the four exact page IDs, main query and loop. Excludes admin and feeds. Replacements check that the exact target heading is present once; no global heading replacement. Virtual tour intro added before its observed first content container.
- [Exact implementation source](../implementation/phase-22-project-investment-heading-hierarchy.php)
- [Observed desktop and mobile DOM verification JSON](phase-22-heading-responsive-verification-2026-12-17.json)
- All four updated pages retained self-canonicals and index/follow at both viewports; no title/description, redirect, sitemap, hosting or cache changes.
- Tour element #pano9900 remained present on both viewports; interaction controls not individually exercised. The new H1 reads rgb(32,32,32) on white; screenshot is a live public-content crop, not a mockup.
- Desktop and mobile document scroll widths did not exceed the tested viewport on the four updated pages.
- Rollback: deactivate only the new snippet named Zenith SEO - project and investment heading hierarchy. Phase 21 snippet unaffected.

## Limits and next steps

Signed-in browser checks do not establish guest rendering or raw HTTP status. Google recrawl, indexing, traffic and rankings not measured; no backlinks acquired. Remaining responsive markup may be consolidated through a true shared responsive template, not by removing a device-specific heading. Continue heading audit across remaining investment landing pages, verify signed-out, independently test performance and monitor Search Console.
