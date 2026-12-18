<?php
// Phase 66: commercial property guide; exact widget wording only.
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_page(9062) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $map = array('6765181' => 0, '8958f47' => 1, 'f70109d' => 2, '3cf25c8' => 1, '33e8c66' => 2);
    $id = $widget->get_id();
    if (!isset($map[$id])) return $content;
    $pairs = array(
        array('Published projected return: 50% over approximately two years.', 'Request the current project-specific assumptions, costs and risks.'),
        array('Zenith D1 and D3: entry from AED 500,000, with published projected returns of 50% over approximately two years.', 'Zenith D1 and D3: published entry from AED 500,000. Confirm current entry terms, contribution schedule and project risks.'),
        array('Projected returns are not guaranteed. Project-specific terms apply.', 'Returns are not guaranteed; capital may be at risk. Review written project-specific terms.')
    );
    $pair = $pairs[$map[$id]];
    if (trim(wp_strip_all_tags($content)) !== $pair[0]) return $content;
    return str_replace($pair[0], $pair[1], $content);
}, 260, 2);
