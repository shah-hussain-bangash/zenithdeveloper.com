# Phase 231 — Commercial organic CTR recovery and property-shortlist intent

Date: 22 December 2026 (Dubai). Site: https://zenithdeveloper.com/

## Research and prioritization

Source: verified Search Console Web performance, last 28 days versus preceding 28 days, same URL-prefix property, without page filter initially. Compared aggregate clicks, impressions, CTR and average position, sorted pages by current impressions, then filtered the exact selected page and inspected its query rows.

Observed broad pattern: impressions increased while clicks and CTR fell and average position worsened. The highest-impression page in the page table was `/best-dubai-property-for-investors-uae/`, where impressions more than doubled while clicks declined. Its current page-level average position also worsened, making this a ranking/intent issue, not merely a snippet issue. Relevant observed queries included "best property investment in dubai", "best real estate investment in dubai", and "best investment properties in dubai". These had impressions but no current-period clicks in the selected-page query rows. Aggregate and query-level counts were reviewed privately; the public record avoids publishing new account analytics.

## Existing page and hypothesis

https://zenithdeveloper.com/best-dubai-property-for-investors-uae/

Existing title: Best Property Investment in Dubai | Compare Areas & Costs. H1: How to Choose the Best Property Investment in Dubai. Existing description already aligned with comparison intent, so it was retained. The existing article included the two-property hypothetical example, buyer checklist, ready/off-plan guidance, acquisition-cost and rental-yield calculators. Rather than duplicate or replace them, improve the location-comparison section with a practical per-unit evidence record, in response to buyer comparison query intent. No ranking guarantee, market prices, forecasts or recommendations are inserted.

## Exact before / after

Before:
> Shortlist communities by commute, amenities, building condition, comparable rents and purchase prices. Compare similar unit types and time periods; differences in furnishing, building quality and lease terms can change the result.

After:
> To compare the best investment properties in Dubai for your objective, create one shortlist record per unit: community and building, unit type and usable area, asking price or recorded sale price (with source and date), comparable lease amount and period, recurring service charges, planned maintenance, vacancy assumption, and access to transport and daily services. Keep asking prices separate from completed transactions. Compare like-for-like units by size, furnishing, condition and lease terms before interpreting rental income or purchase value. For off-plan properties, record the written payment milestones and expected delivery separately from any future rental assumptions.

## Implementation

Original source rule "Zenith SEO - differentiate investment opportunity landing pages" contained the exact prior paragraph; the attempt to edit the larger multi-page source did not persist after reopening. No change was made to that rule. A single new Code Snippets rule, **Phase 231 — Dubai investment property shortlist evidence**, was created and activated. Scoped to page 10761, applies at late content priority 999, replaces the existing exact paragraph only if it appears once and otherwise fails closed. This leaves all other page content and other pages unchanged.

Exact implementation (without PHP opening tag):

```php
add_filter('the_content', static function ($content) {
    if (is_admin() || !is_page(10761) || !is_string($content)) {
        return $content;
    }
    $old = '<p>Shortlist communities by commute, amenities, building condition, comparable rents and purchase prices. Compare similar unit types and time periods; differences in furnishing, building quality and lease terms can change the result.</p>';
    $new = '<p>To compare the best investment properties in Dubai for your objective, create one shortlist record per unit: community and building, unit type and usable area, asking price or recorded sale price (with source and date), comparable lease amount and period, recurring service charges, planned maintenance, vacancy assumption, and access to transport and daily services. Keep asking prices separate from completed transactions. Compare like-for-like units by size, furnishing, condition and lease terms before interpreting rental income or purchase value. For off-plan properties, record the written payment milestones and expected delivery separately from any future rental assumptions.</p>';
    if (substr_count($content, $old) !== 1) {
        return $content;
    }
    return str_replace($old, $new, $content);
}, 999);
```

Rollback: deactivate the named Phase 231 snippet. The original existing source rule still has the old paragraph and will render it again.

## Verified live after-tests

- Plugin reported created and activated.
- Fresh public page navigation in signed-in WordPress browser showed the full new paragraph exactly once; old exact paragraph count zero.
- Self-referencing canonical and index/follow robots retained.
- Title and description unchanged.
- Existing hypothetical comparison table and both contextual calculator links retained:
  - https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/
  - https://zenithdeveloper.com/dubai-property-rental-yield-calculator/
- Enquiry form element remained present. No form submitted.

## Limits and next steps

This is an on-page implementation with direct browser verification, not an observed organic uplift. Anonymous/mobile Google live rendering has not yet been independently tested. No recrawl requested during this phase (previous phase reached daily quota). Verify through live URL inspection after deployment and monitor equal-window Search Console page/query performance after sufficient time. Avoid repeatedly changing already-optimized metadata while Google has not processed recent changes.

Evidence: sanitized written observations, exact before/after content and implementation. No private raw Search Console exports or personal information.
