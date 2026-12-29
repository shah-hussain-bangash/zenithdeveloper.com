<?php
/** Page-scoped private capital readiness answer and CTA links. WordPress snippet export. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10621)) {
        return;
    }
    ob_start(static function ($html) {
        $needle = 'Do not include confidential documents in an initial enquiry.</p>';
        if (strpos($html, 'data-zenith-phase271="landowner-brief"') !== false && substr_count($html, $needle) === 1 && strpos($html, 'What should a private investor check before investing in a property development project?') === false) {
            $extra = '<p><strong>What should a private investor check before investing in a property development project?</strong> Request a project-specific capital summary that distinguishes contributions already received from conditional commitments and the amount still required. Ask how funds are allocated, how approved expenditure will be reconciled with actual costs, and whether further contributions could be requested.</p><p>Compare the proposed investor rights, distribution priority, reporting arrangements and exit conditions with the written agreement. Ask whether the discussion concerns equity participation, a property acquisition or a separate lending arrangement; these are not interchangeable. Review the <a href="https://zenithdeveloper.com/real-estate-investment-partnership/">investment partnership and mandate guide</a> for the wider comparison. <a href="#zenith-enquiry">Share a non-confidential capital partner brief with Zenith</a> covering your intended role, asset type and indicative timeline. A discussion does not establish funding approval, investment availability or guaranteed returns.</p>';
            $html = str_replace($needle, $needle . $extra, $html);
        }
        $old = '<a href="https://zenithdeveloper.com/contact/#zr-enquiry">request a project-specific discussion</a>';
        $new = '<a href="#zenith-enquiry">request a project-specific discussion</a>';
        if (strpos($html, 'id="zenith-enquiry"') !== false && substr_count($html, $old) === 2) {
            $html = str_replace($old, $new, $html);
        }
        return $html;
    });
}, -100000);
