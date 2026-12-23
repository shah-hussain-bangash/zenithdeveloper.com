<?php
/** Public evidence of one active, narrowly scoped WordPress snippet; do not reinstall alongside the deployed version. 2026-12-23. */
/** Phase 277: two narrowly scoped public landing page improvements. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview()) return;
    $pages = ['dubai-property-investment-strategies' => ['old_title'=>'Dubai Property Investment Strategies: Cash Flow & Growth','new_title'=>'Dubai Property Investment Strategies | Compare Costs & Risk','old_desc'=>'Build a Dubai property investment plan: compare rental cash flow, growth and off-plan strategies using a five-step worksheet for costs, risks and exit.','new_desc'=>'Compare Dubai property strategies for rental income, growth and off-plan buying. Use a decision worksheet, cost and yield calculators, and due diligence checks.','pairs'=>['What is the best property investment strategy in Dubai? There is no single best strategy for every investor. A rental-income plan depends on net cash flow, a growth plan on uncertain future sale proceeds, and an off-plan plan on payment and delivery timing. Compare each option using the same assumptions and record the evidence behind them.'=>'<p data-zenith-phase277="strategy-answer"><strong>How do you compare property investment strategies in Dubai?</strong> Start with the intended use, budget, holding period and ability to meet payments. For rental income, compare documented rent, vacancy and annual expenses; for capital growth, compare uncertain future resale proceeds and exit costs; for off-plan buying, compare contractual payment milestones, project status and delivery risk. Use the same documented assumptions across shortlisted properties with the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">purchase cost calculator</a> and <a href="https://zenithdeveloper.com/dubai-property-rental-yield-calculator/">rental yield calculator</a>. No strategy guarantees returns.</p>',
'Ask any property adviser to provide the comparable evidence, assumptions, costs and service scope behind a yield-focused proposal. The worksheet is a research framework, not a return forecast or personalized investment recommendation. Use the Dubai property investment overview to compare asset types and the property investment risk guide for due diligence.'=>'<p data-zenith-phase277="adviser-scope"><strong>What should a real estate investment adviser provide?</strong> Ask for dated comparable transactions, rent and cost assumptions, downside scenarios, the scope and fees of their service, any conflicts of interest, and relevant authorizations. Compare evidence with <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">Dubai Land Department real estate data</a> and independently verify the project. Zenith Developer can provide information about its own developments; this guide is not independent financial advice or a personalized investment recommendation. <a href="https://zenithdeveloper.com/contact/">Request current project information from Zenith</a> with your budget range, preferred property type, acquisition timeline and intended use. Review the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">investment opportunities overview</a> and <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">property investment risk guide</a>; seek qualified independent advice where appropriate.</p>']],
'best-dubai-property-for-investors-uae' => ['old_title'=>'Best Property Investment in Dubai | Compare Areas & Costs','new_title'=>'Best Dubai Property for Investors | Compare Costs & Risks','old_desc'=>'Compare Dubai property investments by location, ready versus off-plan costs and rental expenses. Use purchase cost and rental yield calculators and a buyer checklist.','new_desc'=>'Compare Dubai properties for investors by location, acquisition costs, rental expenses and delivery risk. Use buyer checklists and cost and yield calculators.','pairs'=>['The best property investment in Dubai depends on your objective, not a universal ranking. Compare completed and off-plan homes by total acquisition outlay, usable area, local transaction and lease evidence, annual operating costs, timing and exit risks. For rental-income buyers, use the same cost and vacancy assumptions for comparable units; for personal use, prioritize practical location and suitability.'=>'<p data-zenith-phase277="investor-intent">The best Dubai property for an investor depends on the intended use, budget, holding period and risk tolerance, not a universal ranking. Compare completed and off-plan homes by total acquisition outlay, usable area, local transaction and lease evidence, annual expenses, payment timing and exit costs. If you are searching for top investors in UAE real estate, note that this is a Dubai property buyer guide, not a ranked directory of people or firms. For investment approaches, see the <a href="https://zenithdeveloper.com/dubai-property-investment-strategies/">Dubai property investment strategies guide</a>.</p>',
'For a location-specific shortlist, review the Dubai South property buyer guide. Compare individual developments in the Dubai investment project comparison and explore the Zenith project portfolio in JVC and Dubai South. Request current written project details from Zenith if you need a floor plan, price, payment schedule or specifications.'=>'<p data-zenith-phase277="investor-enquiry"><strong>Preparing an investor shortlist?</strong> Review the <a href="https://zenithdeveloper.com/investment-properties-in-dubai-south/">Dubai South buyer guide</a>, <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">investment project comparison</a> and <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">recorded Dubai real estate data</a>, then explore the <a href="https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/">Zenith project portfolio</a> in JVC and Dubai South. <a href="https://zenithdeveloper.com/contact/">Request current written project information</a> with your desired community, budget, preferred property type, intended use and purchase timeline. Ask for unit availability, floor plans, payment milestones and included specifications; confirm acquisition and ongoing costs independently. Zenith supplies information on its own developments and does not rank external investors.</p>']]];
    $cfg = null;
    foreach ($pages as $slug => $page) { if (is_page($slug)) { $cfg = $page; break; } }
    if (!$cfg) return;
    ob_start(static function ($html) use ($cfg) {
        $normalize = static function ($s) {
            return preg_replace('/\s+/u', ' ', trim(html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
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
}, -1100);
