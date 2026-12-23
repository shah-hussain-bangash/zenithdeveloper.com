<?php
/**
 * Phase 273 — proposed only; not activated or runtime-verified.
 * Validate current HTML matches before activation.
 */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('best-dubai-property-for-investors-uae')) return;
    ob_start(static function ($html) {
        $pairs = [
            '<p>Ask for the unit and floor plan, usable area, purchase price, payment schedule, recurring charges, financing conditions, completion or possession details and any applicable restrictions. Do not treat generic visa or tax statements as personal eligibility or advice.</p>' => '<p data-zenith-phase273="developer-direct-answer"><strong>What should you verify before buying property directly from a developer in Dubai?</strong> Identify the actual developer or authorized seller and the specific unit, then request a written price quotation, floor plan, usable area, availability, payment milestone schedule, included specifications, expected completion or possession details, and applicable recurring costs. Compare the complete documented acquisition cost with other sales channels; buying directly does not automatically guarantee a lower price, financing approval or better returns.</p>',
            '<p>Check comparable transaction and lease evidence in <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">Dubai Land Department transaction and rental data</a>. Confirm specific ownership and contract terms with qualified advisers.</p>' => '<p data-zenith-phase273="developer-direct-verification">Check the specific project using the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">Dubai Land Department project status enquiry</a> and compare recorded transaction and rental evidence through <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">Dubai Land Department real estate data</a>. Request written clarification of reservation, cancellation, handover and any resale conditions specific to your unit. Confirm ownership and contract terms with qualified advisers; do not assume personal financing, tax or residency eligibility.</p>',
            '<p>Use the <a href="/top-investment-projects-in-dubai/">investment project comparison</a> and <a href="/safe-property-investment-in-dubai-uae/">property investment risk checklist</a> to review your shortlist. Contact Zenith using the enquiry form below to request the current written unit price, floor plan, availability, payment schedule and inclusions. No rental, capital growth or investment result is guaranteed.</p>' => '<p data-zenith-phase273="developer-direct-enquiry">Use the <a href="/top-investment-projects-in-dubai/">investment project comparison</a>, <a href="/safe-property-investment-in-dubai-uae/">property investment risk checklist</a> and <a href="https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/">Zenith project portfolio</a> to review your shortlist. For a developer-direct enquiry, identify your preferred location or project, unit type, indicative budget, purchase purpose and timing. Use the enquiry form below or <a href="https://zenithdeveloper.com/contact/">contact Zenith Developer</a> to request current written unit details, availability, price, payment milestones and inclusions. Do not include confidential documents in an initial enquiry. No rental, capital growth or investment result is guaranteed.</p>',
        ];
        foreach ($pairs as $old => $new) {
            if (substr_count($html, $old) === 1) $html = str_replace($old, $new, $html);
        }
        return $html;
    });
}, -1001);
