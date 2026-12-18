<?php
// Phase 38: targeted buyer-guide sections; retain page and previous improvements.
add_filter('the_content', function($content) {
  if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(10761)) return $content;
  $edits=array(
    array('80729c3',4,'<p>Luxury real estate in Dubai represents one of the fastest-growing investment segments.',
      'Luxury and Waterfront Property Investment Opportunities','How should buyers compare luxury and waterfront properties?',
      '<p>Compare luxury apartments, villas, branded residences and waterfront homes by usable floor area, actual specifications, location, privacy, maintenance obligations, service charges and comparable completed sales. Review the written details of included services and check whether management or furnishing obligations create additional costs.</p><p>Match the property to your own housing or investment objective. Premium branding and waterfront views are not evidence of future returns. For a more detailed checklist, see the <a href="https://zenithdeveloper.com/millionaires-invest-in-dubai-property/">luxury property investment guide</a> and <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">investment project comparison</a>.</p>'),
    array('dde8e8c',3,'<p>Dubai continues to expand with several new communities offering strong investment potential.',
      'Emerging Hotspots for Future Growth in Dubai Real Estate','How should buyers evaluate developing Dubai communities?',
      '<p>When shortlisting an emerging community, compare current transport access, existing services, completed housing, the expected delivery of nearby infrastructure and comparable transactions. Separate confirmed amenities from planned projects, and distinguish asking rents or sale prices from documented outcomes.</p><p>Test how the purchase would perform if occupancy, resale prices or delivery timing differ from expectations. An emerging location is not automatically better value. Use the <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">investment risk checklist</a> and <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> to compare alternatives.</p>'),
    array('e27869a',3,'<p>Foreign investors play a major role in the UAE property market,',
      'How Foreign Investors Can Successfully Buy Property in Dubai','What should international buyers verify before purchasing?',
      '<p>International buyers should establish which ownership arrangements apply to the specific property and their circumstances. Request verified unit or project information, confirmation of the seller or developer, a full written quotation and payment schedule, and an explanation of the required registration steps and documents.</p><p>Check financing eligibility, total acquisition and ongoing costs, applicable tax obligations and any residency conditions independently. Seek qualified advice where needed rather than assuming a purchase is automatically eligible for financing or residency. Review the <a href="https://zenithdeveloper.com/dubai-property-investment-strategies/">property investment strategies guide</a> to compare cash-flow and exit objectives.</p>')
  );
  foreach ($edits as $edit) {
    list($widget,$count,$start,$oldh,$newh,$body)=$edit;
    $pattern='/(<div\b[^>]*\belementor-element-'.preg_quote($widget,'/').'\b[^>]*>\s*<div\b[^>]*class="elementor-widget-container"[^>]*>\s*)(<p>(?:(?!<\/?div\b).)*?<\/p>(?:\s*<p>(?:(?!<\/?div\b).)*?<\/p>)*)\s*(<\/div>)/s';
    if (preg_match_all($pattern,$content,$m,PREG_SET_ORDER)!==1) continue;
    $original=$m[0][2];
    if (strpos($original,$start)!==0 || preg_match_all('/<p>/i',$original)!==$count || preg_match('/<(a|form|button|img|script|iframe|div)\b/i',$original)) continue;
    $candidate=preg_replace_callback($pattern,function($m)use($body){return $m[1].'<div class="zenith-phase38-buyer-answer">'.$body.'</div>'.$m[3];},$content,1);
    if (!is_string($candidate)) continue;
    $old='<h2 class="elementor-heading-title elementor-size-default">'.esc_html($oldh).'</h2>';
    $new='<h2 class="elementor-heading-title elementor-size-default">'.esc_html($newh).'</h2>';
    if (substr_count($candidate,$old)===1) {
      $candidate=str_replace($old,$new,$candidate);
      $oldtoc='<span class="elementor-icon-list-text">'.esc_html($oldh).'</span>';
      $newtoc='<span class="elementor-icon-list-text">'.esc_html($newh).'</span>';
      if(substr_count($candidate,$oldtoc)===1) $candidate=str_replace($oldtoc,$newtoc,$candidate);
    }
    $content=$candidate;
  }
  return $content;
},120);
