<?php
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(9228) || 'c3c283a' !== $widget->get_id() ||
        'text-editor' !== $widget->get_name()) { return $content; }
    $url = 'https://zenithdeveloper.com/zenith-off-plan-offer/';
    $needle = 'Ask our team for current availability, a unit-specific payment schedule and the inclusions for your chosen residence.';
    if (strpos($content, $url) !== false || substr_count($content, $needle) !== 1) { return $content; }
    $insert = 'Review the <a href="' . esc_url($url) . '">Zenith off-plan payment options</a>, then ask our team for current availability, a unit-specific payment schedule and the inclusions for your chosen residence.';
    return str_replace($needle, $insert, $content);
}, 99, 2);
