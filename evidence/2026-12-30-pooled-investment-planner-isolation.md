# Pooled investment guide: isolate residential planner automatic trigger

**Date:** 2026-12-30 (Dubai)  
**Status:** Production deployment verified.

## Issue
During the previous direct-offer link test, the residential language and budget planner opened automatically while navigating from the [pooled investment guide](https://zenithdeveloper.com/pool-investment-partnership-in-dubai/), before the investor could reach the dedicated offer. Closing the modal allowed navigation, but introduced an avoidable interruption. This is a buyer-path correction, not an organic ranking guarantee.

## Scope and implementation
The existing active WPCode PHP snippet contains the planner JavaScript and the original 30% scroll trigger. The prior J1 exact-path exclusion was expanded to include the pooled investment guide. The normalized pathname comparison handles trailing slashes; no other path was added. Manual handlers and original behavior outside those two paths were left intact. The entire editor content was compared with the intended single replacement before saving, and WordPress displayed “Snippet updated.”

[Exact implementation diff](../implementation/2026-12-30-pooled-investment-planner-isolation.patch) is a one-line patch fragment for the existing snippet, not a standalone plugin. Roll back by restoring the previous J1-only guard.

## Verification
| Check | Result |
| --- | --- |
| Guide loaded the revised guard | Confirmed in rendered live page |
| Guide scrolled to end (100% of scrollable height) | No automatic modal |
| Contextual offer link clicked | Direct navigation without dismissal |
| Dedicated offer | Resale and retention routes, D1/D3 headings, and enquiry button visible |
| Prior J1 route | Revised guard present; automatic modal closed on availability anchor |
| J1 manual budget planner | Opened on request and dismissed normally |
| Path predicate | 8/8 expectations passed, including trailing slash and non-target paths |

No enquiry was submitted. Commercial terms, inventory and pricing were not edited. The browser checks used the existing authenticated session; anonymous cache, mobile, alternate browser and Google live crawl checks remain pending. Other paths were tested by predicate only, not live regression in this phase. No new organic traffic or qualified lead uplift has been established.

This report omits confidential analytics, credentials, personal information, and private data.
