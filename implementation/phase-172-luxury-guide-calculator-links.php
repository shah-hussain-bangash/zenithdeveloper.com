<?php
// Code Snippets: omit opening PHP tag when pasting.
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(8377) || !is_object($widget) ||
        $widget->get_name() !== 'text-editor' || $widget->get_id() !== 'd98a89b') {
        return $content;
    }
    if (strpos($content, 'zenith-phase172-calculators') !== false ||
        strpos($content, '/dubai-property-purchase-cost-calculator/') !== false ||
        strpos($content, '/dubai-property-rental-yield-calculator/') !== false) {
        return $content;
    }
    return $content . '<p class="zenith-phase172-calculators">For an illustrative comparison, use the <a href="/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a> to estimate your acquisition budget and the <a href="/dubai-property-rental-yield-calculator/">Dubai property rental yield calculator</a> to compare gross and net operating yield using your own assumptions.</p>';
}, 9999, 2);
