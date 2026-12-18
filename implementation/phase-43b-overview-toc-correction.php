<?php
// Phase 43B: corrective pass; only page 9584 and the exact three text widgets / TOC widget.
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(9584) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $map = [
        '1704ca0' => ['Investors seeking', '<p>Begin with your objective: rental income, possible long-term appreciation, personal use or development participation. Define the available budget, payment schedule, holding period and liquidity needs before shortlisting assets.</p><p>Compare cash-flow assumptions under conservative, base and optimistic scenarios. Allow for unexpected costs and review the <a href="https://zenithdeveloper.com/dubai-property-investment-strategies/">investment strategy comparison</a> for different approaches.</p>'],
        'c26f91a' => ['Looking ahead,', '<p>Future prices, rental demand and completion timing are uncertain. Monitor comparable transactions, planned supply, operating costs and changes in buyer demand for your selected location and asset type.</p><p>Test how your plan would respond to slower resale, a longer vacancy period, higher costs or a delayed handover. Update assumptions as new evidence becomes available instead of relying on a single market forecast.</p>'],
        '21dadf1' => ['In conclusion,', '<p>Compare residential, commercial, off-plan and development participation options against your own objective, budget and risk tolerance. Review written terms, cost assumptions and current market evidence before deciding.</p><p>Shortlist suitable opportunities using the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">buyer comparison guide</a>, and review the <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">due diligence checklist</a> before committing. Individual returns and outcomes are not guaranteed.</p>'],
    ];
    $id = $widget->get_id();
    if (isset($map[$id]) && strpos($content, $map[$id][0]) !== false) return $map[$id][1];
    return $content;
}, 110, 2);
function zenith_phase43b_toc_map() {
    return [
        'Dubai Real Estate Investment Opportunities and High ROI Properties' => 'How should investors compare potential returns?',
        'Dubai Real Estate Investment Opportunities and Market Insights' => 'Which market evidence should buyers review?',
        'Dubai Real Estate Investment Opportunities for International Investors' => 'What should international buyers verify before investing?',
        'Government Incentives Enhancing Dubai Real Estate Investment Opportunities' => 'What should buyers check about eligibility and ownership?',
        'Why Strategic Planning is Key in Dubai Real Estate Investment Opportunities' => 'How should you plan your investment?',
        'Residential Property Advantages in Dubai Real Estate Investment Opportunities' => 'Comparing residential property options',
        'Commercial Sector Insights for Dubai Real Estate Investment Opportunities' => 'Comparing commercial property options',
        'Off-Plan Projects – Unlocking High ROI Dubai Real Estate Investment Opportunities' => 'What should you check before buying off-plan?',
        'Luxury and High-Return Property Trends in Dubai Real Estate Investment Opportunities' => 'What matters when evaluating luxury property?',
        'Government Incentives and Policy Impact on Dubai Real Estate Investment Opportunities' => 'Checking project documents and permissions',
        'Future Outlook for Dubai Real Estate Investment Opportunities' => 'How to assess future market scenarios',
        'Conclusion: Maximizing Dubai Real Estate Investment Opportunities' => 'Your next steps before investing',
    ];
}
add_action('elementor/frontend/widget/before_render', function ($widget) {
    if (is_admin() || !is_page(9584) || !is_object($widget) || !method_exists($widget, 'get_id') || $widget->get_id() !== 'a189493' || !method_exists($widget, 'get_settings') || !method_exists($widget, 'set_settings')) return;
    $items = $widget->get_settings('icon_list');
    if (!is_array($items)) return;
    $map = zenith_phase43b_toc_map();
    foreach ($items as &$item) {
        if (isset($item['text'], $map[$item['text']])) $item['text'] = $map[$item['text']];
    }
    unset($item);
    $widget->set_settings('icon_list', $items);
}, 99);
add_filter('elementor/frontend/the_content', function ($content) {
    if (is_admin() || !is_page(9584)) return $content;
    foreach (zenith_phase43b_toc_map() as $old => $new) {
        $before = '<span class="elementor-icon-list-text">' . $old . '</span>';
        $after = '<span class="elementor-icon-list-text">' . $new . '</span>';
        if (substr_count($content, $before) === 1) $content = str_replace($before, $after, $content);
    }
    return $content;
}, 140);
