<?php
/**
 * Joint venture guide (9114) and proposal (6087) — intent and enquiry clarity.
 * Preserve displayed commercial schedules, case-study assets and submission handling.
 */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page([9114, 6087])) {
        return;
    }
    $page = get_queried_object_id();
    ob_start(static function ($html) use ($page) {
        if ($page === 9114) {
            $anchor = '<p>Ask how distributions are calculated, when they may occur, which costs are deducted and whether additional contributions require consent. A forecast is not a distribution commitment.</p>';
            $new = '<p data-zenith-jv="funding-brief"><strong>What funding information should a property joint venture partner request?</strong> Ask for a dated contribution and drawdown schedule, the intended funding source, contingency, cost-overrun allocation, decision rights and conditions for any distributions. Distinguish a proposed capital contribution from a separate loan or credit facility. Request a <a href="https://zenithdeveloper.com/joint-venture-partnership/">current written Zenith development partnership proposal</a> for the specific project; no financing approval or return is implied. For pooled participation rather than a direct project partnership, review the <a href="https://zenithdeveloper.com/pool-investment-partnership-in-dubai/">pooled investment partnership guide</a>.</p>';
            if (substr_count($html, $anchor) === 1 && strpos($html, 'data-zenith-jv="funding-brief"') === false) {
                $html = str_replace($anchor, $anchor . $new, $html);
            }
            return $html;
        }
        if ($page !== 6087) {
            return $html;
        }
        $copy = [
            'Advantages: Maximum ROI , Payment Secured, Involvement in Business' => 'Project participation, defined contributions and documented responsibilities. Capital is at risk.',
            'Advantages: Maximum ROI, Payment Secured, Involvement In Business' => 'Project participation, defined contributions and documented responsibilities. Capital is at risk.',
            'The investor and developer jointly contribute equal funding and receive asset shares from the project, leveraging their combined strengths to drive development, marketing, and sales' => 'The published proposal illustrates equal funding and project asset shares between investor and developer. Actual contribution amounts, rights and responsibilities depend on the current written project agreement',
            'In this regard, both parties enter into a strategic partnership, progressing step by step to maximize mutual benefits and ensure the successful completion of the projects. The cost-sharing is outlined as follows' => 'The following published cost and payment examples are for initial discussion, not a current binding quotation. Request a dated feasibility, cost schedule, contribution structure, funding conditions, distribution and exit terms before commitment.',
            'Just like a Bentley offers more value and prestige than a standard car, partnering with a branded developer in Dubai brings unmatched long-term benefits—especially when treated as a strategic partner. These rare opportunities come with premium pricing, backed by strong market demand.' => 'Compare a developer using relevant completed-project experience, written scope, feasibility assumptions, procurement and delivery responsibilities, governance and reporting. Brand recognition alone does not establish project security or investment performance.',
            'In Dubai South, top developers like Emaar sell at AED 2,200/sq.ft., while distressed developers may offer AED 1,200 with flexible terms. As a development partner, which offers better returns, brand value, and project security?' => 'Compare project-specific costs, recent comparable transactions and written terms on the same basis. Keep advertised pricing separate from completed transaction evidence; price or developer reputation alone does not establish returns or security.',
            'Investor payments are tied to the actual project development progress, with regular tracking and progress reports provided for transparency and peace of mind.' => 'Request the written payment milestones, conditions triggering each contribution, progress reporting and how delays or additional funding requirements are handled.',
            'In a partnership model, the investor is generally responsible for their share of the plot value and initial related expenses. However, Zenith leverages its credit to offer a flexible payment plan, while allocating a defined percentage of project ownership to the investor.' => 'The published partnership model describes plot and initial expense contributions and a proposed ownership allocation. Confirm the current contribution schedule, any funding arrangements, ownership rights and conditions in the written project proposal; standalone financing approval is not implied.',
            'Investors save the 4% Dubai Land Department (DLD) registration fee by being registered as a partner with the developer, rather than as a traditional off-plan buyer.' => 'Ask qualified advisers to confirm applicable registration charges, ownership structure, payment responsibility and any project-specific conditions. Do not assume a fee saving or exemption from participating in a development partnership.',
            'Advantages Of A branded Company' => 'How to evaluate a development partner',
            '1. Better Price and Profit' => '1. Compare total project costs',
            '2. Payment Linked to Project development Progress' => '2. Payment milestones and reporting',
            '3. Enhanced Investment Security' => '3. Verify risk and security provisions',
            '4. Payment Flexibility in Partnership' => '4. Confirm funding and ownership terms',
            '5.  DLD Registration Fee Savings' => '5. Confirm applicable registration charges',
            'To Know More About The Proposal Please Send Us Enquiry' => 'Request current written partnership terms',
            'LET’S FIND YOUR ZENITH HOME' => 'DEVELOPMENT PARTNERSHIP ENQUIRIES',
            'LET&#8217;S FIND YOUR ZENITH HOME' => 'DEVELOPMENT PARTNERSHIP ENQUIRIES',
            'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Request a project-specific development partnership proposal. Describe your contribution type, intended asset, location and stage.',
            'Tell us about your next home.' => 'Tell us about your development partnership brief.',
            'Send your enquiry and our team will be in touch.' => 'Choose Help me choose and outline your non-confidential project objectives, indicative contribution range and timeframe. Do not share private financial or ownership documents.',
            'Bedrooms, budget or a question (optional)' => 'Project location, contribution type, indicative budget or timeframe (optional)',
        ];
        foreach ($copy as $old => $new) {
            $count = substr_count($html, $old);
            if ($count >= 1 && $count <= 16) {
                $html = str_replace($old, $new, $html);
            }
        }
        $pairs = [
            '~Investors benefit from more favorable pricing and higher profit potential compared\s*<br\s*/?>\s*to standard off-plan offers\.~i' => 'Compare the complete cost, fees, project rights and downside risks with the alternative purchase or partnership route. Higher profit is not assured.',
            '~Beyond a standard agreement and escrow payment, investors may also receive\s*<br\s*/?>\s*additional security measures to safeguard their investment\.~i' => 'Request the specific agreement, payment recipient, account arrangements, security provisions and enforcement conditions for independent review. Capital remains at risk.',
        ];
        foreach ($pairs as $pattern => $replacement) {
            if (preg_match_all($pattern, $html) >= 1 && preg_match_all($pattern, $html) <= 4) {
                $html = preg_replace($pattern, $replacement, $html);
            }
        }
        return $html;
    });
}, -100009);
