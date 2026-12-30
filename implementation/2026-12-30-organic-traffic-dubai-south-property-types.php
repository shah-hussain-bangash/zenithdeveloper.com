<?php
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10222)) { return; }
    ob_start(static function ($html) {
        if (strpos($html, 'data-zenith-south-property-type-examples') !== false) { return $html; }
        $anchor = '<p>Review <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a> as Zenith portfolio examples. Ask for the current unit mix, floor plans, written costs and availability; these examples do not establish current stock or expected returns.</p>';
        if (substr_count($html, $anchor) !== 1) { return $html; }
        $section = <<<'ZENITH'
<section data-zenith-south-property-type-examples="1" style="margin:1.5rem 0">
<h3>Dubai South apartments, villas and townhouses: named examples</h3>
<p>Use these documented examples as a starting point, not a ranking, price quote or available-stock list.</p>
<ul>
<li><strong>Apartments:</strong> <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a> are Zenith's Dubai South apartment projects. Compare floor plans, usable area, parking, written building charges and payment schedules.</li>
<li><strong>Villas and townhouses:</strong> Dubai South Properties describes South Bay as a residential community with villas and townhouses. Its published <a href="https://www.dubaisouth.ae/en/newsroom/dubai-south-properties-sells-out-the-final-phase-of-south-bay-in-four-hours" target="_blank" rel="noopener noreferrer">final-phase launch announcement</a> also reports a sell-out; verify any current resale or other availability independently. Compare plot area, garden and outdoor maintenance, community costs, parking and similar recorded transactions.</li>
<li><strong>Waterfront or beachfront-style homes:</strong> The developer's <a href="https://www.dubaisouth.ae/en/newsroom/dubai-south-properties-completes-the-first-phase-of-the-pulse-beachfront" target="_blank" rel="noopener noreferrer">Pulse Beachfront announcement</a> describes villas and townhouses around a constructed lagoon and artificial beachfront. This is not evidence of sea frontage or loft inventory. Confirm the actual property type, view, access and unit-specific completion or occupancy status.</li>
</ul>
<p>For any ready-to-move villa or townhouse, inspect the specific property and verify possession, title and occupancy documents; a project-level announcement does not establish that a particular unit is vacant or ready. For off-plan homes, request the dated construction and payment milestones. Compare total costs using the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">purchase cost calculator</a> and <a href="https://zenithdeveloper.com/dubai-property-rental-yield-calculator/">rental yield calculator</a>. Zenith enquiries relate to its own published portfolio; contact the respective developer or authorized representative for other projects.</p>
</section>
ZENITH;
        $html = str_replace($anchor, $anchor . $section, $html);
        $html = str_replace('Investment Properties in Dubai South | Area &amp; Buyer Guide', 'Dubai South Investment Properties | Apartments, Villas &amp; Townhouses', $html);
        $html = str_replace('Compare Dubai South investment properties, ready and off-plan options, acquisition costs and payment plans. Request written unit availability and instalment terms.', 'Compare Dubai South apartments, villas and townhouses, including Armas, Manarina and South Bay. Check current availability, costs and payment terms.', $html);
        return $html;
    });
}, -100040);
