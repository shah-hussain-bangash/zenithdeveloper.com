<?php
/** Page-scoped institutional investment mandate and enquiry copy. WordPress snippet export. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(9131)) {
        return;
    }
    ob_start(static function ($html) {
        if (strpos($html, 'article-f3e1a1f') === false || strpos($html, 'article-58b3a33') === false) {
            return $html;
        }
        $blocks = [
            '~<p>A well-structured <strong>Real Estate Investment Partnership</strong>[^<]*(?:(?!</p>).)*</p>\s*<p>Developers often structure funding through (?:(?!</p>).)*</p>~s' =>
                '<p>Institutional real estate investment partners should review the proposed funding structure against their mandate before making a commitment. Ask for the capital contribution schedule, permitted use of funds, approval rights for material expenditure, and how budget overruns or funding shortfalls would be handled.</p><p>Request a sample investor reporting pack covering construction milestones, actual versus approved costs, outstanding commitments and material risks. Agree the reporting frequency and escalation process in writing. Funding structures do not guarantee profitability; projected returns and exit assumptions require independent review.</p>',
            '~<p>Dubai(?:’|&rsquo;|&#8217;)s property market offers remarkable opportunities(?:(?!</p>).)*</p>\s*<p>Strategic collaborations such as (?:(?!</p>).)*</p>\s*<p><strong>If you are planning to invest in the UAE,(?:(?!</p>).)*</p>~s' =>
                '<p>For an initial institutional investment partnership discussion, outline your preferred asset type, intended role, indicative investment timeline and decision process. Compare a direct asset acquisition with a development partnership, using the <a href="https://zenithdeveloper.com/joint-venture-partnership-in-dubai/">joint venture partner selection guide</a> to clarify roles before discussing terms.</p><p><a href="#zenith-enquiry">Discuss your investment mandate with Zenith</a>. For an initial enquiry, share only a non-confidential overview. Detailed financial and due-diligence documents should be exchanged through an agreed secure process. All opportunities, terms and returns remain subject to project-specific review; no return is guaranteed.</p>',
        ];
        foreach ($blocks as $pattern => $replacement) {
            if (preg_match_all($pattern, $html) === 1) {
                $updated = preg_replace_callback($pattern, static function () use ($replacement) {
                    return $replacement;
                }, $html, 1);
                if (is_string($updated)) {
                    $html = $updated;
                }
            }
        }
        $copy = [
            'LET’S FIND YOUR ZENITH HOME' => 'DISCUSS YOUR INVESTMENT MANDATE',
            'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Outline your institutional investment objective, preferred asset class and intended partnership role for an initial discussion.',
            'Tell us about your next home.' => 'Tell us about your investment mandate.',
            'Send your enquiry and our team will be in touch.' => 'For a partnership enquiry, choose Help me choose and Discuss my options if the property selections do not apply. Share a non-confidential overview only.',
            'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Asset class, partnership role, indicative timeline (optional)"',
        ];
        foreach ($copy as $needle => $replacement) {
            $count = substr_count($html, $needle);
            if ($count >= 1 && $count <= 8) {
                $html = str_replace($needle, $replacement, $html);
            }
        }
        return $html;
    });
}, -2000);
