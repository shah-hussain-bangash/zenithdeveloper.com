# Page-scoped PHP patch — buyer hero decision summary

Update the final replacement in existing active Phase 329 PHP snippet for page 10761. Do not install as a separate snippet.

Before:
```php
return str_replace( $heading, $new_heading . $nav, $html );
```

After:
```php
// Surface the existing buyer decision criteria before promotional content.
$summary = '<p id="zenith-buyer-hero-answer" style="max-width:680px;margin:12px 0 4px;color:#e1e8ed;font-size:16px;line-height:1.55;font-weight:400">The best investment depends on your goal. Compare total ownership costs, comparable rents and downside risks. For off-plan homes, also check staged payments and documented handover terms.</p>';
return str_replace( $heading, $new_heading . $summary . $nav, $html );
```

Existing page guard, single-match guard, H1 and schema alignment, navigation and comparison table fixes remain unchanged. The server-rendered summary is unique and appears before quick links. Roll back by restoring the original return and removing the summary assignment. No unrelated code or private data included.
