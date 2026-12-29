<?php
/** Strategy guide payment calendar; omit opening tag in Code Snippets editor. */
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(8350)) {
        return $content;
    }
    $url = 'https://zenithdeveloper.com/zenith-off-plan-offer/';
    $needle = 'Review the project’s recorded status and contract terms, and compare the cash schedule with a ready property.';
    if (strpos($content, $url) !== false || substr_count($content, $needle) !== 1) {
        return $content;
    }
    $extra = ' Create a payment calendar with the amount and due date for reservation, construction milestones, handover and any later instalments. To test a delivery delay, move the assumed rental start date later and assess the cash shortfall using the payment dates in the written contract. Review <a href="' . esc_url($url) . '">Zenith’s off-plan payment options</a> as a project-specific starting point; request written terms and current availability.';
    return str_replace($needle, $needle . $extra, $content);
}, 999);
