<?php
// WordPress Code Snippets, Phase 262; deactivate named snippet to roll back.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page()) { return; }
    $slug = get_post_field('post_name', get_queried_object_id());
    if (!in_array($slug, array('contact', 'residential-and-commercial-projects-in-dubai'), true)) { return; }
    ob_start(static function ($html) use ($slug) {
        $old = '<p class="fine">Your enquiry will be sent directly to the Zenith sales team.</p>';
        $new = '<p class="fine" data-zenith-phase262="contact-fallback">If you do not receive a submission confirmation, contact Zenith on <a href="tel:800936484">800 ZENITH</a> or use the WhatsApp option above. Please avoid submitting the same enquiry repeatedly.</p>';
        if (substr_count($html, $old) === 1) { $html = str_replace($old, $new, $html); }
        if ($slug === 'residential-and-commercial-projects-in-dubai') {
            $old = '<p>Compare the project pages, apartment information and location. Ask Zenith to confirm current availability, prices and written payment terms for your preferred residence.</p>';
            $new = '<p data-zenith-phase262="project-answer"><strong>How can buyers compare Zenith properties in Dubai?</strong> Start with location: Zenith J1 is in Jumeirah Village Circle, while Armas and Manarina are in Dubai South. Compare the published floor plans, unit sizes and apartment layouts, then <a href="/contact/#zb-enquiry">ask Zenith for current availability, prices and written payment terms</a> before choosing a residence.</p>';
            if (substr_count($html, $old) === 1) { $html = str_replace($old, $new, $html); }
        }
        return $html;
    });
}, 1);
