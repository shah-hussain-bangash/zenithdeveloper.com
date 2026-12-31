# Residential buyer guide — opt-in property planner

Date: 31 December 2026 (Dubai). Production URL: https://zenithdeveloper.com/best-dubai-property-for-investors-uae/

## Diagnosis
Google Search Console comparison identified a high-priority investment-intent query with declining average position and clicks despite increased impressions. The residential guide was the dominant landing page. Its heading, metadata, internal links and responsive comparison had already been addressed, so no repetitive metadata rewrite was undertaken. The project comparison page already links to the buyer guide and its worked comparison. Absolute analytics and account data are intentionally excluded.

At a 390 px emulated Chrome viewport, activating “Request current unit details” selected the enquiry hash but the automatic property planner opened during scrolling, obstructing access to the form.

## Production correction
The existing WPCode property/payment planner was changed in two places only: add the exact residential buyer pathname to the automatic-trigger exclusion array; append a single voluntary budget-planner link to the existing buyer quick-links nav. Existing automatic behavior on other routes, planner steps, language selection, footer CTA and enquiry flow were retained. Saved code matched the prepared replacement exactly.

## Verified
- Fresh 390 px emulated Chrome page: one voluntary budget link, no horizontal document overflow.
- Enquiry link reached its target at about 90% scroll with the form present and no active planner modal.
- Explicit budget link opened the modal using keyboard activation.
- English advanced to the own-or-rent question; close returned focus to the voluntary link.
- Search Console indexed status: URL is on Google.
- Google live test at 10:36 Dubai: available to Google and can be indexed; valid breadcrumb item.
- Tested HTML contained the exact residential route exclusion, scoped nav selector and CTA identifier.
- No enquiry was submitted; no synthetic traffic campaign was initiated.

## Limits
This is a functional usability improvement, not proof of improved rankings or organic acquisition. Signed-in emulation is not an anonymous or physical-device test. Complete planner outcome, lead delivery, later indexed-version refresh and organic acquisition are not verified. Monitor matched reporting periods after Google recrawls. No confidential analytics or personal data are included.

[Exact scoped implementation patch](../implementation/2026-12-31-residential-buyer-planner-opt-in-patch.md)
