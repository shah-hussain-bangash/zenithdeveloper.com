<?php
// Off-plan offer: search snippet and conversion copy alignment.
add_action('template_redirect', function () {
    if (!is_page(11693) || is_feed() || is_preview()) { return; }
    ob_start(function ($html) {
        $end = strpos($html, '</head>');
        if ($end === false) { return $html; }
        $head = substr($html, 0, $end);
        $old_title = 'ZENITH OFF-PLAN OFFER - Zenith Developer';
        $old_description = 'Own Your Property With Flexible Payment Options';
        if (substr_count($head, '<title>' . $old_title . '</title>') !== 1 ||
            substr_count($head, $old_description) < 3) { return $html; }
        $head = str_replace($old_title, 'Dubai Off-Plan Homes and Payment Plans | Zenith', $head);
        $head = str_replace($old_description, 'Explore Zenith off-plan homes in Dubai South and Jumeirah Village Circle. Compare available payment plans and request project-specific pricing and terms.', $head);
        return $head . substr($html, $end);
    });
}, -2000);
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(11693) || '5c2b86e0' !== $widget->get_id() || 'text-editor' !== $widget->get_name()) { return $content; }
    return str_replace('current pooled investment offer availability', 'current off-plan property availability', $content);
}, 20, 2);
