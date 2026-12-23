<?php
// Phase 252: page-scoped, exact-match contextual calculator links.
// Code Snippets editor uses this body without the opening PHP tag.
$zenith_phase252_add_calculators = static function ($content) {
    if (is_admin() || !is_page(10814) || !is_string($content)) {
        return $content;
    }
    $needle = 'Compare the full cost of ownership, including transaction expenses, financing, vacancy, maintenance and service charges.';
    if (strpos($content, 'zenith-phase252-calculator-links') !== false || substr_count($content, $needle) !== 1) {
        return $content;
    }
    $addition = ' <span class="zenith-phase252-calculator-links">Use the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a> to estimate acquisition expenses and the <a href="https://zenithdeveloper.com/dubai-property-rental-yield-calculator/">Dubai property rental yield calculator</a> to compare illustrative gross and net yields using your own assumptions.</span>';
    return str_replace($needle, $needle . $addition, $content);
};
add_filter('elementor/widget/render_content', $zenith_phase252_add_calculators, 99999);
add_filter('elementor/frontend/the_content', $zenith_phase252_add_calculators, 99999);
add_filter('the_content', $zenith_phase252_add_calculators, 99999);
