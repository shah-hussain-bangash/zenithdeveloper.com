# Phase 254 — Commercial keyword recovery and internal referral

Date: 2026-12-23 (Dubai). Website: zenithdeveloper.com.

## Investigation

Google Search Console Web search: latest 28 days vs preceding 28 days. Property-wide clicks, CTR and average rankings declined while impressions grew. Impression-sorted queries included Dubai property investment, best property investment in Dubai, Dubai real estate investment, best real estate investment in Dubai, and developer comparisons. The exact query "best property investment in dubai" showed increasing impressions, no clicks in the latest window and a weaker aggregate ranking. The exact-query Pages report showed a clear dominant landing page, with smaller impression distributions to several other guides. Page-level impressions are not additive to property-level impressions, so this does not imply a proven causal cannibalization penalty.

## Intent and evidence-led decisions

- Primary residential buying-intent URL: https://zenithdeveloper.com/best-dubai-property-for-investors-uae/
- The primary guide already has a query-aligned title ("Best Property Investment in Dubai | Compare Areas & Costs"), unique description, self-canonical, index/follow directives, comparison example, purchase checklist and two calculator links. Preserve these rather than rewrite again.
- Secondary https://zenithdeveloper.com/top-investment-projects-in-dubai/ has a distinct project-comparison title, self-canonical and a visible link to the buyer guide.
- Secondary https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/ has distinct investment-route content, self-canonical and several existing contextual buyer-guide links.
- The strategy guide also appeared in the exact-query report; its rendered content was not audited this phase.
- No deletion, redirect or canonical consolidation is justified by overlapping impressions alone. Maintain differentiated intents.

## Verified improvement

The https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/ guide had no visible buyer-guide link (and no matching link outside admin navigation). Its location-risk paragraph provided a relevant referral opportunity.

Activated a WordPress Code Snippets change scoped to page ID 10814: exact single sentence match, marker guard for idempotence, and a single contextual link to the primary buyer guide, preserving the existing risk text. The change is reversible by deactivating only the Phase 254 snippet.

Source: [versioned implementation](../implementation/phase-254-risk-to-buyer-guide-link.php), commit d75a00d46b94a6e1cfd336298d92f30ae6c45734.

## Verification after activation

- Editor displayed activation confirmation.
- Reloaded signed-in frontend showed exactly one Phase 254 marker.
- New anchor "Dubai property investment buyer guide" was visible in the location-risk paragraph and linked to the exact primary URL.
- Both Phase 252 calculator links remained visible and unchanged.
- Risk guide retained title "Property Investment in Dubai | Risk & Safety Guide", self-canonical and index/follow directives.
- Primary destination had already been opened and checked in this phase.

Google live rendering and anonymous cache verification for the new anchor remain pending. Phase 253 reported a same-day recrawl quota limit; no additional recrawl was attempted in Phase 254. Search ranking, CTR and click uplift have not yet been established. Monitor the exact query and compare page-level performance over comparable windows.

Private analytics counts, private account identifiers and raw screenshots are intentionally omitted.
