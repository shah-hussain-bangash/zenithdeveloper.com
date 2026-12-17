<?php
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop()) return $content;
    $id = (int) get_queried_object_id();
    if ((int) get_the_ID() !== $id) return $content;
    $pages = array(
        9917 => array('Top Investment Projects in Dubai for High ROI',
            'Investment Projects in Dubai: How to Compare',
            'Why Top Investment Projects in Dubai Attract Global Investors',
            'How should buyers compare investment projects in Dubai?',
            '3248cf2',
            4,
            'Dubai has transformed',
            '<p><strong>There is no single best investment project for every buyer.</strong> Compare Dubai opportunities using the same property type, total purchase cost, project stage, anticipated rental income, recurring expenses and downside scenario. For owner occupation, prioritize layout, commute and affordability; for rental income, use comparable leases and realistic vacancy and service-charge assumptions.</p><ul><li><strong>Location:</strong> compare access, everyday facilities and comparable transactions across areas rather than treating a location label as evidence of returns.</li><li><strong>Project stage:</strong> inspect ready units where possible; for off-plan properties, request the documented progress and written payment and completion terms.</li><li><strong>Exit scenario:</strong> estimate the impact of lower rent, vacancy, maintenance and resale costs before committing.</li></ul><p>Use the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">Dubai Land Department project status enquiry</a> to check project information by name or number. Explore Zenith\'s <a href="https://zenithdeveloper.com/project-zenith-developer/">project portfolio</a>, the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South investment guide</a> and <a href="https://zenithdeveloper.com/zenith-j1-2/">Zenith J1 in JVC</a> as examples, not a ranking or a promise of returns.</p>'),
        10222 => array('Investment Properties in Dubai South – High ROI Opportunities',
            'Investment Properties in Dubai South: Buyer Guide',
            'Investment Properties in Dubai South Are a Global Investment Magnet',
            'How can buyers evaluate investment properties in Dubai South?',
            'b3d64c5',
            2,
            'Dubai has positioned itself',
            '<p><strong>Evaluate a property by its total costs, rental assumptions, completion stage and risks, not by an advertised return.</strong> Compare ready homes with off-plan units using the same budget, unit size, written purchase terms, expected recurring costs and vacancy allowance. Ready homes can be inspected; off-plan buyers should review approved plans, documented progress and payment milestones.</p><p><strong>Illustrative yield example:</strong> an AED 1,000,000 purchase and AED 80,000 annual rent imply 8% gross yield. After AED 4,000 assumed vacancy and AED 12,000 annual operating costs, the illustrative operating income is AED 64,000, equivalent to 6.4% of the purchase price before financing, acquisition fees and disposal costs. This is arithmetic, not a market estimate or an offer. Actual results can differ.</p><p>Review <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a> as Zenith-published Dubai South residence examples. Request current availability and written terms, check the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">DLD project status enquiry</a>, and use the <a href="https://zenithdeveloper.com/dubai-south-property-developers/">developer selection guide</a> to assess project and developer credentials separately.</p>'),
        8957 => array('Top Dubai South Property Developers in 2026 Guide',
            'Dubai South Property Developers: How to Choose',
            'Top Dubai South Property Developers for Smart Investment',
            'What should buyers check when choosing a Dubai South developer?',
            '67c44e0',
            2,
            'Dubai South is rapidly becoming',
            '<p><strong>Choose a developer by comparing verifiable project details rather than promotional rankings.</strong> Ask for the registered developer and project identity, recent construction progress, written payment schedule, approved specifications, delivery commitments and after-sales arrangements. Compare the same criteria for each shortlisted development.</p><ul><li><strong>Project identity and progress:</strong> independently check the project name or reference in the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">Dubai Land Department project status enquiry</a>.</li><li><strong>Documentation:</strong> request approved floor plans, written purchase terms, payment milestones and anticipated ongoing costs.</li><li><strong>Delivery:</strong> request relevant completed-project examples and written handover and defect-reporting arrangements.</li></ul><p>Explore Zenith\'s <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a> project pages for developer-published information. Ask for current project documents rather than assuming availability. For property economics, read the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South investment property guide</a>. These examples are not independent rankings or guaranteed returns.</p>'),
    );
    if (!isset($pages[$id])) return $content;
    list($old_h1, $new_h1, $old_h2, $new_h2, $widget, $expected_paragraphs, $expected_start, $body) = $pages[$id];

    // Exact text-only widget, no existing links, forms, images or nested divs.
    $pattern = '/(<div\b[^>]*\belementor-element-' . preg_quote($widget, '/') . '\b[^>]*>\s*<div\b[^>]*class="elementor-widget-container"[^>]*>\s*)(<p>(?:(?!<\/?div\b).)*?<\/p>(?:\s*<p>(?:(?!<\/?div\b).)*?<\/p>)*)\s*(<\/div>)/s';
    if (preg_match_all($pattern, $content, $matches, PREG_SET_ORDER) !== 1) return $content;
    $original = $matches[0][2];
    if (preg_match_all('/<p>/i', $original) !== $expected_paragraphs || strpos($original, '<p>' . $expected_start) !== 0 || preg_match('/<(a|form|button|img|script|iframe|div)\b/i', $original)) return $content;

    // Change the exact H1, H2 and corresponding TOC label together; keep all widget/anchor IDs.
    $old = array(
        '<h1 class="elementor-heading-title elementor-size-default">' . esc_html($old_h1) . '</h1>',
        '<h2 class="elementor-heading-title elementor-size-default">' . esc_html($old_h2) . '</h2>',
        '<span class="elementor-icon-list-text">' . esc_html($old_h2) . '</span>'
    );
    $new = array(
        '<h1 class="elementor-heading-title elementor-size-default">' . esc_html($new_h1) . '</h1>',
        '<h2 class="elementor-heading-title elementor-size-default">' . esc_html($new_h2) . '</h2>',
        '<span class="elementor-icon-list-text">' . esc_html($new_h2) . '</span>'
    );
    foreach ($old as $needle) {
        if (substr_count($content, $needle) !== 1) return $content;
    }
    $candidate = preg_replace_callback($pattern, function ($m) use ($body) {
        return $m[1] . '<div class="zenith-pillar-answer-v1">' . $body . '</div>' . $m[3];
    }, $content, 1);
    if (!is_string($candidate)) return $content;
    return str_replace($old, $new, $candidate);
}, 99);
