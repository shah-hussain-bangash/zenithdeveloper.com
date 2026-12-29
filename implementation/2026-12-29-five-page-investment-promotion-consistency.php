<?php
/**
 * Consistent pooled-investment card copy on five verified commercial guides.
 * No change to investment calculator, sitewide templates, forms or project links.
 */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page([9809, 8808, 10020, 8983, 8878])) {
        return;
    }
    ob_start(static function ($html) {
        $old = 'Zenith D1 and D3: entry from AED 500,000, with published projected returns of 50% over approximately two years.';
        $risk = 'Projected returns are not guaranteed. Project-specific terms apply.';
        $claim_count = substr_count($html, $old);
        $risk_count = substr_count($html, $risk);
        // Require both observed legacy strings; otherwise leave the page untouched.
        if ($claim_count < 1 || $claim_count > 12 || $risk_count < 1 || $risk_count > 12) {
            return $html;
        }
        $html = str_replace($old, 'Explore Zenith D1 and D3 pooled development examples. Request current project-specific written participation terms and assumptions.', $html);
        $html = str_replace($risk, 'Capital is at risk. Calculator results are illustrative; returns, timing and participation terms depend on the project and written agreement.', $html);
        $label = 'View project calculator ↗';
        $label_count = substr_count($html, $label);
        if ($label_count >= 1 && $label_count <= 12) {
            $html = str_replace($label, 'Review project calculator ↗', $html);
        }
        return $html;
    });
}, -100008);
