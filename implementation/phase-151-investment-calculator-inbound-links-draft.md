# Phase 151 — Contextual calculator inbound links (deployment draft)

21 December 2026

## Status

PREPARED ONLY. Connected browser returned HTTP 401 on two attempts. No new private Search Console data or WordPress changes verified. Publicly crawled copies of the following guides contain investment planning and rental income sections, but they predate current updates; verify exact current content before editing.

| Source page | Suggested placement |
|---|---|
| https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/ | After a current relevant property cost or planning paragraph |
| https://zenithdeveloper.com/dubai-property-investment-strategies/ | After the current rental-income or ROI methodology section |

## Proposed standalone semantic HTML — do not insert in duplicated responsive sections without checking

```html
<section aria-label="Property investment calculator tools">
  <h2>Plan your Dubai property investment</h2>
  <p>Understand the full acquisition cost before estimating your potential rental income. Compare purchase prices, expenses and vacancy assumptions using these free tools.</p>
  <ul>
    <li><a href="/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a> — estimate your total acquisition budget.</li>
    <li><a href="/dubai-property-rental-yield-calculator/">Dubai property rental yield calculator</a> — compare gross and net operating yield using your own assumptions.</li>
  </ul>
</section>
```

Preserve existing layout, form, title, H1, canonical, schema, and indexing settings. Check existing links to avoid duplication. Validate visible links and both responsive versions, then perform a Google live inspection if needed. Do not make unsolicited outreach or claim a ranking gain before measurement.

## Measurement

Compare matched 28-day Search Console periods after deployment; track each source page and calculator separately. Record impressions, clicks, CTR, average position, and verified enquiry events if attribution is available. Prioritize high-impression queries in positions 4–20 with weak CTR, without repeatedly rewriting recently optimized titles. No baseline refresh or traffic uplift is established in this draft.
