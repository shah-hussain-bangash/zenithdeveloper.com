<?php
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(9584) || !is_object($widget) || !method_exists($widget, 'get_id')) {
        return $content;
    }
    $headings = [
        'dcad89e' => ['Dubai Real Estate Investment Opportunities and High ROI Properties', 'How should investors compare potential returns?'],
        '74c3d93' => ['Dubai Real Estate Investment Opportunities and Market Insights', 'Which market evidence should buyers review?'],
        '32a3435' => ['Dubai Real Estate Investment Opportunities for International Investors', 'What should international buyers verify before investing?'],
    ];
    $sections = [
        'b1537b1' => ['High-return properties dominate the landscape', '<p>Compare potential rental income with the full cost of acquiring and holding a property. Consider vacancy, service charges, maintenance, financing and exit costs. Gross rental yield is not the same as net income or total investment return.</p><p>Evaluate each opportunity against conservative assumptions and your intended holding period. For a more detailed comparison of income and growth approaches, read our <a href="https://zenithdeveloper.com/dubai-property-investment-strategies/">rental income and capital growth strategies</a>. Premium homes have different costs and buyer profiles; see the <a href="https://zenithdeveloper.com/millionaires-invest-in-dubai-property/">luxury property guide</a>.</p>'],
        '713b48b' => ['Understanding the latest trends is crucial', '<p>Review recent comparable transactions, achieved rental rates, current asking prices, planned supply and building-specific service charges. Compare similar unit sizes, condition, location and handover status rather than relying on advertised returns or broad market forecasts.</p><p>Set a consistent comparison period and document the evidence supporting each assumption. Use our <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">investment project comparison guide</a> to develop a shortlist and compare project terms.</p>'],
        '466f28f' => ['International investors are increasingly attracted', '<p>International buyers should confirm the property ownership terms, transaction costs, payment schedule and the documents needed for their circumstances before making a commitment. Check the terms with the developer and qualified independent advisers where necessary.</p><p>Consider currency conversion, financing availability, property management and the practical cost of selling later. Our <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">property due diligence checklist</a> and <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">buyer comparison guide</a> explain how to evaluate specific opportunities.</p>'],
    ];
    $id = $widget->get_id();
    if (isset($headings[$id])) {
        return str_replace($headings[$id][0], $headings[$id][1], $content);
    }
    if (isset($sections[$id]) && strpos($content, $sections[$id][0]) !== false) {
        return $sections[$id][1];
    }
    return $content;
}, 99, 2);
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(9584)) return $content;
    $headings = [
        'Dubai Real Estate Investment Opportunities and High ROI Properties' => 'How should investors compare potential returns?',
        'Dubai Real Estate Investment Opportunities and Market Insights' => 'Which market evidence should buyers review?',
        'Dubai Real Estate Investment Opportunities for International Investors' => 'What should international buyers verify before investing?',
    ];
    foreach ($headings as $old => $new) {
        $old_tag = '<h2 class="elementor-heading-title elementor-size-default">' . $old . '</h2>';
        $new_tag = '<h2 class="elementor-heading-title elementor-size-default">' . $new . '</h2>';
        if (substr_count($content, $old_tag) === 1) $content = str_replace($old_tag, $new_tag, $content);
    }
    return $content;
}, 130);
