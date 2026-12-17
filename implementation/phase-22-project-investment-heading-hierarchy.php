<?php
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop()) return $content;
    $id = (int) get_queried_object_id();
    if ((int) get_the_ID() !== $id || !in_array($id, array(5328, 9927, 12041, 12499), true)) return $content;

    // Only replace the exact observed Elementor heading, once; preserve all other markup.
    $replace = function ($html, $old_tag, $old_text, $new_tag, $new_text) {
        $pattern = '/<' . $old_tag . '(\s+class="elementor-heading-title elementor-size-default"[^>]*)>\s*' . preg_quote($old_text, '/') . '\s*<\/' . $old_tag . '>/';
        if (preg_match_all($pattern, $html) !== 1) return $html;
        return preg_replace_callback($pattern, function ($m) use ($new_tag, $new_text) {
            return '<' . $new_tag . $m[1] . '>' . esc_html($new_text) . '</' . $new_tag . '>';
        }, $html, 1);
    };

    if ($id === 12041) {
        return $replace($content, 'h1', 'ZENITH Armas', 'h2', 'ZENITH Armas');
    }
    if ($id === 12499) {
        return $replace($content, 'h1', 'MANARINA', 'h2', 'MANARINA');
    }
    if ($id === 5328) {
        // Desktop and mobile hero copies are intentionally preserved; reduce the desktop section heading to H2.
        $content = $replace($content, 'h1', 'Zenith Offers', 'h2', 'Zenith Offers');
        $content = $replace($content, 'h1', 'INVEST WITH ZENITH', 'h1', 'Dubai Property Investment Opportunities');
        $content = $replace($content, 'h1', 'WE SECURE YOUR INVESTMENT AND PROFITS', 'h1', 'Dubai Property Investment Opportunities');
        return $replace($content, 'h2', 'WE SECURE YOUR INVESTMENT AND PROFITS', 'h2', 'Explore project-specific investment options');
    }
    // Virtual-tour page has no H1. Add a short, visible introduction immediately before its existing tour.
    if (preg_match('/<h1\b/i', $content) || strpos($content, 'zenith-armas-tour-intro') !== false) return $content;
    $intro = '<section id="zenith-armas-tour-intro" style="box-sizing:border-box;max-width:1120px;margin:0 auto;padding:20px;color:#202020;background:#fff;"><h1 style="color:#202020!important;font-size:clamp(24px,3vw,35px);font-weight:500;line-height:1.25;margin:0 0 10px;">Armas by Zenith Virtual Tour</h1><p style="margin:0;line-height:1.6;">Explore the interactive virtual tour of Armas and <a href="' . esc_url(home_url('/zenith-armas/')) . '" style="color:#51441e;text-decoration:underline;">view the project overview</a>.</p></section>';
    if (preg_match('/<div\b[^>]*\belementor-element-1d11f45\b[^>]*>/', $content, $match, PREG_OFFSET_CAPTURE)) {
        return substr_replace($content, $intro, $match[0][1], 0);
    }
    return $content;
}, 99);
