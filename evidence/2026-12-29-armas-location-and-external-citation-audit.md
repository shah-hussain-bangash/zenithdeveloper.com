# Armas project entity consistency and external citation recovery

Date: 29 December 2026

## Problem and verification

The [off-plan offer](https://zenithdeveloper.com/zenith-off-plan-offer/) displayed Armas as Jumeirah Village Circle in the inspected live authenticated browser. The dedicated [Armas project page](https://zenithdeveloper.com/zenith-armas/) and [Property Finder](https://www.propertyfinder.ae/en/new-projects/zenith-developers/armas-by-zenith), [Bayut](https://www.bayut.com/for-sale/apartments/dubai/dubai-south/residential-district/armas-by-zenith/) and other third-party references identify Dubai South.

Elementor editor failed to load its edit panel. No plugin settings, theme, price, or payment terms were changed. A reversible existing Code Snippets workflow activated a server-side render filter restricted to the off-plan page and the exact Armas text widget.

| Project | Before | After (authenticated live reload) |
|---|---|---|
| Zenith J1 | Jumeirah Village Circle | Jumeirah Village Circle |
| Armas | Jumeirah Village Circle | Dubai South |
| Manarina | Dubai South | Dubai South |

Validation: WordPress snippet showed active status; fresh rendered browser DOM showed all three labels, self-canonical URL, and an existing enquiry form. Google Search Console showed URL indexed, HTTPS, and one valid breadcrumb. Fresh live test passed at 1:16 PM Dubai time on 29 December 2026: URL available to Google, page can be indexed, one valid breadcrumb. Fetched HTML showed ARMAS heading followed by widget fb96192 and Dubai South text; self-canonical and index/follow directives confirmed. A separate anonymous-browser cache test and lead delivery remain pending. No indexing request was submitted.

[Reversible implementation](../implementation/2026-12-29-armas-location-correction.php). Deactivate only the named snippet to roll back. The stored Elementor widget remains unchanged; replace the original label in Elementor once editor access is restored, then deactivate the fallback after validating both paths.

## New editorial citation prospects (not acquired backlinks)

| Prospect | Public corroboration | Suggested action |
|---|---|---|
| [ERE Homes](https://erehomes.ae/projects/armas/) | Armas in Dubai South, developer named | Request optional editorial link to official project page |
| [PropertyPulse](https://propertypulse.ae/projects/armas) | Project and developer association | Request official project reference and current verified information |
| [IZBA](https://izba.ae/en/developers/zenith-ventures-real-estate-development/projects/armas-813599097) | Dubai South location and developer association | Reconcile project status against approved documents before asking for updates |
| [Mitchell's](https://www.mitchellscommercialrealty.com/off-plan/armas) | Dubai South location and developer association | Ask for source link; reconcile registry-derived details with authorized source |

These public search results show mentions, not verified backlink presence, publisher approval, or endorsement. Sources differ on status, handover, and availability; obtain current approved project records before proposing commercial changes. No new outreach was sent, payments made, or links acquired in this phase.

## Measurement
Track relevant project impressions, clicks, CTR, qualified enquiry events and GA4 referral sessions by publisher; exclude labeled synthetic monitoring. The correction reduces location ambiguity but no ranking, traffic or conversion uplift is claimed.
