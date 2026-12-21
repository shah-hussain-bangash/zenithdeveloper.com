# Phase 176 — Cache migration preflight

Date: 2026-12-21

## Status

Preflight only; implementation and post-migration performance validation remain pending. Hosting-level access has not yet been established. No production configuration change was made in this phase. The previous phase's rollback remains the last verified migration state.

## Safety gates

- Preserve a known-good restore point and verify the rollback procedure before changes.
- Identify the owner and purpose of the existing WordPress page-cache drop-in before modifying it. If host-managed, consult the hosting provider and do not replace it unilaterally.
- Avoid overlapping page-cache implementations. Preserve a reversible copy of any confirmed obsolete drop-in outside the public web root; do not permanently delete it.
- Verify the replacement plugin creates its own valid configuration and serves cached anonymous requests. Use the conservative Simple caching mode initially.
- Verify the public homepage, key landing pages, navigation and enquiry UI. Exclude dynamic or personalized responses from caching; do not submit a live test enquiry without a controlled test plan.
- Roll back immediately on errors or broken functionality.
- Retest mobile performance using comparable PageSpeed Insights runs; distinguish lab measurement from field Core Web Vitals and avoid attributing unrelated measurement variation to the migration.

## Evidence

- Previous phase: [Phase 175 rollback and retest](phase-175-cache-migration-rollback-retest-2026-12-21.md).
- Reference: [WP Super Cache official troubleshooting documentation](https://wordpress.org/plugins/wp-super-cache/#description).
- No new post-migration score or traffic gain is claimed.

## Next gate

Establish authorized hosting access, determine drop-in ownership, then proceed with the controlled migration only if the rollback and ownership checks pass.
