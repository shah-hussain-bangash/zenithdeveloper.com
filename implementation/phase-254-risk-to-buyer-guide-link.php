<?php
// Phase 254: targeted referral from risk guide to residential buyer guide.
// Paste the body without the opening PHP tag in the Code Snippets editor.
$zenith_phase254_buyer_link = static function ($content) {
    if (is_admin() || !is_page(10814) || !is_string($content)) {
        return $content;
    }
    $needle = "Neighborhood reputation by itself does not establish a property's return or safety.";
    if (strpos($content, 'zenith-phase254-buyer-link') !== false || substr_count($content, $needle) !== 1) {
        return $content;
    }
    $addition = ' <span class="zenith-phase254-buyer-link">For a unit-by-unit shortlist, use the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">Dubai property investment buyer guide</a> to compare locations, acquisition costs and rental evidence.</span>';
    return str_replace($needle, $needle . $addition, $content);
};
add_filter('elementor/widget/render_content', $zenith_phase254_buyer_link, 99999);
add_filter('elementor/frontend/the_content', $zenith_phase254_buyer_link, 99999);
add_filter('the_content', $zenith_phase254_buyer_link, 99999);
