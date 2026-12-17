<?php
// Phase 35: primary investment guide only. Reversible by deactivating this snippet.
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(9584)) return $content;
    $old = '<h1 class="elementor-heading-title elementor-size-default">Ultimate Dubai Real Estate Investment Opportunities Guide </h1>';
    $new = '<h1 class="elementor-heading-title elementor-size-default">Dubai Property Investment: Opportunities, Costs and Risks</h1>';
    if (substr_count($content, $old) === 1) $content = str_replace($old, $new, $content);
    $marker = 'for a more detailed comparison of investment approaches.</p>';
    $extra = '<p class="zenith-phase35-related-guides">For a more specific objective, compare the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">property buying guide</a>, <a href="https://zenithdeveloper.com/millionaires-invest-in-dubai-property/">luxury property investment guide</a>, <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">property investment risk guide</a>, <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">investment project comparison</a> or <a href="https://zenithdeveloper.com/property-investment-partnership-in-dubai/">property investment partnership guide</a>. Each addresses a different investment decision.</p>';
    if (strpos($content, 'zenith-phase35-related-guides') === false && substr_count($content, $marker) === 1) {
        $content = str_replace($marker, $marker . $extra, $content);
    }
    return $content;
}, 120);
