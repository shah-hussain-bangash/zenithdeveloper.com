# Phase 286 — Branded homepage, portfolio and journal search intent

Date: 2026-12-23 (Dubai). Sanitized public evidence.

## Diagnosis
A comparison of consecutive 28-day Google Search Console Web query windows filtered for "zenith" showed lower branded clicks and CTR, lower average ranking, and slightly higher impressions. The exact group query had fewer clicks despite greater demand. The homepage captured the clicks while secondary pages appeared for the same query. Overlap is an observation, not proof of causal cannibalization. Private report rows and account details are excluded.

The public homepage serves residential developer navigation; the residential portfolio serves project-specific evaluation; the journal serves educational buying and investment research. The separate /zenith/ group portfolio is live and self-canonical, describes construction/design/interior and development services, and links to the current homepage and project collection. It was retained. No new redirect or canonical consolidation was justified.

## Deployed
Reversible, path-scoped WordPress snippet, exact paragraph uniqueness guard, with homepage and journal HTML title/description and social metadata corrections. Source: [implementation](../implementations/phase-286-branded-home-portfolio-journal.php), commit c9980a92d625b1e8372675ae03c20d42d1486f03.

| URL | Verified HTML title | Content change |
|---|---|---|
| https://zenithdeveloper.com/ | Zenith Developer Dubai — Zenith Group Residential Projects (separator is a vertical bar) | Brand direct answer plus J1, Armas, Manarina and project portfolio links |
| https://zenithdeveloper.com/blog/ | Zenith Journal — Dubai Property Buying & Investment Guides (separator is a vertical bar) | Editorial intent with project portfolio and sales enquiry links |
| https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/ | Zenith Developer Projects — J1, Armas, Manarina & A2 (separator is a vertical bar) | Phase 285 title/description preserved; clearer release and inventory distinction, journal and qualified enquiry links |

Three guarded paragraph replacements, eight contextual links and two title/description corrections verified on live pages. Each retained its self-canonical and index/follow robots directive. No invented completion or price claims, no schema changes, no form or analytics implementation changes.

## Verification
WordPress reported the snippet active. All three pages displayed their revised copy and link destinations. Homepage Google URL inspection indicated indexed; fresh live test reported available and indexable. Tested HTML confirmed title, description, canonical, robots and Open Graph title. The displayed HTML excerpt did not independently show the new body marker; body copy was verified via the live website. Portfolio and journal were verified via website, not fresh Google live tests. Direct contact destination https://zenithdeveloper.com/contact/#zb-enquiry had its anchor and an available enquiry form including project, payment-plan and optional bedroom/budget field. No lead was submitted.

## Monitoring
Retain separate brand, project, educational and group-service intents. Compare like-for-like 28-day query windows after recrawl. Track the exact brand search, landing-page distribution, organic clicks, CTR, average position and genuine qualified enquiries. No claim of immediate traffic recovery, Google snippet replacement, AI citations, or GA4 submit event delivery. No private screenshots, identifiers, report rows, customer data, credentials or synthetic traffic included.
