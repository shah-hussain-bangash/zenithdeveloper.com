# Investment guide — noninterrupting property planner

Date: 31 December 2026
Production URL: https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/

## Finding
A timed scroll trigger in the existing property and payment planner opened its modal at 30% scroll, interrupting the investment guide. The planner already supports exact-path exclusions and deliberate activation. The separate article enquiry form and existing navigation are present.

## Published scope
Added this single exact pathname to the existing automatic-scroll exclusion list, and added a single idempotent, page-scoped “Find a home by budget” link using the existing voluntary activation mechanism. Did not change the 30% threshold or existing exclusions for other routes. No pricing, inventory, lead handling or translation changes. WPCode reported the snippet updated and active; persisted full source matched the prepared revision exactly. Only the narrowly scoped implementation patch is archived, not the complete planner source.

## Production and live verification
- 390 × 844 emulated viewport: unique voluntary CTA present; three other hero links and enquiry form retained.
- Market evidence keyboard jump reached about 49% scroll; heading visible at approximately 140–240 px, planner closed.
- Enquiry keyboard jump reached about 92% scroll; form present, heading about 140–268 px, planner closed.
- Voluntary CTA opened the planner modal, language selection progressed to own-use/rental options; close returned keyboard focus to the CTA.
- No contact data entered, no form submitted, no test lead generated. Full calculation and lead delivery not tested.
- No document horizontal overflow after dismissal. Comparison wrapper remained 327 px at 390 px viewport.
- Existing SEO title, H1, self-canonical and index/follow retained.
- Fresh Google Search Console live test available to Google and page can be indexed; tested HTML contained the new CTA identifier/label and exact added pathname in existing scroll trigger. Existing 30% condition retained.
- Physical-device, anonymous/desktop visitor tests and matched-window traffic and conversion outcomes remain pending. No claim of indexed-version replacement, ranking or traffic increase. Other routes were not interaction tested; unchanged per exact source comparison.

Rollback: restore preceding active WPCode revision. See [sanitized patch](../implementation/2026-12-31-investment-planner-opt-in-patch.md).
