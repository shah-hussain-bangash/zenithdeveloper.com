# Scoped implementation — joint venture enquiry navigation

Applied through the existing WordPress snippets, not as a new plugin.

## Page-specific PHP snippet
Scope: WordPress page 9114 only. Within the existing exact-match content transformations, the two contextual anchors (contact the team; Discuss a non-confidential project brief with Zenith) now use:
```html
href="#zenith-enquiry" data-zenith-jv-local="brief"
href="#zenith-enquiry" data-zenith-jv-local="commitment"
```
The existing unique enquiry section is retained. Do not globally replace contact URLs.

## Existing planner JavaScript
Exact scoped change to the existing path-exclusion array; preserve its surrounding condition and all other code:
```diff
- ['/zenith-j1-2','/pool-investment-partnership-in-dubai','/millionaires-invest-in-dubai-property'].includes(location.pathname
+ ['/zenith-j1-2','/pool-investment-partnership-in-dubai','/millionaires-invest-in-dubai-property','/joint-venture-partnership-in-dubai'].includes(location.pathname
```
This is a fragment of the existing expression, not a standalone script. The editor source was compared in full before save and WordPress confirmed its update.

Rollback: reverse only these two anchor replacements and remove only the added planner exclusion. Recheck public canonical, index directives and form navigation.
