<?php
// Deployed payment-plan rule; its JV branch cannot match the prior buffered output.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview()) {
        return;
    }
    $is_south = is_page('investment-properties-in-dubai-south');
    $is_jv = is_page('joint-venture-partnership-in-dubai');
    if (!$is_south && !$is_jv) {
        return;
    }
    ob_start(static function ($html) use ($is_south) {
        if ($is_south) {
            $old_desc = 'Consider investing in Dubai South? Compare property types, locations, project status, costs and rental evidence before choosing a property.';
            $new_desc = 'Compare Dubai South investment properties, project status, purchase costs, rental evidence and payment schedules. Check current written terms before buying.';
            $pairs = [
                '>Affordable and Luxury Investment Opportunities</h2>' => '>How do Dubai South property payment plans compare?</h2>',
                '<p>Dubai South provides a perfect balance between affordability and luxury. Investors can explore <strong>Investment Properties in Dubai affordable homes</strong> and <strong>Investment Properties in Dubai South affordable villas</strong> for entry-level investments. At the same time, high-net-worth individuals can choose <strong>Investment Properties in Dubai luxury apartments</strong> and premium villas.</p>' => '<p data-zenith-phase270="payment-answer"><strong>What is the difference between a construction-stage and post-handover payment plan?</strong> A construction-stage schedule allocates instalments before or at handover; a post-handover schedule may allocate part of the agreed purchase price after handover if the contract provides for it. Compare the total price, due dates, fees, any financing requirements and the obligations that continue after possession. A smaller initial payment does not guarantee affordability.</p>',
                '<p>Luxury developments include <strong>Investment Properties in Dubai South waterfront homes</strong> and <strong>Investment Properties in Dubai South premium projects</strong>, offering high-end amenities and lifestyle experiences. Flexible payment options make <strong>Investment Properties in Dubai South payment plan</strong> investments accessible, ensuring that both small and large investors can participate in the market.</p>' => '<p data-zenith-phase270="payment-example"><strong>Illustrative comparison only:</strong> On an AED 1,000,000 purchase, a hypothetical 20/40/40 schedule means AED 200,000 initially, AED 400,000 during construction and AED 400,000 at handover. A hypothetical 20/40/20/20 schedule instead allocates AED 200,000 initially, AED 400,000 during construction, AED 200,000 at handover and AED 200,000 afterward. Both total AED 1,000,000 before fees and financing. These are not current Zenith offers. Use the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">property purchase cost calculator</a> and <a href="https://zenithdeveloper.com/dubai-property-rental-yield-calculator/">rental yield calculator</a> for separate cost and income estimates; allow for delays, vacancy and additional expenses.</p><p data-zenith-phase270="payment-path">For Dubai South residence examples, review <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a>, then <a href="https://zenithdeveloper.com/contact/">request the current written availability, total price and payment schedule</a>. Do not assume a flexible or post-handover plan is offered for a particular unit. See the <a href="https://zenithdeveloper.com/best-off-plan-developers-in-dubai/">off-plan developer guide</a> for project and payment-plan verification.</p>',
            ];
        } else {
            $old_desc = 'Compare Dubai real estate joint venture partners by land or capital contributions, feasibility, governance, responsibilities and exit terms.';
            $new_desc = 'Compare Dubai property joint venture partners by land or capital contributions, funding obligations, feasibility, governance and exit terms.';
            $pairs = [
                'Request the current written terms, rather than relying on generic return claims.</p>' => 'Request the current written terms, rather than relying on generic return claims.</p><p data-zenith-phase270="jv-financing-answer"><strong>How does real estate joint venture financing differ from a property loan?</strong> A development joint venture may combine agreed land or capital contributions and development expertise under a project-specific agreement. A property loan is a separate financing arrangement with repayment obligations. For a joint venture, request a written funding plan covering each contribution, timing, contingency reserves, additional funding responsibilities, distribution rules and exit terms. Zenith development partnership discussions are not a promise of financing or an approved loan; obtain independent legal and financial review. <a href="https://zenithdeveloper.com/contact/">Discuss your project brief with Zenith</a> to request the current proposed structure.</p>',
            ];
        }
        $pairs['<meta name="description" content="' . $old_desc . '"'] = '<meta name="description" content="' . $new_desc . '"';
        $pairs['<meta property="og:description" content="' . $old_desc . '"'] = '<meta property="og:description" content="' . $new_desc . '"';
        $pairs['<meta name="twitter:description" content="' . $old_desc . '"'] = '<meta name="twitter:description" content="' . $new_desc . '"';
        foreach ($pairs as $old => $new) {
            if (substr_count($html, $old) === 1) {
                $html = str_replace($old, $new, $html);
            }
        }
        return $html;
    });
}, 0);

// Separate deployed JV correction wraps the earlier partner-guide transformation.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('joint-venture-partnership-in-dubai')) {
        return;
    }
    ob_start(static function ($html) {
        if (strpos($html, 'data-zenith-phase270="jv-financing-answer"') !== false) {
            return $html;
        }
    $old_desc = 'Compare Dubai real estate joint venture partners by land or capital contributions, feasibility, governance, responsibilities and exit terms.';
    $new_desc = 'Compare Dubai property joint venture partners by land or capital contributions, funding obligations, feasibility, governance and exit terms.';
    $pairs = [
        'Request the current written terms, rather than relying on generic return claims.</p>' => 'Request the current written terms, rather than relying on generic return claims.</p><p data-zenith-phase270="jv-financing-answer"><strong>How does real estate joint venture financing differ from a property loan?</strong> A development joint venture may combine agreed land or capital contributions and development expertise under a project-specific agreement. A property loan is a separate financing arrangement with repayment obligations. For a joint venture, request a written funding plan covering each contribution, timing, contingency reserves, additional funding responsibilities, distribution rules and exit terms. Zenith development partnership discussions are not a promise of financing or an approved loan; obtain independent legal and financial review. <a href="https://zenithdeveloper.com/contact/">Discuss your project brief with Zenith</a> to request the current proposed structure.</p>',
    ];

        $pairs['<meta name="description" content="' . $old_desc . '"'] = '<meta name="description" content="' . $new_desc . '"';
        $pairs['<meta property="og:description" content="' . $old_desc . '"'] = '<meta property="og:description" content="' . $new_desc . '"';
        $pairs['<meta name="twitter:description" content="' . $old_desc . '"'] = '<meta name="twitter:description" content="' . $new_desc . '"';
        foreach ($pairs as $old => $new) {
            if (substr_count($html, $old) === 1) {
                $html = str_replace($old, $new, $html);
            }
        }
        return $html;
    });
}, -1001);
