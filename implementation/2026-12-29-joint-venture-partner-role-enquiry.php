<?php
/** Scoped joint venture partner-role and enquiry; omit opening tag in Code Snippets. */
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(9114)) {
        return $content;
    }

    $replacements = array(
        'LET’S FIND YOUR ZENITH HOME' => 'JOINT VENTURE PARTNER ENQUIRIES',
        'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Discuss a potential landowner, capital or corporate development partnership. Outline the proposed location, intended asset, contribution type and current project stage; request the relevant Zenith proposal and written next steps.',
        'Tell us about your next home.' => 'Discuss your joint venture project brief.',
        'Send your enquiry and our team will be in touch.' => 'Choose Help me choose and describe your proposed development role and project objectives. Do not include confidential ownership or financial documents in this initial enquiry.',
        'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Proposed partner role, plot or project location, contribution type and objectives (optional)"',
    );
    foreach ($replacements as $needle => $replacement) {
        if (substr_count($content, $needle) === 1) {
            $content = str_replace($needle, $replacement, $content);
        }
    }
    return $content;
}, 999);

// Phase 114 registers the existing article rewrite at -1000.
// Start an outer buffer first so this receives the completed article.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(9114)) {
        return;
    }
    ob_start(static function ($html) {
        $needle = 'before shortlisting a partner.</p>';
        if (strpos($html, 'id="zenith-jv-partner-checklist"') === false ||
            strpos($html, 'Which type of joint venture company or consultant') !== false ||
            substr_count($html, $needle) !== 1) {
            return $html;
        }
        $extra = '<p><strong>Which type of joint venture company or consultant should a Dubai property partner approach?</strong> For a specific land or development proposal, compare developers that can explain their own project delivery scope and contribution terms. For borrowing, approach the relevant financing provider and request its written conditions. For independent feasibility, legal structuring or company formation questions, seek qualified specialists in the relevant field. These are different roles; a property development discussion does not establish loan approval, independent consultancy or formation services. Review the <a href="https://zenithdeveloper.com/real-estate-development-partnerships/">property development funding guide</a> for contribution and funding questions, or <a href="#zenith-enquiry">discuss a non-confidential joint venture brief with Zenith</a>.</p>';
        return str_replace($needle, $needle . $extra, $html);
    });
}, -1001);
