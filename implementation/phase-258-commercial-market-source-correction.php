<?php
// Phase 258: guarded, page-specific commercial-market evidence correction.
// Paste body without opening PHP tag into WordPress Code Snippets.
$zenith_phase258_market_evidence = static function ($content) {
    if (is_admin() || !is_page(9062) || !is_string($content)) {
        return $content;
    }
    $old_one = '~<p\b[^>]*>(?:(?!</p>).)*?74\.3 billion(?:(?!</p>).)*?</p>~is';
    $old_two = '~<p\b[^>]*>(?:(?!</p>).)*?120 new commercial projects(?:(?!</p>).)*?93\.7%(?:(?!</p>).)*?</p>~is';
    if (strpos($content, 'zenith-phase258-market-evidence') !== false || preg_match_all($old_one, $content) !== 1 || preg_match_all($old_two, $content) !== 1) {
        return $content;
    }
    $new_one = '<p class="zenith-phase258-market-evidence"><strong>How should commercial property investors evaluate Dubai market performance?</strong> Start with recorded sales and rental evidence for the same asset type, area, date range and property size. The <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">Dubai Land Department real estate data portal</a> provides transaction and rental records along with property and project information. Distinguish completed sales from asking prices, and registered rental terms from advertised rent.</p>';
    $new_two = '<p class="zenith-phase258-office-research">For historical office-market context, <a href="https://www.knightfrank.ae/newsroom/article/2025/3/dubai-office-market-review---h2-2024" target="_blank" rel="noopener noreferrer">Knight Frank’s H2 2024 Dubai office review (10 March 2025)</a> reported an average 9.1% increase in office lease rates between July and December 2024 across its tracked submarkets. Its <a href="https://www.knightfrank.ae/newsroom/article/2026/4/dubai-office-market-review-h2-2025" target="_blank" rel="noopener noreferrer">H2 2025 Dubai office review (15 April 2026)</a> reported that average Downtown Dubai office sale prices reached AED 5,130 per square foot in 2025. These are historical, office-specific observations, not current quotations, citywide commercial yields or predictions. For retail and warehouses, obtain separate comparable evidence and assess the actual lease, tenant incentives, operating costs and delivery risks.</p>';
    return preg_replace(array($old_one, $old_two), array($new_one, $new_two), $content, 1) ?? $content;
};
add_filter('elementor/widget/render_content', $zenith_phase258_market_evidence, 99999);
add_filter('elementor/frontend/the_content', $zenith_phase258_market_evidence, 99999);
add_filter('the_content', $zenith_phase258_market_evidence, 99999);
