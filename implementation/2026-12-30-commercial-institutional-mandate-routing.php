<?php
// Commercial acquisition and institutional mandate routing; page IDs 9062 and 9131 only.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page([9062, 9131])) return;
    $commercial = is_page(9062);
    ob_start(static function ($html) use ($commercial) {
        $original = $html;
        if (strpos($html, 'data-zenith-commercial-mandate=') !== false) return $html;
        if ($commercial) {
            $before = '<p>Separate a request for premises or an investment property from a development or construction proposal. <a href="#zenith-enquiry">Share your non-confidential commercial project brief with Zenith</a> to discuss potential fit; confirm actual capacity, scope and availability before relying on a proposal.</p>';
            $after = '<p data-zenith-commercial-mandate="acquisition"><strong>Commercial property acquisition or institutional co-investment?</strong> For a completed income-producing asset, request the purchase price, signed leases, operating budget, capital expenditure and exit assumptions. For development participation, request the feasibility study, contribution schedule, governance and distribution terms; these are distinct mandates. Review the <a href="https://zenithdeveloper.com/real-estate-investment-partnership/">institutional investment partnership guide</a> for co-investment due diligence, or <a href="#zenith-enquiry">share a non-confidential commercial project brief</a> to discuss current project fit and written scope.</p>';
            if (substr_count($html, $before) !== 1) return $original;
            $html = str_replace($before, $after, $html);
            $oldTitle = 'Dubai Commercial Property Developers and Investment Guide';
            $newTitle = 'Commercial Property Investment in Dubai | Developer Guide';
            $oldDesc = 'Compare commercial property developers in Dubai: offices, retail, warehouses and mixed-use projects. Check delivery evidence, costs and investor due diligence.';
            $newDesc = 'Compare Dubai commercial property investment and developers for offices, retail, logistics and mixed-use assets. Check leases, costs and delivery evidence.';
        } else {
            $pattern = '~(<div\b[^>]*\bdata-id="17308fb"[^>]*>\s*<div class="elementor-widget-container"[^>]*>)((?:(?!<div\b|</div>).)*)(</div>)~s';
            $html = preg_replace_callback($pattern, static function ($m) {
                return $m[1] . '<div data-zenith-commercial-mandate="institutional"><p>For institutional co-investment, define the mandate before comparing individual projects: permitted asset classes, indicative capital range, investment horizon, concentration limits, approval process and reporting requirements. A proposed development contribution is different from buying a completed income-producing asset.</p><p>For commercial assets, use the <a href="https://zenithdeveloper.com/dubai-commercial-property-developers/">Dubai commercial property investment guide</a> to compare office, retail, logistics and mixed-use project evidence. For development participation, ask for the feasibility study, written contribution commitments, cash-flow and governance terms on a project-by-project basis. Verify what the investor would own, who controls material decisions, how losses and additional costs are allocated, and how exit would work. Do not assume a multi-project arrangement or funding is available.</p></div>' . $m[3];
            }, $html, -1, $count);
            if ($html === null || $count !== 1 || strpos($html, 'Property Development and Project Collaboration') === false) return $original;
            $html = str_replace('Property Development and Project Collaboration', 'Institutional co-investment mandate and project selection', $html);
            $oldTitle = 'Real Estate Investment Partnership Opportunities in Dubai';
            $newTitle = 'Dubai Real Estate Investment Partnerships | Institutional Guide';
            $oldDesc = 'Explore real estate investment partnerships in Dubai. Compare developer roles, funding, governance and due diligence before discussing your investment mandate.';
            $newDesc = 'Compare Dubai real estate investment partnerships for institutional capital, co-investment and development participation. Review governance, funding and due diligence.';
        }
        if (substr_count($html, '<title>' . $oldTitle . '</title>') !== 1) return $original;
        $html = str_replace('<title>' . $oldTitle . '</title>', '<title>' . $newTitle . '</title>', $html);
        foreach (['property="og:title"', 'name="twitter:title"'] as $attr) {
            $html = str_replace($attr . ' content="' . $oldTitle . '"', $attr . ' content="' . $newTitle . '"', $html);
        }
        foreach (['name="description"', 'property="og:description"', 'name="twitter:description"'] as $attr) {
            $html = str_replace($attr . ' content="' . $oldDesc . '"', $attr . ' content="' . $newDesc . '"', $html);
        }
        return $html;
    });
}, -100020);
