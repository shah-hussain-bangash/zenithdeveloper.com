# Phase 337 — Homepage branded search and budget navigation

Date: 2026-12-28 (Dubai).
Target: https://zenithdeveloper.com/

## Findings
The 28-day Search Console comparison showed fewer homepage clicks, weaker overall CTR and average position despite more impressions. Core developer-brand variants retained or gained clicks, whereas the broader group-brand query lost clicks. Current brand title, description, Organization/WebSite schema, project links and canonical were already present. No evidence justified broad metadata rewriting or ranking claims.

The visible footer "Find a home by budget" link used a fragment not present as an element ID. A click test confirmed the existing JavaScript handler did open the questionnaire; this was not a failed form or proven lost conversion. It lacked a resolved fallback fragment and dialog accessibility attributes.

## Implementation
A reversible front-page-only WordPress snippet applies exact guarded string replacements to the generated footer link and its click selector. The link now uses the existing #zm-holder destination, preserves its ID and modal handler, and has aria-haspopup=dialog and aria-controls=zm-home. The legacy hash-trigger path is preserved. No changes to the questionnaire, form processing, homepage metadata, project content or schema.

## Verification
WordPress confirmed activation. Reloaded page showed the corrected link, valid target and dialog attributes. Visible fragment scan found no unresolved internal fragments. Clicking the link opened the existing modal; the close control returned the dialog to its inline holder. No enquiry or personal data was submitted. Homepage title and self-canonical remained unchanged.

Google URL Inspection confirmed indexed status. Fresh live test at 1:53 PM Dubai time reported URL available to Google and page can be indexed. The dynamic budget interaction was verified in the browser, not in Google tested HTML.

## Monitoring and rollback
Track branded query/page clicks and CTR, and measure genuine qualified leads separately. No ranking or traffic recovery claimed. Deactivate only the dedicated Phase 337 rule to roll back.

Public-safe evidence only. Private analytics metrics, credentials, account details and admin identifiers omitted.
