<?php
// Phase 36: specialist investment guide introductions and heading differentiation.
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(array(8350,8377))) return $content;
    $pages = array(
      8350 => array(
        '8b28ce4','Dubai Property Investment Strategies Used by Millionaires','Dubai Property Investment Strategies for Cash Flow and Growth',
        '677484c','<p><strong>Dubai Property Investment Strategies</strong> are widely recognized',
        'Dubai Property Investment Strategies – Complete Wealth Guide','How do you choose a property investment strategy in Dubai?',
        '<p><strong>Dubai property investment strategies</strong> differ according to the investor’s objective: rental cash flow, long-term capital growth, an off-plan purchase or participation in a development. Start with a defined holding period, available capital and an acceptable downside scenario; then compare the timing of payments, operating costs, expected income and exit restrictions.</p><p>For rental cash flow, examine comparable rent, vacancy, service charges, maintenance and management costs. For growth or off-plan strategies, examine comparable sales, delivery milestones, payment terms and resale conditions. Compare alternatives using conservative assumptions rather than advertised returns. Use the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> to compare asset types, and the <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">property investment risk guide</a> for due diligence.</p>'
      ),
      8377 => array(
        '51b7798','Millionaires Invest in Dubai Property Complete Guide','Dubai Luxury Property Investment for High-Net-Worth Buyers',
        '05cd4ab','<p>Dubai has become a leading destination for global investors and high-net-worth individuals.',
        'Millionaires Invest in Dubai Property – Global Wealth Strategy','What should high-net-worth buyers look for in Dubai property?',
        '<p><strong>Dubai luxury property investment</strong> requires a review of the specific property, developer and total acquisition and ownership costs. High-net-worth buyers should compare location, specifications, developer track record, current project documentation, service charges, payment terms, privacy and after-sales support.</p><p><strong>Which Dubai property companies specialise in high-net-worth clients?</strong> Look for developers or property advisers with documented premium projects, transparent written quotations, relevant expertise and clear after-sales arrangements. Request evidence rather than relying on generic rankings or projected gains. Compare different asset types in the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> and evaluate cash flow and exit objectives using the <a href="https://zenithdeveloper.com/dubai-property-investment-strategies/">property investment strategies guide</a>.</p>'
      )
    );
    $id = get_queried_object_id();
    if (!isset($pages[$id])) return $content;
    list($hw,$old_h1,$new_h1,$tw,$start,$old_h2,$new_h2,$body) = $pages[$id];
    $old = '<h1 class="elementor-heading-title elementor-size-default">'.esc_html($old_h1).'</h1>';
    $new = '<h1 class="elementor-heading-title elementor-size-default">'.esc_html($new_h1).'</h1>';
    if (substr_count($content,$old) === 1) $content = str_replace($old,$new,$content);
    $pattern = '/(<div\b[^>]*\belementor-element-'.preg_quote($tw,'/').'\b[^>]*>\s*<div\b[^>]*class="elementor-widget-container"[^>]*>\s*)(<p>(?:(?!<\/?div\b).)*?<\/p>\s*<p>(?:(?!<\/?div\b).)*?<\/p>)\s*(<\/div>)/s';
    if (preg_match_all($pattern,$content,$matches,PREG_SET_ORDER) !== 1) return $content;
    $original = $matches[0][2];
    if (strpos($original,$start) !== 0 || preg_match_all('/<p>/i',$original) !== 2 || preg_match('/<(a|form|button|img|script|iframe|div)\b/i',$original)) return $content;
    $candidate = preg_replace_callback($pattern,function($m)use($body){return $m[1].'<div class="zenith-phase36-specialist-answer">'.$body.'</div>'.$m[3];},$content,1);
    if (!is_string($candidate)) return $content;
    $old2 = '<h2 class="elementor-heading-title elementor-size-default">'.esc_html($old_h2).'</h2>';
    $new2 = '<h2 class="elementor-heading-title elementor-size-default">'.esc_html($new_h2).'</h2>';
    if (substr_count($candidate,$old2) === 1) {
      $candidate = str_replace($old2,$new2,$candidate);
      $old_toc = '<span class="elementor-icon-list-text">'.esc_html($old_h2).'</span>';
      $new_toc = '<span class="elementor-icon-list-text">'.esc_html($new_h2).'</span>';
      if (substr_count($candidate,$old_toc)===1) $candidate = str_replace($old_toc,$new_toc,$candidate);
    }
    return $candidate;
}, 120);
