<?php
/** Page-scoped overseas investor and multi-property content. WordPress snippet export. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(9131)) {
        return;
    }
    ob_start(static function ($html) {
        $blocks = [
            'ee8b5b3' => '<p>For overseas investors comparing Dubai real estate partnerships, first identify the role of each party: developer, seller, broker, property manager or capital partner. Ask which entity is responsible for each service, what is included in the written agreement, and how fees and conflicts of interest are disclosed.</p><p>A developer may introduce project opportunities without managing a third-party investment portfolio. Confirm the scope, fees and responsibilities of any separate property management or advisory provider before appointing them.</p>',
            '425cad7' => '<p><strong>How can foreign investors compare a multi-property investment portfolio in Dubai?</strong> Prepare a property-by-property comparison of purchase price, acquisition costs, estimated operating expenses, completion status, expected rental assumptions, management arrangements and exit restrictions. Compare these on the same basis and distinguish documented figures from forecasts.</p><p>Ask how occupancy, maintenance, reporting and sale decisions would be handled for each property. Holding several properties does not automatically reduce risk, especially when projects share a developer, location, completion schedule or tenant market.</p>',
            '7b7c954' => '<p>Equity participation and direct property ownership are different arrangements. Before considering a pooled or syndicated development proposal, ask what the investor would own, how contributions and voting rights are recorded, what happens if further funding is needed, and how distributions and termination are handled.</p><p>Ask for written project-specific terms and independent legal and financial review before committing. A pooling arrangement does not establish liquidity, diversification, guaranteed profit or eligibility for any particular benefit.</p>',
            '02d54ac' => '<p>When comparing projected returns, request the assumptions behind the figure, the time period, the cost deductions and the proposed exit. Compare a downside scenario as well as the base case, including delays, vacancy, repair costs or a lower resale price.</p><p>A projected return is not a guarantee. Consider whether the investment objective and possible loss are compatible with the mandate; obtain independent professional advice for individual decisions.</p>',
            '69bece1' => '<p>Foreign investors evaluating more than one Dubai property can start by separating direct acquisitions from development participation. For direct acquisitions, compare the individual asset and its operating assumptions. For a development partnership, examine contributions, approval rights, construction milestones and the agreed exit process.</p><p>When considering a multi-property proposal, request an itemised schedule identifying each asset, the responsible counterparty, the expected holding period, and costs. Clarify whether management is included or must be arranged independently.</p><p>For project-specific questions, <a href="#zenith-enquiry">share a non-confidential investment outline with Zenith</a>, including the asset types you are considering and your intended role. This is an initial discussion, not an offer of discretionary portfolio management or a guarantee of returns.</p>',
            '5642f25' => '<p>Future property performance depends on factors including supply, demand, construction progress, operating costs and financing conditions. Compare current project information and documented market evidence rather than assuming that market growth will translate into a particular investment return.</p><p>Before committing to a partnership, agree how market changes, delays and material cost changes would be addressed, and when investors will receive updated information. Reassess the opportunity if key assumptions change.</p>',
        ];
        foreach ($blocks as $id => $replacement) {
            // Match only the named Elementor text widget and contiguous paragraphs.
            $pattern = '~(<div\b[^>]*\bdata-id="' . preg_quote($id, '~') . '"[^>]*>\s*<div\b[^>]*class="elementor-widget-container"[^>]*>\s*)((?:<p\b[^>]*>(?:(?!</p>).)*</p>\s*)+)(?=</div>)~s';
            if (preg_match_all($pattern, $html) !== 1) {
                continue;
            }
            $changed = preg_replace_callback($pattern, static function ($match) use ($replacement) {
                return $match[1] . $replacement;
            }, $html, 1);
            if (is_string($changed)) {
                $html = $changed;
            }
        }
        return $html;
    });
}, -2001);
