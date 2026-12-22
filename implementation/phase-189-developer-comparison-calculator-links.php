<?php
// Code Snippets: omit opening PHP tag in editor. Deactivate named snippet to roll back.
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(9228) || !is_object($widget) ||
        $widget->get_name() !== 'text-editor' || $widget->get_id() !== '09fcf1d') {
        return $content;
    }
    if (strpos($content, 'A headline yield is incomplete') === false ||
        strpos($content, 'zenith-phase189-calculators') !== false ||
        strpos($content, '/dubai-property-purchase-cost-calculator/') !== false ||
        strpos($content, '/dubai-property-rental-yield-calculator/') !== false) {
        return $content;
    }
    return $content . '<p class="zenith-phase189-calculators">Compare your shortlisted projects using the <a href="/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a> for an illustrative acquisition budget, and the <a href="/dubai-property-rental-yield-calculator/">Dubai property rental yield calculator</a> for gross and net yield scenarios. Use your own assumptions; estimates are not guaranteed returns.</p>';
}, 9999, 2);
