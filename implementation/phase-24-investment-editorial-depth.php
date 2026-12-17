<?php
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop()) return $content;
    $id = (int) get_queried_object_id();
    if ((int) get_the_ID() !== $id || !in_array($id, array(9917, 10222, 8957), true)) return $content;
    $edits = array(
        array(9917,
            'article-55b45a2',
            '17364ce',
            'Benefits of Investing in Top Investment Projects in Dubai',
            'What costs should buyers include in a Dubai property budget?',
            2,
            '<p>The advantages of <strong>Top Inv',
            '<p><strong>Compare the full amount required to acquire and hold each property, not just the advertised purchase price.</strong> Ask for a written breakdown of acquisition charges, finance costs, furnishing, service charges, maintenance and management. Estimate the cash needed at each payment date and allow a reserve for unexpected expenses.</p><p>Keep ownership economics separate from immigration and tax matters. Do not assume a purchase automatically qualifies for residency or creates a tax exemption; check current personal eligibility through the <a href="https://u.ae/en/information-and-services/visa-and-emirates-id/residence-visas/golden-visa" target="_blank" rel="noopener noreferrer">official UAE Golden visa guidance</a> and obtain independent advice as appropriate. Compare available projects in the <a href="https://zenithdeveloper.com/project-zenith-developer/">Zenith project portfolio</a> using documented costs.</p>'),
        array(9917,
            'article-d06bcd8',
            '717bb97',
            'High ROI Potential in Top Investment Projects in Dubai',
            'How can investors compare Dubai rental income and resale risk?',
            2,
            '<p>Investors seeking strong returns ',
            '<p><strong>Compare like-for-like rental evidence and realistic exit assumptions.</strong> Use recent registered lease and transaction records for comparable property types, sizes, locations and dates. Do not treat asking rents, advertised projections or a single sale as proof of future performance.</p><ul><li>Income: test rent, vacancy and recurring expenses over a realistic holding period.</li><li>Financing: account for repayment obligations and changes in borrowing costs.</li><li>Exit: estimate sale costs and test a lower resale price or a longer marketing period.</li></ul><p>Consult <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">DLD real estate transaction and rent data</a> and the <a href="https://zenithdeveloper.com/what-risks-are-involved-in-real-estate-investments/">property investment risk guide</a>. No income or resale outcome is guaranteed.</p>'),
        array(9917,
            'article-7bba644',
            'f0b5904',
            'Best Areas Featuring Top Investment Projects in Dubai',
            'How should buyers compare different Dubai areas?',
            2,
            '<p>Location is critical in determini',
            '<p><strong>Build an area shortlist from the intended use of the property.</strong> Compare commute needs, community facilities, unit layout, ownership expenses and comparable transaction evidence. Dubai South and JVC can be considered alongside other districts; neither a neighbourhood name nor an infrastructure announcement establishes future rental income or capital growth.</p><p>For a district-specific starting point, review the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South buyer guide</a> and the <a href="https://zenithdeveloper.com/zenith-j1-2/">Zenith J1 project page in JVC</a>. Use <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">DLD published data</a> to compare similar unit types and dates; verify prices and availability directly.</p>'),
        array(10222,
            'article-58646ba',
            'fa81498',
            'Financial Benefits of Investment Properties in Dubai South',
            'What recurring costs affect Dubai South property cash flow?',
            2,
            '<p>One of the strongest reasons to c',
            '<p><strong>Budget for costs that reduce rental income even when a property is occupied.</strong> Request the written service-charge information, maintenance responsibilities, management fees and any applicable financing costs. Include vacancy and an allowance for repairs. Avoid relying on a fixed yield range without a dated comparison of similar homes.</p><p>For a completed unit, ask for recent actual costs where available; for an off-plan home, request the estimated charges and understand that they may change. The <a href="https://dubailand.gov.ae/en/frequently-asked-questions/" target="_blank" rel="noopener noreferrer">DLD service-charge guidance</a> explains where owners can obtain common-service-charge information. Read written project details for <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> or <a href="https://zenithdeveloper.com/manarina/">Manarina</a> and confirm current terms.</p>'),
        array(10222,
            'article-fe28a7a',
            'fb1172b',
            'High ROI and Rental Yield Potential',
            'How does vacancy or lower rent affect illustrative yield?',
            2,
            '<p>Investors looking for strong retu',
            '<p><strong>Test a downside case before treating a gross yield as spendable income.</strong> Using the earlier hypothetical AED 1,000,000 purchase, AED 80,000 rent, AED 4,000 vacancy allowance and AED 12,000 operating costs, the operating yield before financing and acquisition/disposal fees is 6.4% of the purchase price.</p><p>If assumed rent falls to AED 72,000 and vacancy increases to AED 8,000 while operating costs remain AED 12,000, illustrative operating income falls to AED 52,000, or 5.2% of the purchase price. These scenarios are arithmetic, not an estimate of Dubai South market returns or an offer.</p><p>Use comparable registered leases from <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">DLD real estate data</a> and review the <a href="https://zenithdeveloper.com/what-risks-are-involved-in-real-estate-investments/">investment risk guide</a> when assessing assumptions.</p>'),
        array(10222,
            'article-343fb2b',
            '1f3d478',
            'Off-Plan vs Ready Properties: Which is Better?',
            'Ready or off-plan in Dubai South: what changes for buyers?',
            2,
            '<p>Choosing between <strong>Investme',
            '<p><strong>Neither stage is automatically better.</strong> A ready home may allow an actual inspection and earlier letting, subject to possession, condition and demand. An off-plan home requires evaluation of specifications, payment dates, progress and the risk of a later completion.</p><ul><li>Ready: inspect the unit, confirm existing occupancy or lease arrangements, condition and actual recurring charges.</li><li>Off-plan: check the project status, approved plans, written purchase agreement, completion provisions and cash-flow commitments.</li></ul><p>Consult the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">DLD project status enquiry</a> and the <a href="https://zenithdeveloper.com/dubai-south-property-developers/">developer selection guide</a>. Confirm the current availability and status of any specific residence before comparing payment options.</p>'),
        array(8957,
            'article-6b649cb',
            'c4a3d3a',
            'Why Dubai South property developers Are Transforming the UAE Real Estate Market',
            'How do master developers and project developers differ?',
            3,
            '<p>The rapid expansion of Dubai’s so',
            '<p><strong>Identify which entity is responsible for the specific building and which is responsible for the wider community.</strong> A community master plan can describe shared infrastructure and facilities, while the individual development has its own project documentation, delivery commitments and purchase terms. Confirm responsibilities in the written documents rather than making assumptions from the community name.</p><p>Check the developer and project details in the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">DLD project status enquiry</a>. Compare the documented scope of the <a href="https://zenithdeveloper.com/project-zenith-developer/">Zenith project portfolio</a> with other developments on your shortlist, including actual progress and planned versus delivered facilities.</p>'),
        array(8957,
            'article-fb92f8e',
            '72235fa',
            'Investment Benefits Offered by Dubai South property developers',
            'What written information should a property developer provide?',
            2,
            '<p>One of the strongest advantages o',
            '<p><strong>Request project-specific written information before making a reservation or paying a deposit.</strong> Ask for the agreed unit and price, payment milestones, specifications, expected completion provisions, applicable fees and cancellation or transfer conditions. Confirm how service-charge estimates and agreed inclusions are described.</p><p>Separate contractual commitments from sales projections. A payment plan does not establish future appreciation, occupancy or immigration eligibility. Compare documented obligations and seek qualified independent advice where needed. Explore the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South buyer guide</a> for cash-flow evaluation, or <a href="https://zenithdeveloper.com/contact/">contact Zenith</a> for current project materials.</p>'),
        array(8957,
            'article-6cc5a31',
            '5cf0c74',
            'Off-Plan Advantages from Dubai South property developers',
            'How can buyers evaluate off-plan developer delivery?',
            2,
            '<p>Off-plan investments remain highl',
            '<p><strong>Assess the evidence of delivery, not an assumed discount or future profit.</strong> Ask about construction milestones, recent progress documentation, approved specifications and relevant completed developments. Review the written payment and completion provisions, including how changes and delays are handled.</p><p>Look up the specific project using the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">official DLD project status enquiry</a>. Compare developer-published information for <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a> with the current project record and approved purchase documents. A documented project record does not guarantee timing or returns.</p>'),
    );
    foreach ($edits as $edit) {
        list($page, $anchor, $widget, $old_h2, $new_h2, $paragraphs, $start, $body) = $edit;
        if ($page !== $id) continue;
        // Match only the observed text widget; fail closed if it changes.
        $body_pattern = '/(<div\b[^>]*\belementor-element-' . preg_quote($widget, '/') . '\b[^>]*>\s*<div\b[^>]*class="elementor-widget-container"[^>]*>\s*)(<p>(?:(?!<\/?div\b).)*?<\/p>(?:\s*<p>(?:(?!<\/?div\b).)*?<\/p>)*)\s*(<\/div>)/s';
        if (preg_match_all($body_pattern, $content, $matches, PREG_SET_ORDER) !== 1) continue;
        $original = $matches[0][2];
        if (preg_match_all('/<p>/i', $original) !== $paragraphs || strpos($original, $start) !== 0 || preg_match('/<(a|form|button|img|script|iframe|div)\b/i', $original)) continue;
        // The earlier developer article contains repeated heading text: match its exact anchor, not every occurrence.
        $heading_pattern = '/(<div\b[^>]*\bid="' . preg_quote($anchor, '/') . '"[^>]*>\s*<div\b[^>]*class="elementor-widget-container"[^>]*>\s*<h2 class="elementor-heading-title elementor-size-default">)' . preg_quote(esc_html($old_h2), '/') . '(<\/h2>)/s';
        $toc_pattern = '/(<a\b[^>]*href="#' . preg_quote($anchor, '/') . '"[^>]*>\s*<span class="elementor-icon-list-text">)' . preg_quote(esc_html($old_h2), '/') . '(<\/span>)/s';
        if (preg_match_all($heading_pattern, $content) !== 1 || preg_match_all($toc_pattern, $content) !== 1) continue;
        $candidate = preg_replace_callback($body_pattern, function ($m) use ($body) {
            return $m[1] . '<div class="zenith-pillar-detail-v2">' . $body . '</div>' . $m[3];
        }, $content, 1);
        if (!is_string($candidate)) continue;
        foreach (array($heading_pattern, $toc_pattern) as $pattern) {
            $candidate = preg_replace_callback($pattern, function ($m) use ($new_h2) {
                return $m[1] . esc_html($new_h2) . $m[2];
            }, $candidate, 1);
            if (!is_string($candidate)) break;
        }
        if (is_string($candidate)) $content = $candidate;
    }
    return $content;
}, 100);