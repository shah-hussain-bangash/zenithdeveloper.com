<?php
// Consolidated interior and premium property SEO; only the four specified pages.
// Retains original callbacks, guards, and original priority.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview()) return;
    if (is_page([9809, 8377])) {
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
        return;
    }
    if (is_page([9806, 10414])) {
        $service = is_page(9806);
        ob_start(static function ($html) use ($service) {
            $original = $html;
            if (strpos($html, 'data-zenith-interior-brief=') !== false) return $html;
            if ($service) {
                $replacements = [
                    '7d8d616' =>
                    '<div data-zenith-interior-brief="service-scope"><p><strong>What is included in luxury interior design services in Dubai?</strong> Scope varies by provider and agreement. Request a dated proposal and compare the same scope, deliverables, exclusions, programme, professional fees and payment milestones.</p><ul><li><strong>Concept design:</strong> confirm measured or supplied layouts, mood boards, material direction, representative views and revision limits. Ask whether technical drawings are excluded.</li><li><strong>Detailed design:</strong> request the required plans, elevations, joinery details, lighting and material schedules, and identify who coordinates specialist drawings and approvals.</li><li><strong>Fit-out and procurement:</strong> identify the responsible contracting entity, itemized quantities, supply and installation responsibilities, exclusions, lead times, change orders, inspection and handover arrangements.</li></ul><p>Do not assume a concept, design-only or turnkey quotation includes all three stages. Obtain written confirmation of actual service availability and the responsible entity before commissioning work.</p></div>',
                    '532c366' =>
                    '<p>Before signing, confirm the written scope, deliverables, material specifications, approvals responsibilities, programme, itemized costs, payments, change orders, warranties and snagging process. Compare a shortlist using the same criteria. If you are still defining the look and feel, read the <a href="/modern-luxury-interior-designs-dubai/">interior concept guide</a> first. <a href="#zenith-enquiry">Share a non-confidential interior design or fit-out brief with Zenith</a> and ask whether the required scope can be supported and which team or entity would be responsible.</p>',
                ];
                $copy = [
                    'LET’S FIND YOUR ZENITH HOME' => 'INTERIOR DESIGN AND FIT-OUT ENQUIRIES',
                    'LET&#8217;S FIND YOUR ZENITH HOME' => 'INTERIOR DESIGN AND FIT-OUT ENQUIRIES',
                    'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Outline your interior project and ask Zenith to confirm applicable service scope, responsible team and next steps.',
                    'Tell us about your next home.' => 'Discuss your interior project requirements.',
                    'Send your enquiry and our team will be in touch.' => 'For a standalone interior project, choose Help me choose and Discuss my options. Describe the property type, approximate area, required scope, indicative budget and timeline. Share no confidential plans or records here.',
                    'Bedrooms, budget or a question (optional)' => 'Property type, approximate area, design or fit-out scope, indicative budget and timeline (optional)',
                ];
            } else {
                $replacements = [
                    '1b93200' =>
                    '<div data-zenith-interior-brief="concept-worksheet"><p><strong>How do you develop a modern luxury interior concept for a Dubai home?</strong> Build a room-by-room concept sheet before pricing or ordering:</p><ol><li><strong>Layout:</strong> record measured circulation, furniture footprints, room functions and items to retain.</li><li><strong>Material palette:</strong> choose a base tone, floor finish, complementary wood or stone and a restrained accent metal; compare actual samples under room lighting.</li><li><strong>Lighting:</strong> identify ambient, task and accent layers, glare control and proposed fixture locations.</li><li><strong>Practical constraints:</strong> note existing services, maintenance needs, storage, budget and any design decisions needing professional review.</li></ol><p>Use the same sheet to compare alternative concepts and record unanswered questions. Translate the selected concept into coordinated drawings and written specifications before procurement.</p></div>',
                    '93a7085' =>
                    '<p>Confirm room measurements, concept palette, lighting layers, furniture dimensions, durability, service requirements and budget before moving forward. Shortlist design ideas against daily use and maintenance. When you are ready to commission a design, compare deliverables and fit-out scope in the <a href="/luxury-interior-design-services-dubai/">guide to selecting a designer and agreeing a scope</a>, then <a href="/luxury-interior-design-services-dubai/#zenith-enquiry">outline your interior project requirements</a> to discuss possible next steps.</p>',
                ];
                $copy = [
                    'LET’S FIND YOUR ZENITH HOME' => 'INTERIOR CONCEPT ENQUIRIES',
                    'LET&#8217;S FIND YOUR ZENITH HOME' => 'INTERIOR CONCEPT ENQUIRIES',
                    'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Share your intended design direction and property requirements; ask Zenith to confirm appropriate next steps and scope.',
                    'Tell us about your next home.' => 'Discuss your interior concept requirements.',
                    'Send your enquiry and our team will be in touch.' => 'For a standalone design enquiry, choose Help me choose and Discuss my options. Outline the property type, rooms, intended style, indicative budget and timeline. Share no confidential plans or records here.',
                    'Bedrooms, budget or a question (optional)' => 'Property type, rooms, design direction, indicative budget and timeline (optional)',
                ];
            }
            $expected = [
                '7d8d616' => 'Ask for a dated proposal identifying deliverables',
                '532c366' => 'Before signing, confirm the written scope',
                '1b93200' => 'Define a base palette, main floor finish',
                '93a7085' => 'Confirm room measurements, concept palette',
            ];
            foreach ($replacements as $id => $after) {
                $pattern = '~(<div\b[^>]*\bdata-id="' . preg_quote($id, '~') . '"[^>]*>\s*<div class="elementor-widget-container"[^>]*>)((?:(?!<div\b|</div>).)*)(</div>)~s';
                $matched = false;
                $html = preg_replace_callback($pattern, static function ($m) use ($after, $expected, $id, &$matched) {
                    if (strpos($m[2], $expected[$id]) === false) return $m[0];
                    $matched = true;
                    return $m[1] . $after . $m[3];
                }, $html, -1, $count);
                if ($html === null || $count !== 1 || !$matched) return $original;
            }
            foreach ($copy as $before => $after) $html = str_replace($before, $after, $html);
            return $html;
        });
    }
}, -100020);
