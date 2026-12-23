<?php
/** Sanitized public implementation evidence. Historical public text is retained solely as exact-match replacement keys. This snippet is already deployed; do not reinstall alongside it. */
/** Phase 281: developer and builder intent. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview()) return;
    $pages = ['dubai-south-property-developers'=>['old_title'=>'Dubai South Property Developers | Buyer Checklist','new_title'=>'Dubai South Developers & Builders | Buyer Checklist','old_desc'=>'Compare Dubai South developers and builders by project registration, construction evidence, payment terms, handover and after-sales support.','new_desc'=>'Compare Dubai South developers, builders and property development companies using verified project details, construction progress, handover and buyer checks.','pairs'=>['Choose a developer by comparing verifiable project details rather than promotional rankings. Ask for the registered developer and project identity, recent construction progress, written payment schedule, approved specifications, delivery commitments and after-sales arrangements. Compare the same criteria for each shortlisted development.'=>'<p data-zenith-phase281="0-1">A Dubai South property developer coordinates the project, approvals, sales and delivery; a builder or contractor carries out construction under the agreed scope. When comparing a property development company, confirm the named developer and builder, project registration, recent construction evidence, approved specifications, written payment terms and handover arrangements. Use the same checks for each company rather than relying on promotional rankings.</p>',
'Explore Zenith\'s Armas and Manarina project pages for developer-published information. Ask for current project documents rather than assuming availability. For property economics, read the Dubai South investment property guide. These examples are not independent rankings or guaranteed returns.'=>'<p data-zenith-phase281="0-2">Explore Zenith\'s <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a> project pages for developer-published evidence. Ask for current documents rather than assuming availability. For property economics, read the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South investment property guide</a>; for floor plans and finishing quality, use the <a href="https://zenithdeveloper.com/dubai-south-residential-developers/">residential developer quality guide</a>. These examples are not independent rankings or guaranteed returns.</p>',
'Call to Action:Discover the latest opportunities, compare available projects, and connect with trusted advisors today to explore premium investments from leading Dubai South property developers and start building your future in Dubai’s dynamic property market.'=>'<p data-zenith-phase281="0-42">To compare a Zenith project, <a href="https://zenithdeveloper.com/contact/">request current project documentation</a> with your preferred property type, budget range, intended use and target purchase or handover date. Ask for the registered project identity, construction update, unit plans, written pricing and payment schedule before deciding.</p>'],'headings'=>['Dubai South Property Developers: How to Choose'=>['Dubai South Developers and Builders: How to Choose',1]]],
'dubai-south-real-estate-developers'=>['old_title'=>'Invest in Dubai South Property | Costs & Investment Plan','new_title'=>'Dubai South Property Investment | Costs, Yield & Exit','old_desc'=>'Plan a Dubai South property investment: compare acquisition costs, rental yield, payment schedules, ready and off-plan risks, and exit scenarios.','new_desc'=>'Assess a Dubai South property investment with an acquisition budget, net yield, cash flow, payment schedule, delivery risk and exit scenario.','pairs'=>['Start with your investment objective: rental income, future occupation or resale. Establish your available cash, investment horizon and ability to fund delays before choosing a property.'=>'<p data-zenith-phase281="1-1">A Dubai South investment plan starts with the intended rental income, future occupation or resale, then tests total acquisition cost, net yield, cash flow and exit assumptions. Establish your available cash, investment horizon and capacity to fund delays before selecting a unit.</p>',
'For a developer or builder shortlist, see our Dubai South property developer comparison guide. This page focuses on assessing the investment itself.'=>'<p data-zenith-phase281="1-2">For a developer or builder shortlist, see our <a href="https://zenithdeveloper.com/dubai-south-property-developers/">Dubai South developers and builders buyer checklist</a>. This guide is for assessing the investment itself; use the <a href="https://zenithdeveloper.com/dubai-south-residential-developers/">residential design and quality guide</a> when comparing unit specifications.</p>',
'If your budget and investment plan fit a Zenith project, request its current availability, specifications, written costs and payment schedule. Compare these with the assumptions in your worksheet.'=>'<p data-zenith-phase281="1-26">If a Zenith project fits your investment plan, <a href="https://zenithdeveloper.com/contact/">request project-specific investment information</a> with your budget range, intended use, payment preferences and purchase timeline. Ask for current availability, specifications, written costs and instalments and compare them with the worksheet assumptions.</p>'],'headings'=>[]],
'dubai-south-residential-developers'=>['old_title'=>'Dubai South Residential Developers | Design & Community Quality','new_title'=>'Dubai South Residential & Apartment Developers | Quality','old_desc'=>'Compare Dubai South residential developers by design, floor plans, community facilities, construction quality, handover and everyday living.','new_desc'=>'Compare residential and apartment developers in Dubai South by floor plans, finish specifications, construction, community facilities and handover quality.','pairs'=>['A design-led residential community connects the architecture, floor plans, shared spaces and pedestrian experience to the daily needs of residents. Assess the actual layout, daylight, circulation, access and amenity specifications rather than relying on a design label.'=>'<p data-zenith-phase281="2-1">To compare residential and apartment developers in Dubai South, review the actual unit floor plan, daylight, ventilation, privacy, finish specification, parking and confirmed shared facilities. Assess construction and handover evidence alongside design and everyday usability rather than relying on a premium label.</p>',
'Zenith Developer\'s residential portfolio offers examples to research: Armas and Manarina. Review each published project description and request current specifications; these examples are not independent rankings.'=>'<p data-zenith-phase281="2-2">Zenith Developer publishes residential project examples including <a href="https://zenithdeveloper.com/zenith-armas/">Armas</a> and <a href="https://zenithdeveloper.com/manarina/">Manarina</a>. Review each project description and ask for current unit plans, finish schedules and specifications. These are developer-published sources, not independent rankings or confirmation of current inventory.</p>',
'For wider developer and builder verification, use the Dubai South developer comparison guide. This page concentrates on the quality and usability of residential environments.'=>'<p data-zenith-phase281="2-4">For wider company, developer and builder verification, use the <a href="https://zenithdeveloper.com/dubai-south-property-developers/">Dubai South developers and builders buyer checklist</a>. This guide concentrates on apartment and residential design, construction quality and long-term usability.</p>',
'Request a residential project brochure and written specifications to compare the unit, community facilities and handover arrangements before making a decision.'=>'<p data-zenith-phase281="2-38"><a href="https://zenithdeveloper.com/contact/">Request a residential project brochure and current unit specifications</a> with your preferred bedroom count, budget, intended use and anticipated move-in date. Ask about confirmed shared facilities, finish schedules and handover arrangements before making a decision.</p>'],'headings'=>['Dubai South Residential Developers: Design and Community Quality'=>['Dubai South Residential and Apartment Developers: Quality Checklist',1]]]];
    $cfg = null;
    foreach ($pages as $slug => $page) { if (is_page($slug)) { $cfg = $page; break; } }
    if (!$cfg) return;
    ob_start(static function ($html) use ($cfg) {
        $normalize = static function ($s) {
            return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        };
        if (preg_match_all('~<p\b[^>]*>.*?</p>~is', $html, $matches)) {
            $targets = [];
            foreach ($matches[0] as $paragraph) {
                $key = $normalize($paragraph);
                if (isset($cfg['pairs'][$key])) $targets[$key][] = $paragraph;
            }
            foreach ($targets as $key => $items) {
                if (count($items) === 1 && substr_count($html, $items[0]) === 1) $html = str_replace($items[0], $cfg['pairs'][$key], $html);
            }
        }
        if ($cfg['headings'] && preg_match_all('~<(h[123])\\b([^>]*)>(.*?)</\\1>~is', $html, $hs, PREG_SET_ORDER)) {
            $found = [];
            foreach ($hs as $h) {
                $key = $normalize($h[3]);
                if (isset($cfg['headings'][$key])) $found[$key][] = $h;
            }
            foreach ($found as $key => $matches) {
                [$new, $count] = $cfg['headings'][$key];
                if (count($matches) !== $count) continue;
                foreach ($matches as $h) {
                    $identical = count(array_filter($matches, static function ($m) use ($h) { return $m[0] === $h[0]; }));
                    if (substr_count($html, $h[0]) !== $identical) continue;
                    $html = str_replace($h[0], '<'.$h[1].$h[2].' data-zenith-phase281-heading="1">'.htmlspecialchars($new, ENT_QUOTES | ENT_HTML5, 'UTF-8').'</'.$h[1].'>', $html);
                }
            }
        }
        if (!$cfg['old_title']) return $html;
        if (!preg_match_all('~<head\b[^>]*>.*?</head>~is', $html, $heads) || count($heads[0]) !== 1) return $html;
        $head = $heads[0][0]; $new_head = $head;
        if (preg_match_all('~<title\b[^>]*>.*?</title>~is', $head, $titles) && count($titles[0]) === 1 && $normalize($titles[0][0]) === $cfg['old_title']) {
            $new_head = str_replace($titles[0][0], '<title>' . htmlspecialchars($cfg['new_title'], ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</title>', $new_head);
        }
        if (preg_match_all('~<meta\b[^>]*>~i', $head, $tags)) {
            foreach ($tags[0] as $tag) {
                if (!preg_match('~(?:name|property)="(description|og:description|twitter:description|og:title|twitter:title)"~i', $tag, $name) || !preg_match('~content="([^"]*)"~i', $tag, $value)) continue;
                $title = in_array(strtolower($name[1]), ['og:title','twitter:title'], true);
                $old = $title ? $cfg['old_title'] : $cfg['old_desc'];
                $new = $title ? $cfg['new_title'] : $cfg['new_desc'];
                if (html_entity_decode($value[1], ENT_QUOTES | ENT_HTML5, 'UTF-8') === $old && substr_count($new_head, $tag) === 1) {
                    $replacement = str_replace($value[0], 'content="' . htmlspecialchars($new, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"', $tag);
                    $new_head = str_replace($tag, $replacement, $new_head);
                }
            }
        }
        if (substr_count($html, $head) === 1) $html = str_replace($head, $new_head, $html);
        return $html;
    });
}, -1400);
