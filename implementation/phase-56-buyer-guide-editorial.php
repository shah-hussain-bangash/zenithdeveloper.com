<?php
// Phase 56: page-scoped buyer-guide editorial cleanup.
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_page(10761) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $blocks = array(
        'b943c8f' => array('The future of Dubai’s property market', '<p>Future rents and resale prices are uncertain. Update your comparison using recorded sales and leases for similar units, completed and planned supply, actual access and facilities, interest costs and the condition of the building. The <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">Dubai Land Department real estate data</a> provides transaction, rent and project records; these describe market evidence rather than predict returns.</p><p>For a rental scenario, compare a base case with a lower rent, vacancy and higher costs. For example, if illustrative annual rent of AED 75,000 falls by 10% to AED 67,500 and operating costs remain AED 15,000, the difference is AED 52,500 before financing, vacancy and acquisition or exit expenses. This is a hypothetical calculation, not a forecast. Review the <a href="/dubai-property-investment-strategies/">investment strategies guide</a> to match income, resale and holding-period objectives.</p>'),
        'f77da96' => array('Dubai remains a world-class destination', '<p>Choose a shortlist based on your objective, maximum total cost and holding period. Compare comparable properties, confirm current prices and specifications, verify the project or completed unit, review payment milestones and recurring expenses, and check the financial impact of less favorable outcomes. Do not assume tax, financing or residency eligibility; seek independent advice relevant to your circumstances.</p><p>Use the <a href="/top-investment-projects-in-dubai/">investment project comparison</a> and <a href="/safe-property-investment-in-dubai-uae/">property investment risk checklist</a> to review your shortlist. Contact Zenith using the enquiry form below to request the current written unit price, floor plan, availability, payment schedule and inclusions. No rental, capital growth or investment result is guaranteed.</p>'),
    );
    $id = $widget->get_id();
    if (isset($blocks[$id]) && strpos(wp_strip_all_tags($content), $blocks[$id][0]) !== false) return $blocks[$id][1];
    return $content;
}, 200, 2);
add_filter('elementor/frontend/the_content', function($content) {
    if (is_admin() || !is_page(10761)) return $content;
    $pairs = array(
        'Future Outlook of Dubai Real Estate Market' => 'How should buyers assess Dubai market outlook?',
        'Conclusion' => 'What should buyers do before making a decision?',
    );
    foreach ($pairs as $old => $new) {
        $content = str_replace('<h2 class="elementor-heading-title elementor-size-default">'.$old.'</h2>', '<h2 class="elementor-heading-title elementor-size-default">'.$new.'</h2>', $content);
        $content = str_replace('<h2 class="elementor-heading-title elementor-size-default">'.$old.' </h2>', '<h2 class="elementor-heading-title elementor-size-default">'.$new.'</h2>', $content);
        $content = str_replace('<span class="elementor-icon-list-text">'.$old.'</span>', '<span class="elementor-icon-list-text">'.$new.'</span>', $content);
    }
    return $content;
}, 240);
