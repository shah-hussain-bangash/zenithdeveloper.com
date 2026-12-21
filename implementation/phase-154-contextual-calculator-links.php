<?php
// WordPress Code Snippets: omit the opening PHP tag when pasting.
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page() || !is_object($widget) || $widget->get_name() !== 'text-editor') {
        return $content;
    }
    $targets = array(9584 => '1704ca0', 8350 => '13a1a1b');
    $page_id = (int) get_queried_object_id();
    if (!isset($targets[$page_id]) || $widget->get_id() !== $targets[$page_id]) {
        return $content;
    }
    if (strpos($content, 'zenith-phase154-calculators') !== false ||
        strpos($content, '/dubai-property-purchase-cost-calculator/') !== false ||
        strpos($content, '/dubai-property-rental-yield-calculator/') !== false) {
        return $content;
    }
    return $content . '<p class="zenith-phase154-calculators">Estimate your total acquisition budget with the <a href="/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a>, then compare gross and net operating yield using the <a href="/dubai-property-rental-yield-calculator/">Dubai property rental yield calculator</a>. Use your own assumptions; calculated results are illustrative.</p>';
}, 9999, 2);
