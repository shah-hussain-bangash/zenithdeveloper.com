<?php
// Premium residence and luxury investment routing; page IDs 9809 and 8377 only.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page([9809, 8377])) return;
    $premium = is_page(9809);
    ob_start(static function ($html) use ($premium) {
        $original = $html;
        if (strpos($html, 'data-zenith-premium-buyer=') !== false) return $html;
        if ($premium) {
            $replacements = [
                '<p>A premium apartment may offer shared amenities and easier building maintenance; a villa may prioritize private outdoor space and more maintenance responsibility. A serviced residence may include operational services under a separate agreement. Ask what is included, optional or charged separately before comparing prices.</p>' =>
                '<div data-zenith-premium-buyer="residence-selection"><p><strong>How do you compare premium properties in Dubai?</strong> Start with the exact unit, floor plan and documented inclusions. Apartment buyers can compare usable space, privacy, finish schedules, access and shared amenities; villa buyers should also review private outdoor space and maintenance obligations. For serviced residences, request the service agreement and establish which services are included, optional or charged separately.</p><p>Separate features you value for personal use from evidence of rental demand. For income or portfolio considerations, see the <a href="https://zenithdeveloper.com/millionaires-invest-in-dubai-property/">luxury property investment guide</a>. For actual project comparisons, review the <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">Dubai apartment investment project shortlist</a> and request current unit-specific information.</p></div>',
                '<p>Choose a shortlist using your intended use, location, layout, service scope, documented costs and project status. Review the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> for a broader comparison of asset routes. <a href="https://zenithdeveloper.com/contact/">Contact Zenith</a> to request current property details; compare them independently before making a decision.</p>' =>
                '<p>Choose a shortlist using your intended use, location, layout, service scope, documented costs and project status. Review the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> for a broader comparison of asset routes. <a href="#zenith-enquiry">Request a premium residence shortlist from Zenith</a> with preferred location, bedroom count, indicative budget and essential features; compare current written property details independently before making a decision.</p>',
            ];
        } else {
            $replacements = [
                '<p>A branded residence may offer design, concierge or hospitality features, but assess exactly which services are included, who operates them, how fees are set and whether the brand agreement affects resale. Compare the premium with an equivalent non-branded unit before deciding.</p>' =>
                '<div data-zenith-premium-buyer="investment-comparison"><p>A branded residence may offer design, concierge or hospitality features, but assess exactly which services are included, who operates them, how fees are set and whether the brand agreement affects resale. Compare the premium with an equivalent non-branded unit before deciding.</p><p><strong>How should investors assess the premium for a luxury apartment?</strong> Compare units of similar size, location, condition and delivery stage. Record the difference in total acquisition cost, recurring service and management charges, evidenced rental income and likely costs of exit. Test whether lower-than-expected rent or a delayed resale would change the comparison. Do not assume luxury finishes or brand association produce a proportional return.</p><p>For the residence-specific assessment, use the <a href="https://zenithdeveloper.com/dubai-premium-property-developments/">premium Dubai property buyer guide</a> to compare layouts, specifications and documented amenities separately from the investment case.</p></div>',
            ];
        }
        foreach ($replacements as $before => $after) {
            if (substr_count($html, $before) !== 1) return $original;
            $html = str_replace($before, $after, $html);
        }
        if ($premium) {
            $oldTitle = 'Dubai Premium Lifestyle Developments: Buyer Guide';
            $newTitle = 'Premium Properties in Dubai | Luxury Residence Buyer Guide';
            if (substr_count($html, '<title>' . $oldTitle . '</title>') !== 1) return $original;
            $html = str_replace('<title>' . $oldTitle . '</title>', '<title>' . $newTitle . '</title>', $html);
            foreach (['property="og:title"', 'name="twitter:title"'] as $attr) {
                $html = str_replace($attr . ' content="' . $oldTitle . '"', $attr . ' content="' . $newTitle . '"', $html);
            }
            $oldDesc = 'Compare premium Dubai residences by location, finishes, amenities, ownership costs and delivery status. Explore ready and off-plan buyer checks.';
            $newDesc = 'Compare premium properties in Dubai, including luxury apartments and residences. Review floor plans, finishes, amenities, costs and delivery evidence.';
            foreach (['name="description"', 'property="og:description"', 'name="twitter:description"'] as $attr) {
                $html = str_replace($attr . ' content="' . $oldDesc . '"', $attr . ' content="' . $newDesc . '"', $html);
            }
            $copy = [
                'LET’S FIND YOUR ZENITH HOME' => 'REQUEST A PREMIUM RESIDENCE SHORTLIST',
                'LET&#8217;S FIND YOUR ZENITH HOME' => 'REQUEST A PREMIUM RESIDENCE SHORTLIST',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Request current residence availability, floor plans, finish specifications, documented amenities and written pricing for your preferred Zenith development.',
                'Tell us about your next home.' => 'Discuss your premium residence requirements.',
                'Send your enquiry and our team will be in touch.' => 'Outline your preferred community, bedroom count, indicative budget, intended use and essential features. Share only non-confidential details.',
                'Bedrooms, budget or a question (optional)' => 'Community, bedrooms, indicative budget, intended use and essential features (optional)',
            ];
            foreach ($copy as $before => $after) $html = str_replace($before, $after, $html);
        }
        return $html;
    });
}, -100020);
