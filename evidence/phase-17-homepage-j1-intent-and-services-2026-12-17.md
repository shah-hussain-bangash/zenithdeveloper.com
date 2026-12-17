# Phase 17 — Homepage/J1 search-intent audit and development service metadata
17 December 2026 (Dubai). Website: https://zenithdeveloper.com/. Actual sanitized Search Console rows and live DOM transcription, not screenshots.

## Three-month Search Console baseline
Web search from Sep 16–Dec 15, 2026: 966 clicks, 98.6K impressions (rounded), 1% CTR, average position 20.7. 115 page rows in report. Same window as Phase 11; not a post-change result.

| Page | Clicks | Impressions | CTR | Position |
|---|---:|---:|---:|---:|
| / | 451 | 8,271 | 5.5% | 12.8 |
| /home-zenith-developer/ | 2 | 61 | 3.3% | 3.6 |
| /home-new/ | 0 | 119 | 0% | 7.4 |
| /zenith-home/ | 6 | 439 | 1.4% | 9.8 |
| /zenith/ | 15 | 1,476 | 1% | 12.8 |
| /project-zenith-developer/ | 4 | 369 | 1.1% | 11.5 |
| /zenith-j1/ | 47 | 2,394 | 2% | 7.4 |
| /zenith-j1-tower/ | 5 | 478 | 1% | 14.7 |
| /zenith-j1-2/ | 0 | 302 | 0% | 7.2 |
| /zenith-j1-apartments/ | 0 | 121 | 0% | 30.2 |
| /zenith-j1-plan/ | 0 | 35 | 0% | 26.6 |
| /real-estate-development-partnerships/ | 37 | 1,024 | 3.6% | 16.8 |
| /full-inhouse-construction-services-in-dubai/ | 4 | 502 | 0.8% | 19.7 |
| /full-service-dubai-real-estate-developer/ | 3 | 655 | 0.5% | 19.0 |
| /in-house-project-execution-dubai/ | 1 | 149 | 0.7% | 23.0 |
| /inhouse-property-development-services-in-dubai/ | 0 | 186 | 0% | 23.9 |
| /best-developer-with-full-inhouse-services/ | 0 | 47 | 0% | 11.7 |

### Exact branded query distribution
“zenith j1”: 8 property clicks, 90 impressions, 8.9% CTR, position 2.3:
- /zenith-j1/: 5 clicks, 88 impressions, 5.7%, pos 2.4.
- /: 3 clicks, 87 impressions, 3.4%, pos 7.2.
- /zenith-j1-tower/: 0 clicks, 35 impressions, pos 7.7.
- /zenith-j1-2/: 0 clicks, 28 impressions, pos 7.0.

“zenith developer”: 75 clicks, 236 impressions, 31.8% CTR, pos 2.7.
- /: 66 clicks, 235 impressions, 28.1%, pos 2.7.
- /contact/: 8 clicks, 159 impressions, 5%, pos 1.2.
- /zenith/: 1 click, 151 impressions, 0.7%, pos 1.5.
- /home-zenith-developer/: 1 click, 13 impressions, 7.7%, pos 1.0.
- /zenith-home/: 0 clicks, 33 impressions, pos 1.3.
- /zenith-j1/: 0 clicks, 110 impressions, pos 1.0.

Page-level appearances can overlap, and are not additive to query/property metrics. Distinct page purposes and exact-query shared appearances are evidence of overlap, not proof of harmful cannibalization.

## Decisions
Homepage is dominant. Three similar legacy home variants combine 8 page clicks and 619 impressions across three months. Recommend 301 consolidation to / only after owner confirms these are obsolete, campaign use checked, content parity verified, with sitemap and internal links adjusted. Owner asked which choice is best; confirmation of obsolete usage not yet received. No redirect applied. /zenith/ has meaningful clicks and potentially distinct corporate content; retain until distinct purpose confirmed. Original /zenith-j1/ is the leading search asset; do not redirect it to /zenith-j1-2/ automatically. Compare project content, booking and campaign use, backlinks and current user journey; preserve floor-plan and apartment availability pages if distinct. No new H1 changes: editor recovery remains pending.

## Published metadata
| URL | Before title | Verified new title |
|---|---|---|
| /real-estate-development-partnerships/ | Real Estate Development Partnerships for Investors - 2026 | Real Estate Development Partnerships in Dubai \| Guide |
| /full-inhouse-construction-services-in-dubai/ | Full Inhouse Construction Services in Dubai Expert UAE -2026 | In-House Construction Services in Dubai \| Zenith |
| /full-service-dubai-real-estate-developer/ | Full Service Dubai Real Estate Developer & Investment Guide | Full-Service Dubai Real Estate Developer \| Zenith |

Descriptions:
- Partnerships before: Explore Real estate development partnerships in Dubai for high ROI, tax-free income, secure investments, and long-term growth opportunities today.
- New: Explore Dubai real estate development partnerships, including partner roles, financing, project structure, due diligence and risk management.
- Construction before: Get full inhouse construction services in Dubai with expert design, planning and execution for residential and commercial projects delivered on time.
- New: Explore integrated construction services in Dubai, from design and planning to project execution, for residential and commercial developments.
- Full-service before: Partner with a full service Dubai real estate developer to explore top investment opportunities, luxury projects, and high ROI property deals in Dubai.
- New: Explore end-to-end Dubai property development services, from project planning and construction to turnkey delivery and residential or commercial projects.

Fresh public DOM verified all six new fields and three matching self-canonicals, index/follow and unchanged single H1s. No body edits, H1 changes, redirects, raw HTTP status tests, cache or hosting changes. Future AEO content should distinguish partner roles/contractual steps, construction phases/quality documentation, and full-service lifecycle scope rather than repeat investment benefits. No new backlinks; outreach drafts remain unsent.

## Sitemap monitoring
GSC submission Dec 17, last read Dec 16, status Success, 96 discovered pages, zero videos. Phase 16 current 89-URL inventory remains the latest live XML observation; reprocessing unconfirmed. No new resubmission or indexing request made. No ranking improvement claimed.
