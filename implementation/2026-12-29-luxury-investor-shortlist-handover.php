<?php
/** Scoped luxury property shortlist and handover wording; omit opening tag in Code Snippets. */
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(8377)) {
        return $content;
    }

    $replacements = array(
        'Request documentation for claims and compare responses from alternative developers rather than accepting a generic ranking.</p>' => 'Request documentation for claims and compare responses from alternative developers rather than accepting a generic ranking.</p><p><strong>What should a premium developer-direct service handover include?</strong> Ask who coordinates the unit inspection, snag list, key handover and defect-reporting process, which services are included in the purchase price, and which may attract a separate fee. Request a named service contact or team, written response expectations and copies of the handover documents. If you intend to let the property, clarify whether rental management is a separate appointment. Compare the written scope across shortlisted units; do not assume every provider offers all these services. <a href="#zenith-enquiry">Request current luxury property information from Zenith</a>.</p>',
        'LET’S FIND YOUR ZENITH HOME' => 'LUXURY PROPERTY ENQUIRIES',
        'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Request current Zenith property availability, unit specifications, itemised purchase costs and written payment terms. Describe your intended use, preferred community and purchase timeline; confirm any additional service scope separately.',
        'Tell us about your next home.' => 'Request a developer-direct property shortlist.',
        'Send your enquiry and our team will be in touch.' => 'Share an indicative budget and your property preferences. Do not include identity documents or bank records in this initial enquiry.',
        'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Indicative budget, community, intended use or purchase timeline (optional)"',
    );
    foreach ($replacements as $needle => $replacement) {
        if (substr_count($content, $needle) === 1) {
            $content = str_replace($needle, $replacement, $content);
        }
    }
    return $content;
}, 999);
