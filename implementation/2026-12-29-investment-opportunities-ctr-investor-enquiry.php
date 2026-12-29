<?php
/** Page-scoped investment opportunities metadata and enquiry copy. WordPress snippet export. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(9584)) {
        return;
    }
    ob_start(static function ($html) {
        if (strpos($html, 'zenith-phase93-route-comparison') === false) {
            return $html;
        }
        $metadata = [
            'Dubai Real Estate Investment Opportunities: 4 Routes' => 'Dubai Real Estate Investment Opportunities: Costs and Risks',
            'Compare Dubai property investment: ready homes, commercial property, off-plan purchases and development partnerships. Review costs and risks.' => 'Compare Dubai real estate investment opportunities: ready homes, commercial property, off-plan and development partnerships. Review costs, risks and calculators.',
        ];
        foreach ($metadata as $old => $new) {
            $count = substr_count($html, $old);
            if ($count >= 1 && $count <= 12) {
                $html = str_replace($old, $new, $html);
            }
        }
        if (strpos($html, 'id="zenith-enquiry"') === false) {
            return $html;
        }
        $copy = [
            'LET’S FIND YOUR ZENITH HOME' => 'EXPLORE DUBAI PROPERTY INVESTMENT OPTIONS',
            'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Outline your investment objective, preferred property type, approximate budget and purchase timeline. Request current property availability, itemised costs and written payment terms.',
            'Tell us about your next home.' => 'Tell us about your property investment requirements.',
            'Send your enquiry and our team will be in touch.' => 'If you are considering commercial property or development participation, choose Help me choose and Discuss my options, then share a non-confidential overview of your requirements.',
            'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Investment route, area, approximate budget or timeline (optional)"',
        ];
        foreach ($copy as $old => $new) {
            $count = substr_count($html, $old);
            if ($count >= 1 && $count <= 8) {
                $html = str_replace($old, $new, $html);
            }
        }
        return $html;
    });
}, -100002);
