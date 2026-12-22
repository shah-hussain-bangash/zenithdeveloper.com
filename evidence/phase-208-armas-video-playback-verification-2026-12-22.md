# Phase 208 — Armas project video accessibility and editorial follow-up

**Date:** 22 December 2026 (Dubai)  
**Website:** https://zenithdeveloper.com/  
**Scope:** identify a genuine project video, validate playback, prepare a targeted follow-up.  
**Status:** alternative video found and playback verified in connected Chrome; recipient and independent anonymous-device validation pending.

## Investigation

| Surface | Observed result |
|---|---|
| [Armas virtual tour](https://zenithdeveloper.com/armas-zenith-virtual-tour/) | Rendered a navigable interactive panorama with zoom/fullscreen controls, not a conventional video player. The initial DOM inspection found no video/source/iframe/embed elements. |
| [Zenith Update Armas project portal](https://www.zenithupdate.com/projects/armas/) | Opened the Video resource tab. It displayed no published content for that selection and no video player/source was observed. |
| Existing WordPress media library | Filtered to Video; located a Zenith-hosted MP4 titled Armas Site Visit(1), file type video/mp4. Used the existing asset without modifying, uploading, or recompressing it. |

**Candidate direct media URL:** https://zenithdeveloper.com/wp-content/uploads/2026/10/Armas-Site-Visit1.mp4

The MP4 is a construction-progress/site-visit clip (visual review showed construction elements). It is not a rendered completed-home tour. No claim is made that a listing platform will accept this type of media.

## Reproducible playback verification

Method: navigated directly to the observed MP4 file URL in a new connected Chrome tab, observed the HTML video element's playback metadata, then repeated after setting a mobile-sized viewport. Read-only observations; no site settings changed.

| Test | First observation | Later observation | Outcome |
|---|---:|---:|---|
| Desktop Chrome | 6.496 s | 19.550 s | Playback advanced |
| Chrome at 390 × 844 CSS pixels | 5.652 s | 13.306 s | Playback advanced |

- Media duration: 36.802993 seconds.
- Intrinsic video dimensions: 1920 × 3413 pixels (portrait).
- HTML media readyState: 4 (HAVE_ENOUGH_DATA) during both playback tests; paused=false; no reported media error in sampled observations.
- Mobile-sized rendered video bounds: 390 × approximately 693 CSS pixels.
- Temporary viewport override restored after testing.
- Direct URL is not an admin or token-bearing link. Browser was nevertheless connected to an existing signed-in session; independent anonymous access and actual mobile-device playback were not established. An independent web retrieval tool could not access the binary URL; this does not distinguish unsupported media retrieval from access restrictions.

## Follow-up and evidence boundaries

- Prepared one reply draft in the existing listing-platform conversation. The draft includes the existing direct MP4 URL, accurately describes the site-visit format, and requests confirmation of accessibility and format suitability.
- Read back the saved draft and confirmed DRAFT status; no outgoing message sent.
- Previous outreach correspondence, support references, personal identifiers, attachments and draft IDs are intentionally excluded.
- No production website or project portal modification was needed for this alternative URL. The original panorama is preserved.
- No listing-platform acceptance, acquired backlink, indexed referring URL, new organic sessions or lead improvement verified.

## Next validation

After owner approval, send the prepared reply. Obtain recipient confirmation that the link opens and fits listing specifications. If a true walkthrough, smaller file, or different hosted format is required, use only authorized project footage. Before making any public linking changes, independently test anonymous access and media playback on real mobile devices. Verify any eventual referring-page link by source URL, target URL, anchor, link relation and observed date.

**Result:** 1 existing official video located; 2 playback viewport checks passed; 1 reply draft prepared and verified; 0 messages sent; 0 new confirmed backlinks.
