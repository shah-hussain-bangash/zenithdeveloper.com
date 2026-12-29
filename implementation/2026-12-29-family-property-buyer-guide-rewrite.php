<?php
/**
 * Rewrite family-property legacy content on page 10083 only.
 * Preserve existing Elementor containers, sibling widgets, layout and form handler.
 */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10083)) {
        return;
    }
    ob_start(static function ($html) {
        $original = $html;
        $sections = [
            '53d8d22' => ['Why Dubai Family Investment Properties Are the Ultimate Choice for Investors', 'How to choose a family home in Dubai', '<p>The right family property depends on whether you plan to live in the home or lease it to tenants. Start with three requirements: enough usable space, everyday access to services, and a total housing budget. For investment, compare comparable leases and actual ownership costs separately from personal lifestyle preferences.</p><p>Apartments, townhouses and villas serve different needs. Review the actual floor plan, building services and written purchase terms before shortlisting a residence.</p>'],
            '82e7063' => ['Family Investment Properties Are a Smart Choice', 'What makes a family apartment practical?', '<p>Compare bedroom sizes, storage, kitchen layout, natural light, ventilation, noise, lift access and parking. If children or older relatives will live in the home, check how they will use the circulation space and shared facilities.</p><p>Ask for a dimensioned plan and visit the unit or a representative show home where available. Verify which features are included in the specific unit rather than assuming every apartment follows the same layout.</p>'],
            '573a59c' => ['Financial Advantages of Dubai Family Investment Properties', 'How to compare the total family housing budget', '<p>Build a budget using the documented purchase price, acquisition and setup costs, recurring service charges, maintenance, financing costs where relevant and a contingency. For rental investment, separately estimate rent using comparable leases and allow for vacancy, repairs and management costs.</p><p>Use the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">residential property buyer checklist</a> to compare units on the same basis. No rental income, capital growth or financing approval is assured.</p>'],
            '015ea62' => ['Residential Dubai Family Investment Properties', 'Family apartments, townhouses or villas?', '<p>For an apartment, compare usable floor area, bedroom layout, storage, parking and shared amenities. For a townhouse, check stairs, outdoor space and community charges. For a villa, consider plot upkeep, utilities, maintenance responsibilities and privacy.</p><p>The most suitable choice depends on the household and total budget, not a universal ranking. Confirm current inventory and written specifications before comparing prices.</p>'],
            '2cf92ee' => ['Luxury Options in Dubai Family Investment Properties', 'What should buyers check in a luxury family home?', '<p>Premium finishes, privacy and amenities can improve everyday living, but ask for the specification schedule, included fixtures, service charges and management responsibilities. Compare actual usable space with comparable homes rather than relying on branding.</p><p>Consider whether extra amenities will be used regularly and how they affect ongoing ownership costs. A higher purchase price does not establish better rental performance.</p>'],
            'b25518a' => ['Commercial and Mixed-Use Potential in Dubai Family Investment Properties', 'Daily services and mixed-use neighbourhoods', '<p>Nearby shops, clinics and community facilities can make everyday travel easier. Verify current opening hours, access routes and walking conditions instead of relying on project illustrations. Check noise and traffic at the times your household would normally travel.</p><p>Buying a residence is different from participating in a pooled development investment. Any pooled offer has separate written terms and risks and should not be treated as home ownership.</p>'],
            '191c02a' => ['Investment Opportunities in Dubai Family Investment Properties', 'Ready or off-plan family homes', '<p>A ready property may allow inspection of the actual home, building and currently operating amenities. For an off-plan home, compare the written floor plan, specification, construction status, expected completion provisions and payment milestones.</p><p>Use the <a href="https://zenithdeveloper.com/best-off-plan-developers-in-dubai/">off-plan developer comparison</a> to prepare a project verification checklist. Ask which amenities and dates are confirmed and which remain provisional.</p>'],
            '905e914' => ['Growth in Dubai Family Investment Properties', 'Compare community access and everyday journeys', '<p>Make a shortlist of areas based on existing transport routes, workplace trips, schooling needs, healthcare, shopping and recreation. Test your own travel times at relevant hours instead of assuming a particular community is closer or more convenient.</p><p>For a district example, use the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South investment property guide</a> and independently confirm facilities relevant to the actual home.</p>'],
            'c71621b' => ['Benefits of Investing in Dubai Family Investment Properties', 'How can investors evaluate family rental demand?', '<p>Look for comparable leases covering the same bedroom count, building condition, furnishing and location. Record the source and date, lease duration, vacancy assumptions and recurring charges. Asking rents are not the same as completed leases.</p><p>Consider ownership, financing, residency and tax questions with qualified advisers before committing; no eligibility or return is established by this guide.</p>'],
            'cccc999' => ['Growth Potential of Dubai Family Investment Properties', 'Assess planned infrastructure without assuming growth', '<p>Distinguish currently operational facilities from announced plans. Check the responsible provider and status, and model how your decision would change if a future connection or amenity were delayed.</p><p>Evaluate current purchase cost and comparable evidence independently of any expected appreciation. Future sale prices are uncertain.</p>'],
            '224e239' => ['Luxury and Affordable Options in Dubai Family Investment Properties', 'Compare price and functional quality', '<p>Compare equivalent floor area and bedroom count, layout usability, finish specification, building condition and annual ownership costs. A lower advertised price may exclude fees or require a different payment schedule.</p><p>Request written quotations for actual available units and compare the complete cost, not just the reservation amount.</p>'],
            'a3b2ce9' => ['Local Residential Focus in Dubai Family Investment Properties', 'School, healthcare and accessibility checks', '<p>Confirm practical travel routes to your preferred schools, childcare, healthcare and daily services. Independently check enrolment availability, fees and operating hours directly with providers. Inspect pedestrian access, crossings and parking arrangements.</p><p>Ask whether common spaces and amenities are open now, planned or subject to separate access rules and charges.</p>'],
            '42590a4' => ['Commercial Potential in Dubai Family Investment Properties', 'Building management and shared facilities', '<p>Ask for the current service-charge information, maintenance arrangements, visitor access and rules for shared recreation facilities. In a ready building, inspect lifts, corridors, parking and common areas if access is available.</p><p>For off-plan buildings, request the intended facilities and estimated operating charges in writing; future costs and access arrangements may change.</p>'],
            '5671901' => ['Off-Plan Opportunities in Dubai Family Investment Properties', 'What should you ask about family-home payment plans?', '<p>Request the current unit price, reservation amount, payment milestones, handover balance and any post-handover instalments, together with fees and written conditions. Confirm the project status and current offer validity. A payment preference is not confirmation of availability.</p><p>Compare the timing of housing costs and any overlap with your current rent, and consider delays before reserving a home.</p>'],
            'ba98395' => ['Market Insights for Dubai Family Investment Properties', 'How to compare specific family projects', '<p>Prepare one record per shortlisted unit: community, building, unit reference, bedroom count, floor area, floor plan, total price, annual charges, amenity status, delivery or possession status and current quotation date. For rental use, add comparable leases and vacancy assumptions.</p><p>Explore the published Zenith portfolio examples <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a>. Request the actual unit mix and availability; these references do not establish current inventory or investment performance.</p>'],
            '3a95e07' => ['Future Outlook of Dubai Family Investment Properties', 'Before you reserve a family home', '<p>Confirm the seller, unit reference, written specifications, total price, payment schedule, reservation and cancellation terms, expected possession and relevant service charges. Keep dated copies and seek independent review where needed.</p><p>Choose a shortlist based on household needs and documented terms rather than a prediction of market growth.</p>'],
            '6e07047' => ['Call to Action', 'Request a family property shortlist', '<p><a href="#zenith-enquiry">Tell us your preferred bedroom count, indicative budget, community and move-in timeframe</a>. Zenith can respond with current information for relevant residences, subject to availability and written terms. For a rental investment, mention your intended holding period and request actual unit information rather than a guaranteed yield.</p>'],
        ];
        foreach ($sections as $id => $section) {
            // Each observed editor contains paragraphs only, with no nested divs.
            $pattern = '~(<div\b[^>]*\bdata-id="' . preg_quote($id, '~') . '"[^>]*>\s*<div class="elementor-widget-container"[^>]*>)((?:(?!<div\b|</div>).)*)(</div>)~s';
            $html = preg_replace_callback($pattern, static function ($m) use ($section, $id) {
                return $m[1] . '<div data-zenith-family-rewrite="' . $id . '">' . $section[2] . '</div>' . $m[3];
            }, $html, -1, $count);
            // Fail closed if the expected unique widget or heading changed.
            if ($html === null || $count !== 1 || substr_count($html, $section[0]) < 1) {
                return $original;
            }
            $html = str_replace($section[0], $section[1], $html);
        }
        $copy = [
            'Dubai Family Investment Properties: Top Opportunities for Smart Investors' => 'Dubai Family Investment Properties: Family Home Buyer Guide',
            'Dubai Family Investment Properties | Buyer Guide' => 'Dubai Family Investment Properties | Family Home Buyer Guide',
            'Compare Dubai family investment properties by location, home size, amenities, rental potential and ownership costs. Review ready and off-plan options.' => 'Compare family homes in Dubai: apartments, townhouses and villas, community access, total costs and ready or off-plan options. Request current unit details.',
            'Zenith D1 and D3: entry from AED 500,000, with published projected returns of 50% over approximately two years.' => 'Explore Zenith D1 and D3. Request current project-specific participation terms and assumptions.',
            'Projected returns are not guaranteed. Project-specific terms apply.' => 'Capital is at risk; returns, timing and participation terms depend on the project and written agreement.',
            'Explore Zenith J1, Armas and Manarina, with eligible post-handover payment plans up to 10 years.' => 'Explore Zenith J1, Armas and Manarina. Request current availability and written payment terms.',
        ];
        if (strpos($html, 'id="zenith-enquiry"') !== false) {
            $copy += [
                'LET’S FIND YOUR ZENITH HOME' => 'REQUEST A FAMILY PROPERTY SHORTLIST',
                'LET&#8217;S FIND YOUR ZENITH HOME' => 'REQUEST A FAMILY PROPERTY SHORTLIST',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Request current family-home availability, floor plans, written pricing and payment terms for your household needs.',
                'Tell us about your next home.' => 'Tell us about your family property requirements.',
                'Send your enquiry and our team will be in touch.' => 'Share your preferred bedroom count, indicative budget, community and move-in timeframe. Do not include personal family details.',
                'Bedrooms, budget or a question (optional)' => 'Bedrooms, budget, preferred community or move-in timeframe (optional)',
            ];
        }
        foreach ($copy as $old => $new) {
            $count = substr_count($html, $old);
            if ($count >= 1 && $count <= 15) {
                $html = str_replace($old, $new, $html);
            }
        }
        return $html;
    });
}, -100007);
