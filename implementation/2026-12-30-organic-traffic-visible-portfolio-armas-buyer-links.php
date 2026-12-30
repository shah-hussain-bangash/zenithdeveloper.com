<?php
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(array(5108, 12041))) { return; }
    $page = (int) get_queried_object_id();
    ob_start(static function ($html) use ($page) {
        if ($page === 5108) {
            $marker = 'data-zenith-visible-portfolio-buying-tools';
            $anchor = '<p data-zenith-phase262="project-answer"><strong>How can buyers compare Zenith properties in Dubai?</strong> Start with location: Zenith J1 is in Jumeirah Village Circle, while Armas and Manarina are in Dubai South. Compare the published floor plans, unit sizes and apartment layouts, then <a href="/contact/#zb-enquiry">ask Zenith for current availability, prices and written payment terms</a> before choosing a residence.</p>';
            $extra = '<p data-zenith-visible-portfolio-buying-tools="1">Before choosing a unit, compare the published <a href="https://zenithdeveloper.com/zenith-off-plan-offer/">Zenith off-plan homes and payment options</a> and use the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a> with your own quoted fees. Confirm unit-specific availability, total payable and the dated payment schedule in writing.</p>';
        } elseif ($page === 12041) {
            $marker = 'data-zenith-visible-armas-buying-tools';
            $anchor = '<p data-zenith-phase284="1">Compare Armas payment-plan options, including the published 3-year post-handover option and longer developer-financing options. <a href="#zp-live" data-tool="offer">Request a unit-specific payment schedule</a> with your preferred initial payment and term.</p>';
            $extra = '<p data-zenith-visible-armas-buying-tools="1">Compare the wider <a href="https://zenithdeveloper.com/zenith-off-plan-offer/">Zenith off-plan payment options</a> and estimate upfront acquisition costs using the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">Dubai property purchase cost calculator</a>. For location and property-type comparisons, read the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South investment property guide</a>. The calculator is not a financing quote; use the current written unit offer for the full payment schedule.</p>';
        } else { return $html; }
        if (strpos($html, $marker) !== false || substr_count($html, $anchor) !== 1) { return $html; }
        return str_replace($anchor, $anchor . $extra, $html);
    });
}, -100040);
