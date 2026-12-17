<?php
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop()) {
        return $content;
    }
    $pages = array(
        6611 => array('Zenith J1 Apartment Booking in JVC', 'Request a brochure or discuss a residence with the Zenith team. Confirm unit availability and booking terms before making a decision.'),
        7704 => array('Zenith J1 Tower Construction Updates', 'Review the published project updates below. Ask the Zenith team to confirm the latest construction status and inspection details.'),
        8208 => array('Zenith J1 Apartment List by Floor', 'Review the unit list by floor and bedroom type. Confirm current availability directly with the Zenith sales team.'),
        7044 => array('Zenith J1 Apartment Floor Plans', 'Compare the published apartment layouts. Request the unit-specific floor plan and confirm dimensions with Zenith before booking.')
    );
    $id = get_queried_object_id();
    if (!isset($pages[$id]) || (int) get_the_ID() !== (int) $id || strpos($content, 'zenith-j1-resources-v1') !== false) {
        return $content;
    }
    $links = array(
        11925 => array('/zenith-j1-2/', 'Project overview'),
        6611 => array('/zenith-j1/', 'Booking and enquiries'),
        7704 => array('/zenith-j1-tower/', 'Construction updates'),
        8208 => array('/zenith-j1-apartments/', 'Apartment list'),
        7044 => array('/zenith-j1-plan/', 'Apartment floor plans')
    );
    $tag = preg_match('/<h1\b/i', $content) ? 'h2' : 'h1';
    $section = '<section id="zenith-j1-resources-v1" style="box-sizing:border-box;max-width:1120px;margin:0 auto;padding:24px 20px;color:#202020;background:#fff;"><' . $tag . ' style="color:#202020!important;font-size:clamp(24px,3vw,35px);font-weight:500;line-height:1.25;margin:0 0 12px;">' . esc_html($pages[$id][0]) . '</' . $tag . '><p style="margin:0 0 12px;line-height:1.6;">' . esc_html($pages[$id][1]) . '</p><nav aria-label="Related Zenith J1 information"><ul style="display:flex;flex-wrap:wrap;gap:8px 24px;list-style:none;margin:0;padding:0;">';
    foreach ($links as $target => $link) {
        if ((int) $target !== (int) $id) {
            $section .= '<li><a style="text-decoration:underline;color:#51441e;" href="' . esc_url(home_url($link[0])) . '">' . esc_html($link[1]) . '</a></li>';
        }
    }
    $section .= '</ul></nav></section>';
    // Place after the legacy header, before the identified first content container.
    $anchors = array(6611 => '5e17d651', 7704 => '522530f', 8208 => '2558783', 7044 => 'cd54802');
    $pattern = '/<div\b[^>]*\belementor-element-' . preg_quote($anchors[$id], '/') . '\b[^>]*>/i';
    if (preg_match($pattern, $content, $match, PREG_OFFSET_CAPTURE)) {
        return substr_replace($content, $section, $match[0][1], 0);
    }
    return $section . $content;
}, 99);
