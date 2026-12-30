<?php
/**
 * Source migration reference for the existing Phase 98 WordPress PHP snippet.
 * NOT a separate WordPress snippet; does not register hooks or write to the DB.
 * The actual change was applied in the active snippet UI, inside
 * zenith_phase98_hub(), whose guard limits the rendering to page 8957.
 * This helper reproduces the exact source substitution, or reverses it.
 */
function zenith_20261230_hub_link_source_migration(string $source, bool $rollback = false): string
{
    $before = <<<'HTML'
It focuses on documented project details, construction status, ownership costs and delivery checks.</p>
HTML;
    $after = $before . <<<'HTML'
<p>For a budget, net income and exit worksheet, use the <a href="https://zenithdeveloper.com/dubai-south-real-estate-developers/">Dubai South property investment planning guide</a>. To compare the evidence across shortlisted developers, use the <a href="https://zenithdeveloper.com/best-dubai-south-property-developers/">Dubai South developer buyer scorecard</a>. This developer and builder checklist remains focused on the contracting entity, delivery responsibilities and project documentation.</p>
HTML;
    if (strpos($source, 'function zenith_phase98_hub($c)') === false ||
        strpos($source, '!is_page(8957)') === false) {
        throw new RuntimeException('Expected page-specific snippet guard missing.');
    }
    $from = $rollback ? $after : $before;
    $to = $rollback ? $before : $after;
    if (substr_count($source, $from) !== 1 ||
        (!$rollback && strpos($source, $after) !== false)) {
        throw new RuntimeException('Expected unique source fragment not found or already migrated.');
    }
    return str_replace($from, $to, $source);
}
