<?php
// WordPress Code Snippets; deactivate the named Phase 265 entry to roll back.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('best-dubai-property-for-investors-uae')) { return; }
    ob_start(static function ($html) {
        $old = 'content="Compare Dubai investment properties by location, purchase cost, rental expenses and ready versus off-plan timing. Use an illustrative buyer comparison and checklist."';
        $new = 'content="Compare Dubai property investments by location, ready versus off-plan costs and rental expenses. Use purchase cost and rental yield calculators and a buyer checklist."';
        if (substr_count($html, $old) === 3) { $html = str_replace($old, $new, $html); }
        $old = '<p class="zenith-phase95-shortlist-path">For a location-specific shortlist, review the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South property buyer guide</a>. To compare individual developments, use the <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">Dubai investment project comparison</a>. <a href="https://zenithdeveloper.com/contact/">Request current written project details from Zenith</a> if you need a floor plan, price, payment schedule or specifications.</p>';
        $new = '<p class="zenith-phase95-shortlist-path" data-zenith-phase265="portfolio-path">For a location-specific shortlist, review the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South property buyer guide</a>. Compare individual developments in the <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">Dubai investment project comparison</a> and explore the <a href="/residential-and-commercial-projects-in-dubai/">Zenith project portfolio in JVC and Dubai South</a>. <a href="https://zenithdeveloper.com/contact/">Request current written project details from Zenith</a> if you need a floor plan, price, payment schedule or specifications.</p>';
        if (substr_count($html, $old) === 1) { $html = str_replace($old, $new, $html); }
        $old = '<p class="fine">Your enquiry will be sent directly to the Zenith sales team.</p>';
        $new = '<p class="fine" data-zenith-phase265="contact-fallback">If you do not receive a submission confirmation, contact Zenith on <a href="tel:800936484">800 ZENITH</a> or use the WhatsApp option above. Please avoid repeated submissions of the same enquiry.</p>';
        $count = substr_count($html, $old);
        if ($count === 1 || $count === 2) { $html = str_replace($old, $new, $html); }
        return $html;
    });
}, 1);
