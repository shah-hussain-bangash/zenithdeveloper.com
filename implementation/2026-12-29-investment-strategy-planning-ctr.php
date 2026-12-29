<?php
/** Page-scoped strategy metadata, educational calculation and enquiry copy. WordPress snippet export. */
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
        return $html;
    });
}, -100003);
