# Buyer guide: ready versus off-plan decision navigation

**Date:** 29 December 2026 (Dubai)  
**Status:** implemented, publicly rendered and Google live-test verified  
**Source:** https://zenithdeveloper.com/best-dubai-property-for-investors-uae/  
**Destination:** https://zenithdeveloper.com/zenith-off-plan-offer/

## Problem and approach

The investment buyer guide had a ready-versus-off-plan comparison, but lacked a contextual route to the company's project-specific payment information. Its existing title, description and canonical were retained. The intervention adds specific timing and ownership-cost comparison criteria without promising returns or changing current offer terms.

## Engineering

The initial Elementor widget filter did not affect the final rendered article because an existing `the_content` filter replaces the relevant section at priority 110. The same snippet was corrected to a late `the_content` filter (priority 999), limited to the main query, main loop and page 10761; admin and feeds are excluded. A single exact-match guard and duplicate-URL guard prevent repeated or ambiguous replacements. The existing DLD project status link and all other content were retained. Roll back by deactivating the snippet named **Zenith buyer guide – ready vs off-plan payment comparison**.

## Evidence

| Check | Observed result |
| --- | --- |
| WordPress | Corrected snippet saved and active |
| Publicly rendered page | New paragraph present in ready-versus-off-plan section |
| Internal link | Same-tab HTML anchor to the off-plan offers page |
| Canonical | Self-referencing canonical |
| Robots | Index, follow |
| Enquiry | Existing enquiry anchor and form elements remained present; no submission performed |
| Google indexed inspection | URL is on Google |
| Google fresh live test | 29 Dec 2026, 2:29 PM; URL available to Google; page can be indexed |
| Google tested HTML | New paragraph and exact destination anchor confirmed |

## Journey

```mermaid
flowchart LR
    A[Organic search] --> B[Buyer guide]
    B --> C[Ready vs off-plan decision criteria]
    C --> D[Project payment options]
    D --> E[Existing enquiry pathway]
```

## Measurement boundaries

This is verified implementation evidence, not a measured organic traffic or ranking gain. Compare subsequent Search Console performance over comparable periods and genuine qualified enquiries; keep confidential analytics private. A Google live test demonstrates accessibility and fetched content, not guaranteed indexing of the new text or a ranking improvement.

Implementation: [PHP](../implementation/2026-12-29-buyer-guide-off-plan-decision-navigation.php). No credentials, personal data, or confidential analytics are included.
