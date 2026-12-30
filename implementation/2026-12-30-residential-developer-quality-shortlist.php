<?php
// Residential buyer route and usable quality checklist, pages 10761 and 8983 only.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page([10761, 8983])) return;
    $investment = is_page(10761);
    ob_start(static function ($html) use ($investment) {
        $original = $html;
        if (strpos($html, 'data-zenith-residential-shortlist=') !== false) return $html;
        if ($investment) {
            $replacements = [
                '<p>Use this buyer checklist to compare individual units. For comparison across residential, commercial and development structures, use the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai real estate opportunities guide</a>.</p>' =>
                '<p data-zenith-residential-shortlist="investment-route">Use this residential property investment checklist to compare individual units and their documented costs. For Dubai South apartment or home purchases, use the <a href="https://zenithdeveloper.com/dubai-south-residential-developers/">residential developer quality checklist</a> to compare usable layouts, finish specifications and handover evidence before shortlisting. For comparison across residential, commercial and development structures, use the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai real estate opportunities guide</a>.</p>',
            ];
        } else {
            $replacements = [
                '<p class="zenith-phase91-section-7">Use the same comparison criteria for each home. Mark unknown details as pending verification rather than awarding a score based on a brochure.</p>' =>
                '<div data-zenith-residential-shortlist="quality-scorecard"><p><strong>Residential developer comparison: five evidence checks for each shortlisted home</strong></p><ul><li><strong>Layout:</strong> record the unit reference, usable room dimensions, orientation and storage; request the latest unit floor plan.</li><li><strong>Specification:</strong> compare the written finish schedule and included fixtures, not only rendered images.</li><li><strong>Construction:</strong> request dated progress evidence or inspect a comparable completed unit; confirm differences from the selected unit.</li><li><strong>Access and facilities:</strong> verify parking allocation, common areas, confirmed amenities and actual access routes.</li><li><strong>Handover and ownership:</strong> request written delivery terms, inspection and defect-reporting arrangements and available recurring cost estimates.</li></ul><p>For each check, record verified, pending or unsuitable and the document or observation supporting it. Treat pending evidence as a question, not a positive score. For rental-income objectives, use the <a href="https://zenithdeveloper.com/best-dubai-property-for-investors-uae/">residential property investment buyer checklist</a> to compare documented purchase and operating costs separately.</p></div>',
                '<p data-zenith-phase281="2-38"><a href="https://zenithdeveloper.com/contact/">Request a residential project brochure and current unit specifications</a> with your preferred bedroom count, budget, intended use and anticipated move-in date. Ask about confirmed shared facilities, finish schedules and handover arrangements before making a decision.</p>' =>
                '<p data-zenith-phase281="2-38"><a href="#zenith-enquiry">Request a residential project brochure, floor plan and current unit specifications</a> with your preferred bedroom count, indicative budget, intended use and anticipated move-in date. Ask about confirmed shared facilities, finish schedules and handover arrangements before making a decision.</p>',
            ];
        }
        foreach ($replacements as $before => $after) {
            if (substr_count($html, $before) !== 1) return $original;
            $html = str_replace($before, $after, $html);
        }
        if (!$investment) {
            $copy = [
                'LET’S FIND YOUR ZENITH HOME' => 'REQUEST A RESIDENTIAL PROJECT SHORTLIST',
                'LET&#8217;S FIND YOUR ZENITH HOME' => 'REQUEST A RESIDENTIAL PROJECT SHORTLIST',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Request current unit availability, floor plans, finish specifications and handover information for your preferred residential project.',
                'Tell us about your next home.' => 'Discuss your residential project requirements.',
                'Send your enquiry and our team will be in touch.' => 'Outline your preferred bedroom count, indicative budget, intended use and anticipated move-in date. Share only non-confidential details.',
                'Bedrooms, budget or a question (optional)' => 'Bedroom count, indicative budget, intended use and move-in date (optional)',
            ];
            foreach ($copy as $before => $after) $html = str_replace($before, $after, $html);
        }
        return $html;
    });
}, -100020);
