<?php
// Apartment investment and developer-direct buyer route, page 9917 only.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(9917)) return;
    ob_start(static function ($html) {
        $original = $html;
        if (strpos($html, 'data-zenith-apartment-buyers=') !== false) return $html;
        $before = '<p>For owner occupation, assess commute, amenities and affordability. The <a href="/best-dubai-property-for-investors-uae/">Dubai property investment buyer guide</a> provides a decision checklist. No residential property type guarantees rent or appreciation.</p>';
        $after = '<div data-zenith-apartment-buyers="direct-purchase"><p><strong>How can overseas buyers compare investment apartments in Dubai directly from a developer?</strong> Start with a named development and unit reference. Ask the developer or authorized seller to confirm the unit-specific availability, applicable ownership arrangements, current written price, floor plan, included specifications and payment schedule. Verify the project and seller, and seek independent advice on the specific ownership, contract and transaction requirements before making a payment.</p><ul><li><strong>Ready apartment:</strong> inspect the unit or request an appropriate inspection, confirm occupancy and lease terms, and review actual service charges and known maintenance requirements.</li><li><strong>Off-plan apartment:</strong> compare documented construction status, approved layout, scheduled payments, handover provisions and conditions for transfer or resale.</li><li><strong>Developer-direct quotation:</strong> compare the complete acquisition cost, reservation conditions and written exclusions with any other offer; buying directly does not automatically mean a lower total price.</li></ul><p>For owner occupation, assess commute, amenities and affordability. The <a href="/best-dubai-property-for-investors-uae/">Dubai property investment buyer guide</a> provides a decision checklist. No residential property type guarantees rent or appreciation. <a href="#zenith-enquiry">Request a unit-specific apartment shortlist</a> with the desired location, bedroom count, indicative budget and intended use.</p></div>';
        if (substr_count($html, $before) !== 1) return $original;
        $html = str_replace($before, $after, $html);
        $oldTitle = 'Real Estate Projects in Dubai: Compare J1, Armas &amp; Manarina';
        $newTitle = 'Dubai Apartment Investment Projects | J1, Armas &amp; Manarina';
        // Accept the source's encoded or literal ampersand representation.
        $foundTitle = false;
        foreach ([$oldTitle, str_replace('&amp;', '&', $oldTitle)] as $candidate) {
            if (substr_count($html, '<title>' . $candidate . '</title>') === 1) {
                $html = str_replace('<title>' . $candidate . '</title>', '<title>' . $newTitle . '</title>', $html);
                $foundTitle = true;
            }
            foreach (['property="og:title"', 'name="twitter:title"'] as $attr) {
                $html = str_replace($attr . ' content="' . $candidate . '"', $attr . ' content="' . $newTitle . '"', $html);
            }
        }
        if (!$foundTitle) return $original;
        $oldDesc = 'Compare Dubai real estate investment projects, including Zenith J1, Armas and Manarina. Check project status, costs, location and payment terms.';
        $newDesc = 'Compare Dubai apartment investment projects including Zenith J1, Armas and Manarina. Request unit layouts, written prices, costs and payment schedules.';
        foreach (['name="description"', 'property="og:description"', 'name="twitter:description"'] as $attr) {
            $html = str_replace($attr . ' content="' . $oldDesc . '"', $attr . ' content="' . $newDesc . '"', $html);
        }
        $copy = [
            'LET’S FIND YOUR ZENITH HOME' => 'REQUEST AN APARTMENT PROJECT SHORTLIST',
            'LET&#8217;S FIND YOUR ZENITH HOME' => 'REQUEST AN APARTMENT PROJECT SHORTLIST',
            'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Compare current apartment availability, unit layouts, written price quotations and payment schedules for Zenith projects.',
            'Tell us about your next home.' => 'Request your apartment project comparison.',
            'Send your enquiry and our team will be in touch.' => 'Outline your preferred location, bedroom count, indicative budget, intended use and purchase timeline. Share only non-confidential details.',
            'Bedrooms, budget or a question (optional)' => 'Location, bedrooms, indicative budget, intended use and timeline (optional)',
        ];
        foreach ($copy as $before => $after) $html = str_replace($before, $after, $html);
        return $html;
    });
}, -100020);
