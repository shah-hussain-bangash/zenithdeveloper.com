# Investment opportunities mobile anchor navigation

Date: 31 December 2026
Production URL: https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/

## Reproduced issue
At a 390 × 844 emulated viewport, the existing market evidence link set its intended hash but the target heading settled at approximately -80 px from the viewport top. Layout shifts and smooth scrolling made the previous offset marker unreliable. Separately observed timed promotional dialog could cover the page. No search analytics or personal data included.

## Production change
Extended the already-active, exact-page Phase 342 snippet. Preserves all existing href destinations and native fallback. Adds a narrow-screen (maximum 767 px) delegated click handler only for the three known hero links; targets actual section headings, preserves navigation history, transfers keyboard focus and corrects position immediately plus three bounded checks (250/700/1400 ms) after layout shifts. New interaction cancels remaining corrections. Desktop navigation and direct fragment URLs continue their existing native behavior; no site-wide modal or scroll settings changed. The archived complete PHP replaces the existing snippet, not a parallel activation.

## Verified
- WordPress reported active snippet updated; saved source matched prepared revision.
- 390 × 844 emulated viewport: evidence heading arrived at about 140–239 px, comparison heading 140–275 px, enquiry heading 140–269 px; all three keyboard activations set the intended hash and focused H2. Comparison and enquiry tests run after dismissing the promotional dialog.
- Direct pointer activation of market-evidence link set exact hash and heading at about 140 px, but timed promotional dialog opened over the content. After dismissal, heading remained visible at roughly 204–304 px and focused H2.
- Existing three hero hrefs, H1, canonical and 327 px comparison wrapper retained; enquiry region contains form. No lead submission.
- Fresh Google Search Console live test: URL available to Google; page can be indexed.
- Google-tested HTML includes script ID, target map, narrow-screen matchMedia guard, exact hero selector and history fragment handling.

## Follow-up and rollback
Timed promotional dialog remains independently capable of obscuring navigation and was explicitly dismissed for unobstructed testing. Its configuration was not changed. Full physical-device, anonymous and desktop interaction tests, other viewport sizes, direct deep-link behavior, browser back/forward and measured organic or conversion uplift remain unverified. Google live test does not establish new indexed version or ranking gains. Restore previous active Phase 342 revision if needed.

[Complete revised PHP](../implementation/2026-12-31-investment-mobile-anchor-navigation.php)
