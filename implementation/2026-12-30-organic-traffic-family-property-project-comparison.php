<?php
// Traffic-first family home search intent; page 10083 only.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10083)) return;
    ob_start(static function ($html) {
        if (strpos($html, 'data-zenith-family-project-shortlist=') !== false) return $html;
        $anchor = '<p>Apartments, townhouses and villas serve different needs. Review the actual floor plan, building services and written purchase terms before shortlisting a residence.</p>';
        $oldTitle = 'Dubai Family Investment Properties | Family Home Buyer Guide';
        $newTitle = 'Family Homes in Dubai | Compare JVC and Dubai South Projects';
        if (substr_count($html, $anchor) !== 1 || substr_count($html, '<title>' . $oldTitle . '</title>') !== 1) return $html;
        $section = '<section data-zenith-family-project-shortlist="20261230" aria-labelledby="zenith-family-project-shortlist"><h3 id="zenith-family-project-shortlist">Which Dubai property projects are suitable for families?</h3><p>Start with your household size, required bedrooms, commute, everyday services and maximum total housing cost. These three Zenith residential project examples have different published layouts and locations; they are not a market-wide ranking or confirmation of available units.</p><ul><li><strong>Zenith J1 — Jumeirah Village Circle (JVC).</strong> Published one-, two- and three-bedroom apartment layouts. If you need separate bedrooms or a work-from-home room, compare the dimensioned plans and actual usable area. <a href="https://zenithdeveloper.com/zenith-j1-2/">Explore Zenith J1 layouts and project details</a>.</li><li><strong>Armas — Dubai South.</strong> Published studio, one- and two-bedroom layouts. For a family, review the two-bedroom floor plan, storage, internal circulation, balcony and daily travel requirements. <a href="https://zenithdeveloper.com/zenith-armas/">Review Armas apartments and floor plans</a>.</li><li><strong>Manarina — Dubai South.</strong> Published studio, one- and two-bedroom layouts. Compare the two-bedroom room arrangements, usable area, balcony, written specifications and ongoing building costs with another suitable unit. <a href="https://zenithdeveloper.com/manarina/">Explore Manarina project and floor plans</a>.</li></ul><p><strong>How should a family compare price and quality?</strong> Request a dated quotation for each selected unit, compare usable floor area and layout, documented finishes, acquisition costs, recurring charges, commute and expected possession terms. Assess personal housing suitability separately from any rental-income assumptions. Do not select solely by advertised starting price.</p><p>Project layout references reviewed 30 December 2026. Availability, prices and terms can change. <a href="#zenith-enquiry">Request current family-home options</a> with your preferred community, bedroom count, budget range and move-in timeframe.</p></section>';
        $html = str_replace($anchor, $anchor . $section, $html);
        $html = str_replace('<title>' . $oldTitle . '</title>', '<title>' . $newTitle . '</title>', $html);
        foreach (['property="og:title"', 'name="twitter:title"'] as $attr) {
            $html = str_replace($attr . ' content="' . $oldTitle . '"', $attr . ' content="' . $newTitle . '"', $html);
        }
        $oldDesc = 'Compare family homes in Dubai: apartments, townhouses and villas, community access, total costs and ready or off-plan options. Request current unit details.';
        $newDesc = 'Compare family homes in Dubai: Zenith J1 in JVC, Armas and Manarina in Dubai South. Review bedroom layouts, total costs and request current unit details.';
        foreach (['name="description"', 'property="og:description"', 'name="twitter:description"'] as $attr) {
            $html = str_replace($attr . ' content="' . $oldDesc . '"', $attr . ' content="' . $newDesc . '"', $html);
        }
        return $html;
    });
}, -100030);
