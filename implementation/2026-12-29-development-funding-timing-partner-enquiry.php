<?php
/** Page-scoped funding timing and partner enquiry; omit opening tag in Code Snippets. */
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(10621)) {
        return $content;
    }

    $replacements = array(
        'LET’S FIND YOUR ZENITH HOME' => 'DEVELOPMENT PARTNERSHIP ENQUIRIES',
        'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Landowners can outline the plot location, approximate area and intended use. Capital partners can outline indicative contribution, preferred asset type and project timeline. Request current project-specific information and written next steps.',
        'Tell us about your next home.' => 'Discuss your development partnership requirements.',
        'Send your enquiry and our team will be in touch.' => 'Choose Help me choose and outline whether you are a landowner, capital partner or corporate partner. Do not include confidential documents in this initial enquiry.',
        'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Partner type, plot location or indicative capital, intended use and timeline (optional)"',
    );
    foreach ($replacements as $needle => $replacement) {
        if (substr_count($content, $needle) === 1) {
            $content = str_replace($needle, $replacement, $content);
        }
    }
    return $content;
}, 999);

// The existing funding output buffer starts at -1001. Register the outer buffer
// first so it receives that buffer's finalized HTML rather than its input.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10621)) {
        return;
    }
    ob_start(static function ($html) {
        $needle = 'Document whether additional contributions need approval and how distributions are calculated.</p>';
        if (strpos($html, 'data-zenith-phase317="funding-9"') === false ||
            strpos($html, 'How do you identify a funding-timing gap') !== false ||
            substr_count($html, $needle) !== 1) {
            return $html;
        }
        $extra = '<p><strong>How do you identify a funding-timing gap in a development project?</strong> Compare the amount available at each milestone with the payments due before the next contribution date. As a hypothetical arithmetic example, if AED 1 million is available and AED 2 million is due before the next scheduled contribution, the timing gap is AED 1 million even if later commitments may cover the overall budget. Ask how the gap is documented, who is responsible for addressing it and which approvals are required. This is not a financing offer or forecast. <a href="#zenith-enquiry">Discuss a project-specific development partnership with Zenith</a>.</p>';
        return str_replace($needle, $needle . $extra, $html);
    });
}, -1002);
