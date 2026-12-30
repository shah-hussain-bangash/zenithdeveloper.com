<?php
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(8350)) {
        return;
    }
    ob_start(static function ($html) {
        if (strpos($html, 'zenith-phase80-plan') === false) {
            return $html;
        }
        $metadata = [
            'Dubai Property Investment Strategies: Yield and Growth' => 'Dubai Property Investment Strategies: 5-Step Plan and Yield',
            'Compare Dubai property strategies for rental income, growth and off-plan buying. Use a decision worksheet, cost and yield calculators, and due diligence checks.' => 'Build a Dubai property investment plan: compare rental yield, cash flow, growth and off-plan risks using a five-step worksheet and cost calculators.',
        ];
        foreach ($metadata as $old => $new) {
            $count = substr_count($html, $old);
            if ($count >= 1 && $count <= 12) {
                $html = str_replace($old, $new, $html);
            }
        }
        $needle = 'Calculate the break-even resale price and a delayed-exit scenario before considering this approach.</p>';
        if (strpos($html, 'data-id="2cf435c"') !== false && substr_count($html, $needle) === 1 && strpos($html, 'How can you calculate a break-even resale price?') === false) {
            $extra = '<p><strong>How can you calculate a break-even resale price?</strong> In a simplified hypothetical example, assume an AED 1,000,000 purchase price, AED 50,000 in acquisition expenses, AED 15,000 in holding costs and AED 20,000 in fixed disposal expenses, with no rental income. The arithmetic break-even sale price is AED 1,085,000. If a delayed exit adds three months of AED 3,000 in carrying costs, it becomes AED 1,094,000.</p><p>These invented inputs are not Dubai fee rates, quotations or forecasts. If disposal charges vary with sale price, or financing, rent or other cash flows apply, recalculate on that basis. Use the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">purchase cost calculator</a> with your own written quotes and review the actual resale terms before comparing alternatives.</p>';
            $html = str_replace($needle, $needle . $extra, $html);
        }
        if (strpos($html, 'id="zenith-enquiry"') !== false) {
            $copy = [
                'LET’S FIND YOUR ZENITH HOME' => 'PLAN YOUR DUBAI PROPERTY INVESTMENT',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Outline your investment objective, approximate budget, preferred property type and intended holding period. Request current project information, itemised costs and written payment terms.',
                'Tell us about your next home.' => 'Tell us about your investment planning requirements.',
                'Send your enquiry and our team will be in touch.' => 'Share a non-confidential outline of your plan. Choose Help me choose and Discuss my options if you are still comparing projects. Request project information, not independent financial advice.',
                'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Investment objective, budget, timeframe or preferred area (optional)"',
            ];
            foreach ($copy as $old => $new) {
                $count = substr_count($html, $old);
                if ($count >= 1 && $count <= 8) {
                    $html = str_replace($old, $new, $html);
                }
            }
        }

        // 2026-12-30: make the existing strategy answer easier to compare before the worksheet.
        $strategy_needle = '<p><strong>Five-step property investment planning worksheet:</strong>';
        if (strpos($html, 'data-zenith-phase277="strategy-answer"') !== false &&
            strpos($html, 'id="zenith-strategy-comparison"') === false &&
            substr_count($html, $strategy_needle) === 1) {
            $comparison = <<<'HTML'
<section id="zenith-strategy-comparison" aria-labelledby="zenith-strategy-comparison-title" style="margin:22px 0;max-width:100%;overflow-wrap:anywhere;">
<h3 id="zenith-strategy-comparison-title" style="margin:0 0 12px;">Compare four Dubai property investment approaches</h3>
<p>Rental income and capital growth are objectives; off-plan purchase and development participation are acquisition structures. They can overlap, so compare the cash commitments and rights under the actual agreement.</p>
<table style="width:100%;table-layout:fixed;border-collapse:collapse;font-size:inherit;line-height:1.5;">
<caption style="text-align:left;font-weight:600;padding:0 0 8px;">Strategy decision guide: evidence and downside checks</caption>
<thead><tr><th scope="col" style="width:31%;text-align:left;vertical-align:top;padding:9px;border:1px solid #bcb5a2;background:#f7f4ed;color:#30291c;">Approach</th><th scope="col" style="text-align:left;vertical-align:top;padding:9px;border:1px solid #bcb5a2;background:#f7f4ed;color:#30291c;">Compare before shortlisting</th></tr></thead>
<tbody>
<tr><th scope="row" style="text-align:left;vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Ready property for rental income</th><td style="vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Use recorded comparable leases, service charges, vacancy and operating costs. Test a lower-rent or longer-vacancy period using the <a href="/dubai-property-rental-yield-calculator/">rental yield calculator</a>.</td></tr>
<tr><th scope="row" style="text-align:left;vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Long-term capital growth</th><td style="vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Compare completed sales, maintenance needs and likely exit expenses. Test a flat or lower resale price and a later sale date; assess acquisition outlay with the <a href="/dubai-property-purchase-cost-calculator/">purchase cost calculator</a>.</td></tr>
<tr><th scope="row" style="text-align:left;vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Off-plan direct purchase</th><td style="vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Compare the written milestone schedule, project status, handover and resale terms. Test delayed rental income and whether available cash covers instalment dates. Review <a href="/zenith-off-plan-offer/">off-plan payment options</a> as a project-specific starting point.</td></tr>
<tr><th scope="row" style="text-align:left;vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Development participation</th><td style="vertical-align:top;padding:9px;border:1px solid #bcb5a2;">Review contribution dates, rights, governance, project costs, distribution and exit conditions. Test cost increases and delayed distributions; see the <a href="/property-investment-partnership-in-dubai/">property investment partnership guide</a>.</td></tr>
</tbody></table>
<p style="margin:12px 0 0;">Use the worksheet below to record the same evidence for each option. These are comparison criteria, not forecasts or personalized recommendations; returns are not guaranteed.</p>
</section>
HTML;
            $html = str_replace($strategy_needle, $comparison . $strategy_needle, $html);
        }

        // Page-specific hero shortcuts: distinguish planning tools from the broad investment overview.
        $hero = '<h1 class="elementor-heading-title elementor-size-default">Dubai Property Investment Strategies for Cash Flow and Growth</h1>';
        $worksheet = '<p><strong>Five-step property investment planning worksheet:</strong>';
        if (substr_count($html, $hero) === 1 &&
            substr_count($html, $worksheet) === 1 &&
            substr_count($html, 'id="zenith-strategy-comparison"') === 1 &&
            substr_count($html, 'id="zenith-enquiry"') === 1 &&
            strpos($html, 'id="zenith-strategy-quick-links"') === false &&
            strpos($html, 'id="zenith-strategy-worksheet"') === false) {
            $html = str_replace($worksheet, '<p id="zenith-strategy-worksheet" style="scroll-margin-top:120px"><strong>Five-step property investment planning worksheet:</strong>', $html);
            $nav = '<nav id="zenith-strategy-quick-links" aria-label="Investment strategy quick links" style="display:flex;flex-wrap:wrap;gap:10px 22px;margin:14px 0 4px;line-height:1.5;font-size:15px;font-weight:600"><a href="#zenith-strategy-comparison" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Compare four investment approaches</a><a href="#zenith-strategy-worksheet" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Use the five-step worksheet</a><a href="#zenith-enquiry" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Discuss your investment plan</a></nav>';
            $html = str_replace($hero, $hero . $nav, $html);
        }
        return $html;
    });
}, -100003);
