<?php
// Page 9663 only; fail unchanged if source widget anchors drift.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(9663)) return;
    ob_start(static function ($html) {
        $original = $html;
        if (strpos($html, 'data-zenith-jv-landowner=') !== false) return $html;
        $sections = [
            '4020662' => ['Residential Joint Venture Opportunities in Dubai Real Estate Joint Venture Partnerships', 'Residential development feasibility', '<p>For a residential joint venture, establish the site constraints, proposed unit mix, design scope, estimated development cost and delivery schedule. Test sales and rental assumptions against comparable transactions rather than assuming a premium location guarantees demand.</p><p>For a land contribution, agree an independent valuation basis and the responsibilities for site investigations, approvals and infrastructure.</p>'],
            '14dfd3b' => ['Commercial Real Estate Opportunities in Dubai Joint Venture Partnerships', 'Commercial development feasibility', '<p>Office, retail and mixed-use proposals require separate tenant-demand, fit-out, operating-cost and leasing assumptions. Ask which party bears vacancy, financing and cost-overrun exposure.</p><p>For a mixed-use project, assess each use and shared infrastructure independently before combining cash flows.</p>'],
            '11c5e5a' => ['Luxury and Off-Plan Investment Opportunities', 'Luxury and off-plan project assessment', '<p>Assess luxury specifications, procurement requirements, delivery milestones, comparable pricing and the funding schedule. A development partnership is distinct from purchasing an off-plan unit; compare the written obligations, ownership structure and risks of each.</p>'],
            '9a9261b' => ['Strategic Collaboration and Risk Mitigation', 'Allocation of responsibilities and risk', '<p>Pooling land, capital and expertise does not eliminate project risk. Agree who is responsible for feasibility, approvals, construction, cost changes and delivery. Document contingency funding and approval rights before committing resources.</p>'],
            'afeb125' => ['How Dubai Real Estate Joint Venture Partnerships Work', 'How a development partnership is evaluated', '<p>Begin with the proposed site, intended use and indicative contributions. Separate land value, equity capital, development services and any proposed third-party borrowing. A joint venture does not by itself establish that finance is available or that Zenith provides lending or brokerage services.</p><p>Compare the <a href="https://zenithdeveloper.com/real-estate-development-partnerships/">property development funding guide</a> for funding gaps, contribution schedules and downside cases. Request written project-specific terms before proceeding.</p>'],
            'acf8d57' => ['Legal and Regulatory Framework for Joint Venture Partnerships', 'Documentation and independent review', '<p>Ask for current project and entity documentation, the proposed agreement, responsibility matrix and any relevant approvals. Obtain independent qualified legal, tax and financial advice on the specific structure; requirements and protections depend on the project and agreement.</p>'],
            'e87fca8' => ['Maximizing ROI Through Dubai Real Estate Joint Venture Partnerships', 'Evaluating costs, cash flows and outcomes', '<p>Compare the initial and subsequent contributions, expected expenses, timing of receipts, distribution waterfall and costs of exit. Test delayed sales, higher construction costs and funding shortfalls. An illustrated return is not a guaranteed result; capital is at risk.</p>'],
            '4ecaff1' => ['Emerging Opportunities and Future Outlook', 'Market evidence and project availability', '<p>Confirm current project availability and development status with the team. Assess recorded market transactions and competing supply for the actual project location; anticipated development or infrastructure does not establish future performance.</p>'],
            'a18b9b5' => ['Planning High-Impact Investments with Dubai Real Estate Joint Venture Partnerships', 'Preparing a landowner or capital partner brief', '<p>Landowners can outline the non-confidential plot location, approximate size, intended use and proposed contribution. Capital partners can outline an indicative contribution range, asset type, funding timing and decision process.</p><p>Request a feasibility discussion and written next steps before sending title documents or financial records through an appropriate secure channel.</p>'],
            'e47f59e' => ['Mitigating Risks in Property Joint Ventures', 'Stress-testing the partnership', '<p>Review cases involving delayed approvals, missed contributions, changes to the cost plan and delayed receipts. Agree decision rights, reporting frequency, dispute procedures and exit scenarios. Ask how any proposed safeguards work in the specific agreement.</p>'],
            '515f93a' => ['Conclusion and Call-to-Action', 'Discuss a development partnership', '<p>Use the <a href="https://zenithdeveloper.com/joint-venture-partnership-in-dubai/">joint venture selection guide</a> to compare partner roles and due diligence questions, or review the <a href="https://zenithdeveloper.com/joint-venture-partnership/">development partnership proposal</a> for a project-specific discussion. Provide only an indicative, non-confidential project brief in the initial enquiry.</p>'],
        ];
        foreach ($sections as $id => $section) {
            if (strpos($html, $section[0]) === false) return $original;
            $pattern = '~(<div\b[^>]*\bdata-id="' . preg_quote($id, '~') . '"[^>]*>\s*<div class="elementor-widget-container"[^>]*>)((?:(?!<div\b|</div>).)*)(</div>)~s';
            $html = preg_replace_callback($pattern, static function ($m) use ($section, $id) {
                return $m[1] . '<div data-zenith-jv-landowner="' . $id . '">' . $section[2] . '</div>' . $m[3];
            }, $html, -1, $count);
            if ($html === null || $count !== 1) return $original;
            $html = str_replace($section[0], $section[1], $html);
        }
        $copy = [
            'LET’S FIND YOUR ZENITH HOME' => 'DEVELOPMENT PARTNERSHIP ENQUIRIES',
            'LET&#8217;S FIND YOUR ZENITH HOME' => 'DEVELOPMENT PARTNERSHIP ENQUIRIES',
            'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Discuss a proposed land or capital contribution and request project-specific feasibility and written next steps.',
            'Tell us about your next home.' => 'Discuss your development partnership requirements.',
            'Send your enquiry and our team will be in touch.' => 'Choose Help me choose and outline your partner type, proposed project and timeline. Do not include confidential records in your initial enquiry.',
            'Bedrooms, budget or a question (optional)' => 'Partner type, indicative plot or capital contribution, asset type and timeline (optional)',
        ];
        foreach ($copy as $before => $after) $html = str_replace($before, $after, $html);
        return $html;
    });
}, -100010);
