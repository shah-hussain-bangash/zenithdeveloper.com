<?php
/** Existing Phase 284 snippet amended; replace existing snippet, do not install a duplicate. */
/** Phase 284: project-specific buyer intent and live inventory pathways. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview()) return;
    $pages = ['zenith-armas'=>['old_title'=>'Armas by Zenith | Dubai South Apartments','new_title'=>'Armas by Zenith | Dubai South Apartments','old_desc'=>'Discover Armas by Zenith in Dubai South, with studio, one- and two-bedroom apartments, floor plans, leisure amenities and payment-plan options.','new_desc'=>'Explore Armas by Zenith apartments in Dubai South. View studio, 1 and 2-bedroom floor plans, selected unit prices, availability and payment-plan options.','pairs'=>['Armas by Zenith offers studio, one and two-bedroom residences in Dubai South. Compare the Armas floor plans by internal layout, balcony space and room arrangement. For a selected home, ask the sales team for current availability, the latest dated construction update, expected handover information and a written payment schedule. Explore the lobby, living spaces and shared leisure amenities in the project catalogue.'=>'Armas by Zenith is a Dubai South residential development with studio, one- and two-bedroom apartment layouts. Compare the <a href="https://www.zenith-investment.com/documents/armas/layouts.pdf" target="_blank" rel="noopener noreferrer">Armas floor plans</a> by internal space, balcony and room arrangement. <a href="#zp-live" data-tool="availability">View selected Armas apartments, prices and unit files</a> in the developer\'s live portal. Confirm current availability, dated construction progress, expected handover and a written offer for your chosen unit.',
'Explore post-handover options, from 3 years at 0% interest to financing over 10 years.'=>'Compare Armas payment-plan options, including the published 3-year post-handover option and longer developer-financing options. <a href="#zp-live" data-tool="offer">Request a unit-specific payment schedule</a> with your preferred initial payment and term.',
'Available plans depend on the selected unit and eligibility. Your written offer confirms the payment schedule, interest, fees and total cost. Financing is approved by the developer.'=>'Published plans are examples, not approval or a reservation. Availability, initial and post-handover instalments, interest calculation, fees and eligibility depend on the selected unit and current developer rules. Confirm the total payable and dated schedule in your written offer. If you have questions, <a href="https://zenithdeveloper.com/contact/#zb-enquiry">contact Zenith Developer</a>.']],
'manarina'=>['old_title'=>'Manarina Dubai South | Floor Plans & Apartments by Zenith','new_title'=>'Manarina by Zenith | Dubai South Prices & Floor Plans','old_desc'=>'Manarina by Zenith in Dubai South: studios, 1- and 2-bedroom apartments, floor plans and amenities. Request current availability and written payment terms.','new_desc'=>'Explore Manarina in Dubai South: studio, 1 and 2-bedroom floor plans, selected unit prices and payment options. Request current availability.','pairs'=>['Manarina pairs its distinctive curved architecture with contemporary interiors and shared amenities. Discover studio, one and two-bedroom homes, and explore the living spaces, pool and fitness areas through the project catalogue.'=>'Manarina by Zenith Developer is a residential development in Dubai South featuring curved architecture and studio, one- and two-bedroom floor plans. To compare Manarina apartment prices, layouts, balcony areas and current selected availability, <a href="#zp-live" data-tool="availability">open the Manarina unit and floor-plan selector</a>. Choose a residence type, then review the selected available units and their floor plans. Confirm the exact layout, balcony area, written unit price, construction update, expected handover and payment terms with Zenith. The catalogue illustrates the design intent.',
'Explore post-handover options, from 3 years at 0% interest to financing over 10 years.'=>'Compare Manarina\'s published payment-plan options, including the 3-year post-handover option and longer developer-financing options. <a href="#zp-live" data-tool="offer">Request a unit-specific Manarina payment schedule</a> with your preferred initial payment and term.',
'Available plans depend on the selected unit and eligibility. Your written offer confirms the payment schedule, interest, fees and total cost. Financing is approved by the developer.'=>'The selected-unit portal shows current developer-published pricing and availability; this is not a complete inventory or a reservation. Published payment examples depend on unit eligibility, current developer rules, interest calculation, fees and written terms. Confirm the total payable and instalment schedule before committing. For assistance, <a href="https://zenithdeveloper.com/contact/#zb-enquiry">contact Zenith Developer</a>.']]];
    $cfg = null;
    foreach ($pages as $slug => $page) { if (is_page($slug)) { $cfg = $page; break; } }
    if (!$cfg) return;
    ob_start(static function ($html) use ($cfg) {
        $normalize = static function ($s) {
            return trim(preg_replace('/[\s\x{00A0}]+/u',' ',html_entity_decode(strip_tags($s),ENT_QUOTES | ENT_HTML5,'UTF-8')));
        };
        if (preg_match_all('~<p\b([^>]*)>(.*?)</p>~is',$html,$matches,PREG_SET_ORDER)) {
            $found = [];
            foreach ($matches as $m) {
                $key = $normalize($m[2]);
                if (isset($cfg['pairs'][$key])) $found[$key][] = $m;
            }
            foreach ($found as $key => $items) {
                if (count($items) !== 1 || substr_count($html,$items[0][0]) !== 1) continue;
                $m = $items[0];
                $html = str_replace($m[0],'<p'.$m[1].' data-zenith-phase284="1">'.$cfg['pairs'][$key].'</p>',$html);
            }
        }
        if (!preg_match_all('~<head\b[^>]*>.*?</head>~is',$html,$heads) || count($heads[0]) !== 1) return $html;
        $head=$heads[0][0]; $new_head=$head;
        if (preg_match_all('~<title\b[^>]*>.*?</title>~is',$head,$titles) && count($titles[0]) === 1 && $normalize($titles[0][0]) === $cfg['old_title']) {
            $new_head=str_replace($titles[0][0],'<title>'.htmlspecialchars($cfg['new_title'],ENT_QUOTES | ENT_HTML5,'UTF-8').'</title>',$new_head);
        }
        if (preg_match_all('~<meta\b[^>]*>~i',$head,$tags)) {
            foreach ($tags[0] as $tag) {
                if (!preg_match('~(?:name|property)="(description|og:description|twitter:description|og:title|twitter:title)"~i',$tag,$name) || !preg_match('~content="([^"]*)"~i',$tag,$value)) continue;
                $title=in_array(strtolower($name[1]),['og:title','twitter:title'],true);
                $old=$title?$cfg['old_title']:$cfg['old_desc']; $new=$title?$cfg['new_title']:$cfg['new_desc'];
                if (html_entity_decode($value[1],ENT_QUOTES | ENT_HTML5,'UTF-8') === $old && substr_count($new_head,$tag) === 1) {
                    $new_head=str_replace($tag,str_replace($value[0],'content="'.htmlspecialchars($new,ENT_QUOTES | ENT_HTML5,'UTF-8').'"',$tag),$new_head);
                }
            }
        }
        // Manarina only: replace the generic logo share image as a complete validated set.
        if ($cfg['new_title'] === 'Manarina by Zenith | Dubai South Prices & Floor Plans') {
            $social = [
                'og:image' => ['https://zenithdeveloper.com/wp-content/uploads/2026/10/zenith-logo.png','https://www.zenith-investment.com/img/manarina-catalog-exterior.webp'],
                'og:image:secure_url' => ['https://zenithdeveloper.com/wp-content/uploads/2026/10/zenith-logo.png','https://www.zenith-investment.com/img/manarina-catalog-exterior.webp'],
                'og:image:width' => ['512','1500'],
                'og:image:height' => ['512','850'],
                'og:image:type' => ['image/png','image/webp'],
                'twitter:image' => ['https://zenithdeveloper.com/wp-content/uploads/2026/10/zenith-logo.png','https://www.zenith-investment.com/img/manarina-catalog-exterior.webp'],
            ];
            $candidate = $new_head;
            $seen = [];
            if (preg_match_all('~<meta\b[^>]*>~i', $new_head, $social_tags)) {
                foreach ($social_tags[0] as $tag) {
                    if (!preg_match('~(?:name|property)="([^"]*)"~i', $tag, $key) || !isset($social[$key[1]])) continue;
                    if (!preg_match('~content="([^"]*)"~i', $tag, $value) || $value[1] !== $social[$key[1]][0] || isset($seen[$key[1]]) || substr_count($candidate,$tag) !== 1) { $seen = []; break; }
                    $candidate = str_replace($tag, str_replace($value[0], 'content="'.htmlspecialchars($social[$key[1]][1], ENT_QUOTES | ENT_HTML5, 'UTF-8').'"', $tag), $candidate);
                    $seen[$key[1]] = true;
                }
            }
            if (count($seen) === count($social)) $new_head = $candidate;
        }
        if (substr_count($html,$head)===1) $html=str_replace($head,$new_head,$html);
        return $html;
    });
}, -1700);
