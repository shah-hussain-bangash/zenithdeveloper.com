<?php
// WordPress Code Snippets implementation; scope restricted to investment opportunities page.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('dubai-real-estate-investment-opportunities')) {
        return;
    }
    ob_start(static function ($html) {
        $old_title = 'Dubai Property Investment: Opportunities, Costs &amp; Risks';
        $new_title = 'Dubai Real Estate Investment | Opportunities, Costs &amp; Risks';
        $pairs = [
            '<title>' . $old_title . '</title>' => '<title>' . $new_title . '</title>',
            '<meta property="og:title" content="' . $old_title . '"' => '<meta property="og:title" content="' . $new_title . '"',
            '<meta name="twitter:title" content="' . $old_title . '"' => '<meta name="twitter:title" content="' . $new_title . '"',
            '>Dubai Property Investment: Opportunities, Costs and Risks</h1>' => '>Dubai Real Estate Investment: Opportunities, Costs and Risks</h1>',
            'Each addresses a different investment decision.</p>' => 'Each addresses a different investment decision.</p><p data-zenith-phase266="project-path">Ready to compare specific properties? Browse the <a href="https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/">Zenith residential and commercial project portfolio</a>, then request current availability, an itemised price and the written payment schedule for any shortlisted property.</p>',
        ];
        foreach ($pairs as $old => $new) {
            if (substr_count($html, $old) === 1) {
                $html = str_replace($old, $new, $html);
            }
        }
        return $html;
    });
}, 0);
