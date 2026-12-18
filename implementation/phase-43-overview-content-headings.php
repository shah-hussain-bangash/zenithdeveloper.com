<?php
// Phase 43: scoped to the main investment overview only.
function zenith_phase43_heading_map() {
    return [
        'dcad89e' => ['Dubai Real Estate Investment Opportunities and High ROI Properties', 'How should investors compare potential returns?'],
        '74c3d93' => ['Dubai Real Estate Investment Opportunities and Market Insights', 'Which market evidence should buyers review?'],
        '32a3435' => ['Dubai Real Estate Investment Opportunities for International Investors', 'What should international buyers verify before investing?'],
        'c0aac79' => ['Government Incentives Enhancing Dubai Real Estate Investment Opportunities', 'What should buyers check about eligibility and ownership?'],
        'ee56a7f' => ['Why Strategic Planning is Key in Dubai Real Estate Investment Opportunities', 'How should you plan your investment?'],
        '0cecdbd' => ['Residential Property Advantages in Dubai Real Estate Investment Opportunities', 'Comparing residential property options'],
        '7aa707b' => ['Commercial Sector Insights for Dubai Real Estate Investment Opportunities', 'Comparing commercial property options'],
        '219585c' => ['Off-Plan Projects – Unlocking High ROI Dubai Real Estate Investment Opportunities', 'What should you check before buying off-plan?'],
        '116a0cc' => ['Luxury and High-Return Property Trends in Dubai Real Estate Investment Opportunities', 'What matters when evaluating luxury property?'],
        '0a56c02' => ['Government Incentives and Policy Impact on Dubai Real Estate Investment Opportunities', 'Checking project documents and permissions'],
        '9fd0074' => ['Future Outlook for Dubai Real Estate Investment Opportunities', 'How to assess future market scenarios'],
        '54dade9' => ['Conclusion: Maximizing Dubai Real Estate Investment Opportunities', 'Your next steps before investing'],
    ];
}
add_action('elementor/frontend/widget/before_render', function ($widget) {
    if (is_admin() || !is_page(9584) || !is_object($widget) || !method_exists($widget, 'get_id') || !method_exists($widget, 'get_settings') || !method_exists($widget, 'set_settings')) return;
    $map = zenith_phase43_heading_map();
    $id = $widget->get_id();
    if (isset($map[$id]) && trim((string) $widget->get_settings('title')) === $map[$id][0]) {
        $widget->set_settings('title', $map[$id][1]);
    }
}, 99);
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(9584) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $sections = [
        'ad57209' => ['government incentives significantly enhance', '<p>Before relying on any government programme, verify the current eligibility criteria, documentation, fees and restrictions directly with the relevant official authority. Ownership and residency decisions should be assessed separately from a property\'s investment performance.</p><p>Confirm the proposed ownership structure and the developer\'s written terms. For practical checks, use our <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">property due diligence guide</a>.</p>'],
        '1704ca0' => ['Investors seeking Dubai Real Estate Investment Opportunities', '<p>Begin with your objective: rental income, possible long-term appreciation, personal use or development participation. Define the available budget, payment schedule, holding period and liquidity needs before shortlisting assets.</p><p>Compare cash-flow assumptions under conservative, base and optimistic scenarios. Allow for unexpected costs and review the <a href="https://zenithdeveloper.com/dubai-property-investment-strategies/">investment strategy comparison</a> for different approaches.</p>'],
        '6566b6d' => ['Residential properties are a core element', '<p>Compare completed homes by achievable rent, condition, layout, service charges, vacancy and maintenance costs. When considering off-plan homes, compare specifications, staged payments and expected handover with similar completed units.</p><p>Request evidence for the specific building and community rather than relying on general claims about rising prices. Use the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">residential buyer guide</a> to structure your shortlist.</p>'],
        '7a7e451' => ['The commercial property market presents another layer', '<p>Commercial property comparisons should reflect the intended use, lease terms, tenant demand, fit-out requirements, service charges and potential periods without a tenant. Offices, retail and other commercial spaces have distinct operating costs and resale markets.</p><p>Request comparable leases and sales, and verify the property and proposed use with appropriate advisers. Compare commercial and residential options on the same cost and holding-period assumptions.</p>'],
        'eaf1728' => ['Off-plan properties remain one of the most lucrative avenues', '<p>Off-plan purchases involve staged payments before completion. Compare the written payment plan, specifications, handover expectations, project documents and any resale or cancellation terms. Do not assume that a launch price will lead to appreciation.</p><p>Assess the effects of delayed completion or lower-than-expected resale values, and compare the opportunity against available completed homes. Read our <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">project comparison guide</a> for a consistent shortlist method.</p>'],
        '31323de' => ['Investing in luxury properties is a prominent aspect', '<p>Luxury homes can differ substantially in price, size, location, finish, services and potential buyer demand. Compare actual transaction and rental evidence for similar homes, along with ongoing maintenance and service charges.</p><p>Do not assume that a premium price or address guarantees rental yield or appreciation. Our <a href="https://zenithdeveloper.com/millionaires-invest-in-dubai-property/">luxury property investment guide</a> explores the factors specific to this segment.</p>'],
        'c8f32a2' => ['government incentives strengthen', '<p>Verify project documentation, the developer\'s track record, the proposed ownership or participation structure, and the current requirements applicable to the individual transaction. Obtain independent professional advice when the purchase involves complex terms.</p><p>Do not treat an advertised approval, residency benefit or incentive as a guarantee of profitability. Evaluate written terms and check the <a href="https://zenithdeveloper.com/property-investment-partnership-in-dubai/">development partnership guide</a> if considering shared project participation.</p>'],
        'c26f91a' => ['Looking ahead, Dubai Real Estate Investment Opportunities', '<p>Future prices, rental demand and completion timing are uncertain. Monitor comparable transactions, planned supply, operating costs and changes in buyer demand for your selected location and asset type.</p><p>Test how your plan would respond to slower resale, a longer vacancy period, higher costs or a delayed handover. Update assumptions as new evidence becomes available instead of relying on a single market forecast.</p>'],
        '21dadf1' => ['In conclusion, Dubai Real Estate Investment Opportunities', '<p>Compare residential, commercial, off-plan and development participation options against your own objective, budget and risk tolerance. Review written terms, cost assumptions and current market evidence before deciding.</p><p>Shortlist suitable opportunities using the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">buyer comparison guide</a>, and review the <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">due diligence checklist</a> before committing. Individual returns and outcomes are not guaranteed.</p>'],
    ];
    $id = $widget->get_id();
    if (isset($sections[$id]) && strpos($content, $sections[$id][0]) !== false) return $sections[$id][1];
    return $content;
}, 99, 2);
add_filter('elementor/frontend/the_content', function ($content) {
    if (is_admin() || !is_page(9584)) return $content;
    foreach (zenith_phase43_heading_map() as $pair) {
        $old = '<h2 class="elementor-heading-title elementor-size-default">' . $pair[0] . '</h2>';
        $new = '<h2 class="elementor-heading-title elementor-size-default">' . $pair[1] . '</h2>';
        if (substr_count($content, $old) === 1) $content = str_replace($old, $new, $content);
    }
    return $content;
}, 130);
