<?php
/** Page-specific buyer decision navigation; Code Snippets editor omits opening tag. */
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(10761)) {
        return $content;
    }
    $url = 'https://zenithdeveloper.com/zenith-off-plan-offer/';
    $needle = 'Request written terms and compare the timing and amount of your cash commitment.</p>';
    if (strpos($content, $url) !== false || substr_count($content, $needle) !== 1) {
        return $content;
    }
    $insert = $needle . '<p>For a ready home, compare the date you can take possession and the first year of ownership costs. For an off-plan home, compare the amounts due before handover, at handover and afterwards. Review <a href="' . esc_url($url) . '">Zenith off-plan payment options</a> as one example, then confirm the current project-specific schedule in writing.</p>';
    return str_replace($needle, $insert, $content);
}, 999);
