# Phase 138 — Homepage image attribute remediation attempt
21 December 2026 (Dubai)

## Objective
Address the previously measured homepage loading and layout stability issues without altering the design or unpublished Elementor autosave.

## Observed public DOM baseline
- Three hero WebP images: Manarina 1280×725, J1 1280×928, Armas 1280×853.
- The first hero image already has high fetch priority and a matching image preload. Other hero slides already specify lazy loading, and Armas has a desktop low-priority preload.
- The offscreen atlas iframe is already lazy; no video tag found.
- Eleven relevant image elements (hero, project cards, map thumbnails and logos) lacked explicit width/height attributes. Three hidden map thumbnails and the footer logo lacked lazy loading attributes. CSS already gives these samples explicit rendered sizes; adding intrinsic dimensions may improve resilience, but actual CLS/LCP effect is unmeasured.

## Attempt and rollback
A reversible page-scoped image attribute filter was created and activated. Initial live inspection found no attribute changes. A corrected filter was attempted; the editor inadvertently appended the old code to the replacement, which was detected and corrected with verified exact replacement. Live inspection after both attempts, including a cache-busting query URL, still showed no attribute changes. The Phase 138 snippet was deactivated using the individual snippet-list switch and the inactive state was confirmed. No global cache purge or homepage autosave restoration was performed.

## Final verification
The unmodified homepage loaded with its title, H1, self-canonical, index/follow directives, high-priority hero image and all three Phase 135 contextual links intact. The active image optimization was not retained. No site outage was observed during final checks; no broader availability test or new PageSpeed/Lighthouse run completed.

## Next
Resolve the existing homepage autosave decision before editing the actual Elementor image markup; verify exact source dimensions and retain the hero's existing loading priority. Test a staging/preview version, mobile and anonymous desktop, then run repeated matched mobile PageSpeed tests and inspect LCP phase breakdown. No new scores or traffic uplift claimed.
