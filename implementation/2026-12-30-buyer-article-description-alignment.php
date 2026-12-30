<?php
/**
 * Residential property buyer intent — page 10761 only.
 * Existing buyer guide, canonical and form submission remain unchanged.
 */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10761)) {
        return;
    }
    ob_start(static function ($html) {
        $anchor = '<p>Match the property to your own housing or investment objective. Premium branding and waterfront views are not evidence of future returns. For a more detailed checklist, see the <a href="https://zenithdeveloper.com/millionaires-invest-in-dubai-property/">luxury property investment guide</a> and <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">investment project comparison</a>.</p>';
        $block = '<p data-zenith-residential="unit-shortlist"><strong>Which residential property is best for investment in Dubai?</strong> Start with the intended occupant and compare actual units. For a studio or one-bedroom apartment, check usable space, layout and comparable leases of the same size. For a two-bedroom or family apartment, compare bedroom layout, parking, everyday amenities and comparable family leases. For a luxury apartment, verify the specification, privacy, included amenities and recurring charges rather than assuming a premium rent. Use recent comparable sales and leases from the same building or nearby comparable stock wherever possible. Keep advertised listings separate from recorded transactions. For a home you intend to occupy, compare living requirements and total cost instead of treating rental yield as the sole objective. <a href="#zenith-enquiry">Request a residential unit shortlist and current written pricing</a>; availability and terms depend on the individual project and unit.</p>';
        if (strpos($html, 'data-zenith-residential="unit-shortlist"') === false && substr_count($html, $anchor) === 1) {
            $html = str_replace($anchor, $anchor . $block, $html);
        }
        $metadata = [
            'Best Property Investment in Dubai: Buyer Checklist' => 'Best Residential Property Investment in Dubai | Buyer Checklist',
            'Compare ready and off-plan homes in Dubai by total cost, rental yield, location and risk. Use a worked example and buyer checklist.' => 'Compare residential property investment in Dubai: apartments, luxury homes and ready or off-plan units by total cost, comparable rents, location and risk.',
        ];
        foreach ($metadata as $old => $new) {
            $count = substr_count($html, $old);
            if ($count >= 1 && $count <= 12) {
                $html = str_replace($old, $new, $html);
            }
        }
        // Match the existing Article description to the current, accurate search description.
        $article_old = '"description":"Find the best property investment in Dubai for your goals. Compare ready and off-plan homes, areas, ownership costs and risks with a buying checklist."';
        $article_new = '"description":"Compare residential property investment in Dubai: apartments, luxury homes and ready or off-plan units by total cost, comparable rents, location and risk."';
        if (substr_count($html, $article_old) === 1 && strpos($html, '"@type":"BlogPosting"') !== false) {
            $html = str_replace($article_old, $article_new, $html);
        }
        if (strpos($html, 'id="zenith-enquiry"') !== false) {
            $copy = [
                'LET’S FIND YOUR ZENITH HOME' => 'REQUEST A RESIDENTIAL PROPERTY SHORTLIST',
                'LET&#8217;S FIND YOUR ZENITH HOME' => 'REQUEST A RESIDENTIAL PROPERTY SHORTLIST',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Request current residential unit availability, floor plans, written pricing and payment details for your intended use.',
                'Tell us about your next home.' => 'Tell us about your residential property requirements.',
                'Send your enquiry and our team will be in touch.' => 'Share your preferred unit size, indicative budget, location and whether you intend to live in the home or rent it out. Share only non-confidential information.',
                'Bedrooms, budget or a question (optional)' => 'Unit size, budget, location or intended use (optional)',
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
