# Investment strategy guide — opt-in property planner

Date: 31 December 2026 (Dubai). Production URL: https://zenithdeveloper.com/dubai-property-investment-strategies/

## Diagnosis
A broad investment-intent query showed growing impressions but declining average position and clicks. The strategy guide lost visibility relative to its preceding comparison period. The general investment and residential guides already included contextual links to this strategy guide; metadata and headline already reflected strategy/worksheet intent. No redundant content changes were made. Confidential search metrics are omitted.

At a 390px emulated mobile viewport, the five-step worksheet shortcut reached its target without a modal, but the enquiry shortcut triggered the automatic property planner and overshot the form.

## Correction
In the existing WPCode planner, append the exact strategy guide pathname to the automatic-trigger exclusion list and insert a unique voluntary budget planner link within the strategy quick-links navigation. Existing planner logic, other routes, footer link, inventory and lead logic were retained. The saved code matched the prepared patch.

## Live verification
- At 756px, worksheet and enquiry shortcuts reached their destinations without a modal.
- Fresh 390px emulated mobile view: one voluntary planner link, no horizontal document overflow.
- Enquiry shortcut reached the section 46px from viewport top at about 92% scroll, with the form present and no open planner modal.
- Keyboard activation opened the planner. English advanced to the own-or-rent question; close restored focus to the voluntary link.
- Search Console indexed status: URL is on Google.
- Google live test 10:43 Dubai: URL available to Google; page can be indexed; one valid breadcrumb item.
- Google-tested HTML contains the exact route exclusion, strategy navigation selector and voluntary CTA identifier.

## Limits
Signed-in emulation, not physical-device or anonymous testing. Lead submission/delivery and full planner calculations were not tested. No new traffic or ranking uplift is claimed; compare matched post-recrawl periods. No confidential analytics, credentials or personal data are included.

[Scoped implementation patch](../implementation/2026-12-31-strategy-planner-opt-in-patch.md)
