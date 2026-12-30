# Current developer comparison — primary-source link improvement

**Verification date:** 30 December 2026 (Asia/Dubai)

**Target:** [Current 20-developer comparison](https://zenithdeveloper.com/top-20-property-developers-in-dubai/)

## Decision

Preserved the recently updated current editorial shortlist, publisher disclosure, alphabetical order, buyer checks and metadata. Its original twenty profile links had identical visible labels and several used general developer homepages. Replaced nine generic destinations with more specific official project/community pages after public-source verification. Updated every profile link label to name the developer or project, and kept external links opening separately. The internal Zenith project link now opens in the same tab.

## Primary sources checked

| Developer | Named project/community | Verified public destination |
|---|---|---|
| Binghatti | Etherea | [Official project](https://www.binghatti.com/en/projects/binghatti-etherea) |
| Danube | Bayz 102 | [Official project](https://danubeproperties.com/portfolio/bayz102/) |
| Deyaar | ParkFive | [Official project](https://www.deyaar.ae/en/properties/park-five/) |
| Ellington | Belgravia Gardens | [Official project](https://ellingtonproperties.ae/en/property-for-sale/belgravia-gardens-dubailand) |
| Expo City Dubai | Expo Valley | [Official community](https://www.expocitydubai.com/en/expo-living/expo-valley/) |
| Meraas | City Walk | [Official community](https://meraas.com/en/master-development/city-walk) |
| Nshama | Town Square | [Official community](https://nshama.ae/town-square/) |
| Select Group | Six Senses Residences Dubai Marina | [Official project](https://www.select-group.ae/developments/six-senses-residences-dubai-marina) |
| Union Properties | Takaya | [Official project](https://up.ae/takaya-by-up/) |

The remaining eleven destination URLs were retained; no claims are made about a fresh independent retrieval of those eleven. Existing DAMAC developer announcement and OMNIYAT portfolio links are labeled as such, not as exact project pages. Developer-published descriptions do not establish current availability, delivery or investment outcomes.

## Implementation and verification

- Extended the existing scoped current-guide PHP snippet; original title and navigation code preserved.
- Server-rendered replacement requires all twenty original source anchors to match distinct allowlisted URLs exactly. Fails closed if markup drifts, if a source is absent, or if duplicates are present. Subsequent output already containing descriptive references is not reprocessed.
- Fresh signed-in production reload: twenty unique, visible descriptive source anchors; twenty expected destination/label/tab/rel combinations matched; nine destination changes, nineteen external links and one same-tab internal project link.
- One H1, original title, description, self-canonical and index/follow preserved. Existing comparison and enquiry targets each present once; existing comparison navigation preserved.
- At observed 617px viewport, document and client width matched. Other widths and anonymous rendering not independently verified.
- [2025 archive](https://zenithdeveloper.com/dubais-top-20-selected-developers/) freshly loaded with original historical H1, self-canonical, four visible current-guide links and no new source-link marker.

```mermaid
flowchart LR
  A[Named developer profile] --> B[Specific source reference]
  B --> C[Check developer published evidence]
  C --> D[Compare written project terms]
  D --> E[Qualified enquiry]
```

## Limitations

Search Console report navigation timed out; earlier matched-period observations guided prioritization, but no new query-level reading was completed. Fresh Google live URL inspection was not attempted. No ranking, traffic or qualified lead increase is established, and no form submission or external publisher communication was made.

[Complete updated PHP](../implementation/2026-12-30-current-developer-comparison-source-links.php). Use the existing snippet without the leading PHP opening tag. Rollback by removing only the appended 30 December source-reference block.

No confidential analytics values, account identifiers, credentials or private correspondence are included.
