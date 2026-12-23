<?php
/** Phase 276: 23 December 2026. Evidence copy of three separate live WordPress snippets. Page-scoped exact-match transformations; no credentials or private data. Do not re-install alongside active snippets. */

add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('dubais-top-20-selected-developers')) return;
    ob_start(static function ($html) {
        $pairs = [
            'Looking for a current developer shortlist? Read the 2026 comparison of 20 Dubai property developers for project examples, official source links and practical buyer checks. This 2025 report is retained for historical context.' => '<p data-zenith-phase276="comparison-route"><strong>Looking for the current Dubai developer comparison?</strong> This page preserves the 2025 historical selection. For a newer buyer shortlist, see the <a href="https://zenithdeveloper.com/top-20-property-developers-in-dubai/">2026 Dubai property developer comparison guide</a>, which includes project examples, source links and buyer checks. Neither page is an official UAE-wide ranking.</p>',
            'Comparing top property developers in the UAE? This 2025 selection focuses on Dubai, not all seven emirates. Begin with the emirate and project type you want, then compare developers using the same evidence: completed projects and delivery history, project-specific registration and progress records where available, written specifications and payment terms, and post-handover service and ownership costs. Request documents for the actual project rather than relying on a historical ranking. For practical next steps, read our off-plan buyer due-diligence guide and real estate investment risk guide.' => '<p data-zenith-phase276="uae-comparison-answer"><strong>How should buyers compare the top 20 property developers in the UAE?</strong> There is no single official ranking established by this Dubai-only historical report. Start with the emirate, asset type and project stage. Compare the same evidence for each shortlist: named completed developments and verified delivery history; registered project status where applicable; written unit specifications, purchase costs and payment milestones; and documented ownership and post-handover obligations. For Dubai projects, consult the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">Dubai Land Department project status enquiry</a>. Review the <a href="https://zenithdeveloper.com/2024/03/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations-2/">off-plan buyer due-diligence guide</a> and <a href="https://zenithdeveloper.com/what-risks-are-involved-in-real-estate-investments/">investment risk guide</a> before making a commitment. For Zenith projects, browse the <a href="https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/">project portfolio</a> or <a href="https://zenithdeveloper.com/contact/">request current written project details</a> with your preferred location, unit type, budget and timeline.</p>',
        ];
        if (preg_match_all('~<p\\b[^>]*>.*?</p>~is', $html, $matches)) {
            $targets = [];
            foreach ($matches[0] as $paragraph) {
                $normalized = preg_replace('/\\s+/u', ' ', trim(html_entity_decode(strip_tags($paragraph), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                if (isset($pairs[$normalized])) $targets[$normalized][] = $paragraph;
            }
            foreach ($targets as $normalized => $items) {
                if (count($items) === 1 && substr_count($html, $items[0]) === 1) $html = str_replace($items[0], $pairs[$normalized], $html);
            }
        }
        $old_title = 'Top 20 Dubai Developers: 2025 Review & Selection Criteria';
        $new_title = 'Top 20 Dubai Property Developers (2025) | Compare & Verify';
        $old_desc = 'Explore Zenith’s historical 2025 Dubai developer selection criteria, including delivery and capability, with a link to the 2026 developer comparison guide.';
        $new_desc = 'Review 20 selected Dubai property developers from 2025, not a UAE-wide ranking. Compare project delivery, costs and buyer checks; find the linked 2026 guide.';
        if (preg_match_all('~<title\\b[^>]*>.*?</title>~is', $html, $titles) && count($titles[0]) === 1) {
            $tag = $titles[0][0];
            if (trim(html_entity_decode(strip_tags($tag), ENT_QUOTES | ENT_HTML5, 'UTF-8')) === $old_title) {
                $html = str_replace($tag, '<title>' . htmlspecialchars($new_title, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</title>', $html);
            }
        }
        if (preg_match_all('~<meta\\b[^>]*>~i', $html, $meta)) {
            foreach ($meta[0] as $tag) {
                if (!preg_match('~(?:name|property)="(description|og:description|twitter:description|og:title|twitter:title)"~i', $tag, $name)) continue;
                if (!preg_match('~content="([^"]*)"~i', $tag, $value)) continue;
                $decoded = html_entity_decode($value[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $is_title = in_array(strtolower($name[1]), ['og:title', 'twitter:title'], true);
                $old = $is_title ? $old_title : $old_desc;
                $new = $is_title ? $new_title : $new_desc;
                if ($decoded === $old && substr_count($html, $tag) === 1) {
                    $html = str_replace($tag, str_replace($value[0], 'content="' . htmlspecialchars($new, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"', $tag), $html);
                }
            }
        }
        return $html;
    });
}, -1001);

/** Phase 276 — restrict the title guard to HEAD; SVG title elements are not page titles. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('dubais-top-20-selected-developers')) return;
    ob_start(static function ($html) {
        if (!preg_match_all('~<head\\b[^>]*>.*?</head>~is', $html, $heads) || count($heads[0]) !== 1) return $html;
        $head = $heads[0][0];
        if (!preg_match_all('~<title\\b[^>]*>.*?</title>~is', $head, $titles) || count($titles[0]) !== 1) return $html;
        $title = $titles[0][0];
        if (trim(html_entity_decode(strip_tags($title), ENT_QUOTES | ENT_HTML5, 'UTF-8')) !== 'Top 20 Dubai Developers: 2025 Review & Selection Criteria') return $html;
        $new_head = str_replace($title, '<title>Top 20 Dubai Property Developers (2025) | Compare &amp; Verify</title>', $head);
        if (substr_count($html, $head) === 1) $html = str_replace($head, $new_head, $html);
        return $html;
    });
}, -1002);

add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('manarina')) return;
    ob_start(static function ($html) {
        $pairs = ['Manarina brings a distinctive architectural expression to Dubai South. Flowing façades and generous balconies frame contemporary residences, while inviting leisure spaces create room to slow down, connect and enjoy everyday life.' => '<p data-zenith-phase276="manarina-project-answer">Manarina by Zenith Developer is a residential development in Dubai South. Its published project information features studio, one- and two-bedroom residences, balconies and leisure amenities. Explore the project imagery and floor plans, and request the current approved unit specifications and availability from Zenith before choosing a residence.</p>', 'Contemporary interiors, warm finishes and spacious balconies create a comfortable setting for everyday living. Speak to our team for approved unit layouts, current availability and detailed specifications.' => '<p data-zenith-phase276="manarina-enquiry">Contemporary interiors, warm finishes and spacious balconies create a comfortable setting for everyday living. <a href="#zp-live">Browse the Manarina project and floor-plan enquiry options</a> or <a href="https://zenithdeveloper.com/contact/">contact Zenith Developer</a> with your preferred unit type, indicative budget and purchase timeline. Request the current written price, availability, floor plan, payment milestones and included specifications; confirm terms for the specific residence.</p>'];
        if (preg_match_all('~<p\\b[^>]*>.*?</p>~is', $html, $matches)) {
            $targets = [];
            foreach ($matches[0] as $paragraph) {
                $normalized = preg_replace('/\\s+/u', ' ', trim(html_entity_decode(strip_tags($paragraph), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                if (isset($pairs[$normalized])) $targets[$normalized][] = $paragraph;
            }
            foreach ($targets as $normalized => $items) {
                if (count($items) === 1 && substr_count($html, $items[0]) === 1) $html = str_replace($items[0], $pairs[$normalized], $html);
            }
        }
        $old_title = 'Manarina Dubai South | Apartments by Zenith Developer';
        $new_title = 'Manarina Dubai South | Floor Plans & Apartments by Zenith';
        $old_desc = 'Explore Manarina in Dubai South: studio, one- and two-bedroom residences, floor plans, amenities and payment options. Enquire with Zenith.';
        $new_desc = 'Manarina by Zenith in Dubai South: studios, 1- and 2-bedroom apartments, floor plans and amenities. Request current availability and written payment terms.';
        if (preg_match_all('~<head\\b[^>]*>.*?</head>~is', $html, $heads) && count($heads[0]) === 1) {
            $head = $heads[0][0];
            $new_head = $head;
            if (preg_match_all('~<title\\b[^>]*>.*?</title>~is', $head, $titles) && count($titles[0]) === 1) {
                $tag = $titles[0][0];
                if (trim(html_entity_decode(strip_tags($tag), ENT_QUOTES | ENT_HTML5, 'UTF-8')) === $old_title) {
                    $new_head = str_replace($tag, '<title>' . htmlspecialchars($new_title, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</title>', $new_head);
                }
            }
            if (preg_match_all('~<meta\\b[^>]*>~i', $head, $meta)) {
                foreach ($meta[0] as $tag) {
                    if (!preg_match('~(?:name|property)="(description|og:description|twitter:description|og:title|twitter:title)"~i', $tag, $name)) continue;
                    if (!preg_match('~content="([^"]*)"~i', $tag, $value)) continue;
                    $is_title = in_array(strtolower($name[1]), ['og:title', 'twitter:title'], true);
                    $old = $is_title ? $old_title : $old_desc;
                    $new = $is_title ? $new_title : $new_desc;
                    if (html_entity_decode($value[1], ENT_QUOTES | ENT_HTML5, 'UTF-8') === $old && substr_count($new_head, $tag) === 1) {
                        $new_head = str_replace($tag, str_replace($value[0], 'content="' . htmlspecialchars($new, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"', $tag), $new_head);
                    }
                }
            }
            if (substr_count($html, $head) === 1) $html = str_replace($head, $new_head, $html);
        }
        return $html;
    });
}, -1001);
