<?php
// Phase 68: replace one verified unfinished article widget with actionable closing guidance.
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_page(9917) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    if ($widget->get_id() !== '507b537' || trim(wp_strip_all_tags($content)) !== 'Upcoming Bl') return $content;
    $replacement = 'Before shortlisting an investment project, prepare a comparison of project status, unit type, cash required at each payment milestone, expected annual holding costs and a downside scenario. Record the date and source of each assumption. Keep written quotations separate from advertised projections. For offices, retail and warehouses, use the <a href="https://zenithdeveloper.com/dubai-commercial-property-developers/">commercial property investment checklist</a>.';
    return str_replace('Upcoming Bl', $replacement, $content);
}, 260, 2);
