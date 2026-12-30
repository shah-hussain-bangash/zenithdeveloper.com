<?php
// Keep the project-comparison enquiry on the same page when its shared form exists.
add_action('template_redirect', function () {
    if (!is_page(9917) || is_feed() || is_preview()) { return; }
    ob_start(function ($html) {

        // Link the project-level comparison to the existing worked residential buyer example.
        $intro = '<p><strong>There is no single best investment project for every buyer.</strong> Compare Dubai opportunities using the same property type, total purchase cost, project stage, anticipated rental income, recurring expenses and downside scenario. For owner occupation, prioritize layout, commute and affordability; for rental income, use comparable leases and realistic vacancy and service-charge assumptions.</p>';
        if (substr_count($html, $intro) === 1 && strpos($html, 'data-zenith-buyer-example-link="1"') === false) {
            $linked = substr($intro, 0, -4) . ' Before comparing named developments, use the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/#article-3daeb01" data-zenith-buyer-example-link="1">worked residential property cost and rental-income comparison</a> to shortlist individual units.</p>';
            $html = str_replace($intro, $linked, $html);
        }
        $old = '<a href="https://zenithdeveloper.com/contact/">request a project-specific comparison from Zenith</a>';
        $new = '<a href="#zenith-enquiry">request a project-specific comparison from Zenith</a>';
        if (substr_count($html, $old) !== 1 || substr_count($html, 'id="zenith-enquiry"') !== 1) {
            return $html;
        }
        return str_replace($old, $new, $html);
    });
}, -2000);
