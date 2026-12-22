<?php
// Phase 203 - strengthen investment project comparison links, scoped to page 9917.
// Preserve the recently rewritten primary investment guide, metadata and canonicals.
$zenith_phase203_links = static function ($html) {
    if (is_admin() || !is_page(9917) || !is_string($html)) {
        return $html;
    }
    $before = '<p>For owner occupation, assess commute, amenities and affordability. The <a href="/best-dubai-property-for-investors-uae/">property buyer guide</a> provides a decision checklist. No residential property type guarantees rent or appreciation.</p>';
    $after = '<p>For owner occupation, assess commute, amenities and affordability. The <a href="/best-dubai-property-for-investors-uae/">Dubai property investment buyer guide</a> provides a decision checklist. No residential property type guarantees rent or appreciation.</p>'
        . '<p>For each shortlisted apartment or villa, estimate the total initial outlay with the <a href="/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a>, then compare operating costs and rental income with the <a href="/dubai-property-rental-yield-calculator/">Dubai property rental yield calculator</a>. Use documented unit-specific inputs; these tools provide illustrative estimates, not guaranteed returns.</p>';
    return str_replace($before, $after, $html);
};
add_filter('elementor/widget/render_content', $zenith_phase203_links, 1000, 1);
add_filter('elementor/frontend/the_content', $zenith_phase203_links, 1000, 1);
