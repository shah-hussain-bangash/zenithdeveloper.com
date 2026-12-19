# Phase 124 — Legacy project URL recovery

Date: 2026-12-19 | Production WordPress | Technical SEO and visitor recovery

## Evidence and implementation

Seven publicly accessible legacy project URLs returned the WordPress page-not-found template before implementation. The current project collection contains matching named project records. Two active Rank Math redirect entries were saved: six exact source patterns to the group portfolio section, and one exact source pattern to the collection containing Zenith D1. Both entries were configured as permanent 301 redirects. No wildcard or catch-all rule was added.

| Original URL | Before (browser) | Configured destination | After (browser) |
|---|---|---|---|
| [amal](https://zenithdeveloper.com/projects/amal/) | Not-found template | [Matching collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/#zr-portfolio) | Destination loaded; not-found template absent |
| [marble-arch-tower](https://zenithdeveloper.com/projects/marble-arch-tower/) | Not-found template | [Matching collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/#zr-portfolio) | Destination loaded; not-found template absent |
| [a1](https://zenithdeveloper.com/projects/a1/) | Not-found template | [Matching collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/#zr-portfolio) | Destination loaded; not-found template absent |
| [a2](https://zenithdeveloper.com/projects/a2/) | Not-found template | [Matching collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/#zr-portfolio) | Destination loaded; not-found template absent |
| [c1](https://zenithdeveloper.com/projects/c1/) | Not-found template | [Matching collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/#zr-portfolio) | Destination loaded; not-found template absent |
| [hera](https://zenithdeveloper.com/projects/hera/) | Not-found template | [Matching collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/#zr-portfolio) | Destination loaded; not-found template absent |
| [zenith-d1](https://zenithdeveloper.com/projects/zenith-d1/) | Not-found template | [Matching collection](https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/) | Destination loaded; not-found template absent |

## Verification

- All seven tested navigations resolved to the expected collection. Six arrived at its existing portfolio anchor; the D1 destination contained the Zenith D1 name.
- WordPress listed the saved rules as 301. Browser navigation verified destination behavior, not raw response headers independently. Some navigation waits timed out after the destination had already loaded; the loaded page DOM and URL were then inspected.
- Existing /projects/ and /services/ rules were observed and preserved. Unmatched download, missing resource URLs and unrelated shop-like paths were not given speculative redirects.
- No cache configuration change or new project availability claim was made.

## Outcome limitations and follow-up

This restores visitor journeys; it does not establish ranking gains, backlink recovery or new traffic. Anonymous/mobile and raw HTTP checks, Google recrawl/report refresh, and measurement of actual impressions, clicks and conversions remain pending. Evaluate unresolved resources against verified replacements before changing their handling. No private Search Console report metrics or authenticated screenshots are included.

![Redirect recovery workflow](phase-124-project-url-recovery.svg)
