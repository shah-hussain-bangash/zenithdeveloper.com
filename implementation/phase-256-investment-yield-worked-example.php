<?php
// Phase 256: scoped illustrative gross versus operating yield calculation.
// The example uses fictional inputs; it does not state a market rate or forecast.
// Paste body without opening PHP tag in Code Snippets editor.
$zenith_phase256_yield_example = static function ($content) {
    if (is_admin() || !is_page(9584) || !is_string($content)) {
        return $content;
    }
    $needle = '<p>Compare potential rental income with the full cost of acquiring and holding a property. Consider vacancy, service charges, maintenance, financing and exit costs. Gross rental yield is not the same as net income or total investment return.</p>';
    if (strpos($content, 'zenith-phase256-yield-example') !== false || substr_count($content, $needle) !== 1) {
        return $content;
    }
    $addition = '<p class="zenith-phase256-yield-example"><strong>Worked example (hypothetical, not a market forecast):</strong> If total acquisition outlay is AED 1,000,000 and potential annual rent is AED 60,000, potential gross yield on that outlay is 6%. Deduct AED 5,000 for assumed vacancy and AED 10,000 for assumed annual operating expenses: illustrative operating income is AED 45,000, or 4.5% of the acquisition outlay, before financing, tax and resale costs. These invented inputs are not Zenith prices, expected returns or an investment recommendation. Replace them with documented property-specific figures and test a downside scenario.</p>';
    return str_replace($needle, $needle . $addition, $content);
};
add_filter('elementor/widget/render_content', $zenith_phase256_yield_example, 99999);
add_filter('elementor/frontend/the_content', $zenith_phase256_yield_example, 99999);
add_filter('the_content', $zenith_phase256_yield_example, 99999);
