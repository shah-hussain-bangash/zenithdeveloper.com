<?php
// Code Snippets: omit the opening PHP tag when pasting.
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(9062) || !is_object($widget) ||
        $widget->get_name() !== 'text-editor' || $widget->get_id() !== '4b95868') {
        return $content;
    }
    if (strpos($content, 'zenith-phase210-calculators') !== false ||
        strpos($content, '/dubai-property-purchase-cost-calculator/') !== false ||
        strpos($content, '/dubai-property-rental-yield-calculator/') !== false) {
        return $content;
    }
    return $content . '<p class="zenith-phase210-calculators">For a property-specific scenario, use the <a href="/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a> with your own quoted acquisition costs and the <a href="/dubai-property-rental-yield-calculator/">Dubai property rental yield calculator</a> to compare gross and net operating yield including acquisition costs. Enter commercial-specific expenses, vacancy and tenant incentives; do not assume the default figures apply to commercial transactions. Verify applicable taxes and charges independently.</p>';
}, 9999, 2);
