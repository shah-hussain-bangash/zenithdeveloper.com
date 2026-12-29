<?php
/**
 * Off-plan buyer document request — page 8316 only.
 * Preserve existing comparison, canonical, schema, form fields and submission.
 */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(8316)) {
        return;
    }
    ob_start(static function ($html) {
        $anchor = '<p>Keep dated copies of the signed documents and receipts. Refer to the <a href="/best-dubai-property-for-investors-uae/">property buyer guide</a> for broader evaluation criteria.</p>';
        $addition = '<p data-zenith-offplan="quote-check"><strong>Request a comparable written project quotation.</strong> Ask for the project and unit reference, quotation date and expiry, unit price, reservation amount and refund conditions, and a schedule showing the amount, due date or milestone trigger for each payment. Request a separate list of fees and any conditions attached to the quoted plan. If comparing two offers, use equivalent unit types and check the total payable, not just the advertised deposit. Ask which details are confirmed and which remain provisional.</p>';
        if (strpos($html, 'data-zenith-offplan="quote-check"') === false && substr_count($html, $anchor) === 1) {
            $html = str_replace($anchor, $anchor . $addition, $html);
        }
        if (strpos($html, 'id="zenith-enquiry"') !== false) {
            $copy = [
                'LET’S FIND YOUR ZENITH HOME' => 'REQUEST OFF-PLAN PROJECT AND PAYMENT DETAILS',
                'LET&#8217;S FIND YOUR ZENITH HOME' => 'REQUEST OFF-PLAN PROJECT AND PAYMENT DETAILS',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Share your preferred project, unit type, indicative budget and purchase timeline. Request current written pricing, availability and payment milestones.',
                'Tell us about your next home.' => 'Tell us about your off-plan property requirements.',
                'Send your enquiry and our team will be in touch.' => 'Choose a project or Help me choose. Request a written payment schedule; listed preferences are not confirmed offers. Share only non-confidential details.',
                'Bedrooms, budget or a question (optional)' => 'Project, unit type, budget or payment-plan question (optional)',
            ];
            foreach ($copy as $old => $new) {
                $count = substr_count($html, $old);
                if ($count >= 1 && $count <= 8) {
                    $html = str_replace($old, $new, $html);
                }
            }
        }
        return $html;
    });
}, -100005);
