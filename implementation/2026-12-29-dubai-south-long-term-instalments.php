<?php
/**
 * Dubai South instalment enquiries — page 10222 only.
 * Preserve existing project and cost guidance and form submission handling.
 */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10222)) {
        return;
    }
    ob_start(static function ($html) {
        $anchor = '<p data-zenith-phase270="payment-path">For Dubai South residence examples, review <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a>, then <a href="https://zenithdeveloper.com/contact/">request the current written availability, total price and payment schedule</a>. Do not assume a flexible or post-handover plan is offered for a particular unit. See the <a href="https://zenithdeveloper.com/best-off-plan-developers-in-dubai/">off-plan developer guide</a> for project and payment-plan verification.</p>';
        $block = '<p data-zenith-ds-instalment="request"><strong>Can you buy a Dubai South property on long-term instalments?</strong> Availability depends on the specific project, unit and written offer. A plan described as 10/90 indicates a split of the purchase price, not necessarily the number or frequency of instalments. For illustration only, AED 1,000,000 split 10/90 means AED 100,000 initially and AED 900,000 remaining before fees. A separate written schedule must establish when each amount is due, whether the term starts at booking or handover, and whether any larger final payment applies. This is not a current offer. For apartments, lofts, townhouses or villas, first confirm which unit types are actually available; no specific inventory is implied. <a href="#zenith-enquiry">Request Dubai South unit availability and a dated instalment schedule</a> for your preferred property type.</p>';
        if (strpos($html, 'data-zenith-ds-instalment="request"') === false && substr_count($html, $anchor) === 1) {
            $html = str_replace($anchor, $anchor . $block, $html);
        }
        $old = 'Compare Dubai South property locations, ready and off-plan options, acquisition costs and project status. Use the buyer checklist to request current terms.';
        $new = 'Compare Dubai South investment properties, ready and off-plan options, acquisition costs and payment plans. Request written unit availability and instalment terms.';
        $matches = substr_count($html, $old);
        if ($matches >= 1 && $matches <= 12) {
            $html = str_replace($old, $new, $html);
        }
        if (strpos($html, 'id="zenith-enquiry"') !== false) {
            $copy = [
                'LET’S FIND YOUR ZENITH HOME' => 'REQUEST DUBAI SOUTH PROPERTY AND INSTALMENT DETAILS',
                'LET&#8217;S FIND YOUR ZENITH HOME' => 'REQUEST DUBAI SOUTH PROPERTY AND INSTALMENT DETAILS',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Tell us which property type and payment timeframe you prefer. Request current unit availability, purchase price and the full written payment schedule.',
                'Tell us about your next home.' => 'Tell us about your Dubai South property requirements.',
                'Send your enquiry and our team will be in touch.' => 'Share your indicative budget, preferred unit type and instalment timeframe. Payment preferences are not confirmed offers; please share only non-confidential details.',
                'Bedrooms, budget or a question (optional)' => 'Unit type, budget, instalment timeframe or question (optional)',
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
}, -100006);
