<?php
/** Commercial investor content and enquiry wording; omit opening tag in Code Snippets. */
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(9062)) {
        return $content;
    }

    $replacements = array(
        'Payment plans and returns vary by project.</p>' => 'Payment plans and returns vary by project.</p><p><strong>How do you compare commercial lease income after incentives?</strong> Use the same first-year period for each property. As an illustrative calculation only, AED 240,000 of annual contractual rent less two rent-free months (AED 40,000) and AED 35,000 of owner-paid operating expenses leaves AED 165,000 before financing, tax, capital expenditure and any other costs. This is not a market rent or forecast. Request the lease schedule, incentive terms and operating budget before comparing properties. <a href="#zenith-enquiry">Discuss your commercial property requirements with Zenith</a>.</p>',
        'LET’S FIND YOUR ZENITH HOME' => 'COMMERCIAL PROPERTY ENQUIRIES',
        'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Discuss your intended asset type, location, approximate floor area and whether you are seeking premises, an investment property or a development partnership. Ask for current project-specific information.',
        'Tell us about your next home.' => 'Tell us about your commercial property requirements.',
        'Send your enquiry and our team will be in touch.' => 'For a commercial or partnership enquiry, choose Help me choose and describe your requirements below. Our team will be in touch.',
        'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Asset type, location, approximate area, budget or question (optional)"',
    );
    foreach ($replacements as $needle => $replacement) {
        if (substr_count($content, $needle) === 1) {
            $content = str_replace($needle, $replacement, $content);
        }
    }
    return $content;
}, 999);
