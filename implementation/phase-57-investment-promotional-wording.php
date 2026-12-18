<?php
// Phase 57: exact, page-scoped investment panel wording; no project terms are changed.
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $page = get_queried_object_id();
    $map = array(
        9584 => array('94fffcd' => 0, '480fb4b' => 1, 'f08c3db' => 2, '55c352e' => 1, '0983f4e' => 2),
        8350 => array('788e510' => 0, 'c03180e' => 1, '9eaf138' => 2, '735f70f' => 1, '15c6768' => 2),
        8377 => array('741fa42' => 0, '11da208' => 1, '861099d' => 2, '68860b8' => 1, 'd577160' => 2),
        10814 => array('b3b36ca' => 0, '1bcab1f' => 1, '59bbef1' => 2, '55407ec' => 1, '2918eb4' => 2),
        9917 => array('d57418b' => 0, 'f57dc15' => 1, '715b65e' => 2, '58b10a6' => 1, '7de21c5' => 2),
        9981 => array('3463911' => 0, '42ec16c' => 1, '3bc5543' => 2, '563038f' => 1, '37f8fb7' => 2),
        10761 => array('6a9b7fd' => 0, '0e50845' => 1, '74c314a' => 2, '6cd0bff' => 1, '7596514' => 2),
    );
    if (!isset($map[$page]) || !is_page($page)) return $content;
    $id = $widget->get_id();
    if (!isset($map[$page][$id])) return $content;
    $pairs = array(
        array('Published projected return: 50% over approximately two years.', 'Request the current project-specific assumptions, costs and risks.'),
        array('Zenith D1 and D3: entry from AED 500,000, with published projected returns of 50% over approximately two years.', 'Zenith D1 and D3: published entry from AED 500,000. Confirm current entry terms, contribution schedule and project risks.'),
        array('Projected returns are not guaranteed. Project-specific terms apply.', 'Returns are not guaranteed; capital may be at risk. Review written project-specific terms.'),
    );
    $pair = $pairs[$map[$page][$id]];
    if (trim(wp_strip_all_tags($content)) !== $pair[0]) return $content;
    return str_replace($pair[0], $pair[1], $content);
}, 260, 2);
