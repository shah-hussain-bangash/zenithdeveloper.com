<?php
// Phase 46B: synchronize strategy headings and table of contents.
add_filter('elementor/frontend/the_content', function($content) {
    if (is_admin() || !is_page(8350)) { return $content; }
    $pairs = array(
        'Safe and Secure Investment Planning' => 'Investment Risk and Due Diligence',
        'Maximizing Returns Through ROI Optimization' => 'Comparing Gross and Net Rental Yield',
        'Safe Investment Structure and Legal Protection' => 'Contract and Registration Checks',
        'Market Trends and Growth Forecast' => 'Monitoring Market Trends and Supply',
        'Capital Gains and Return Optimization' => 'Estimating Net Resale Proceeds',
        'Property Flipping and Short-Term Gains' => 'Short-Hold Resale: Costs and Risks',
        'Conclusion – Comprehensive Wealth Model' => 'Choosing a Strategy: Final Checklist',
    );
    foreach ($pairs as $old => $new) {
        $content = str_replace('<h2 class="elementor-heading-title elementor-size-default">'.$old.'</h2>', '<h2 class="elementor-heading-title elementor-size-default">'.$new.'</h2>', $content);
        $content = str_replace('<span class="elementor-icon-list-text">'.$old.'</span>', '<span class="elementor-icon-list-text">'.$new.'</span>', $content);
    }
    return $content;
}, 200);
