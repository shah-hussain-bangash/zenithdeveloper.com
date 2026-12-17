<?php
// Phase 37: targeted risk, project comparison and partnership guide content.
add_filter('the_content', function ($content) {
  if (is_admin() || is_feed() || !is_main_query() || !in_the_loop() || !is_page(array(10814,9917,9981))) return $content;
  $id = get_queried_object_id();
  $h1s = array(
    10814=>array('Safe Property Investment in Dubai UAE | Secure &amp; High ROI Real Estate Opportunities','Property Investment Risks in Dubai: Due Diligence and Safety Checklist'),
    9981=>array('Property Investment Partnership in Dubai: High ROI Opportunities','Property Investment Partnerships in Dubai: Structures, Terms and Risks')
  );
  if (isset($h1s[$id])) {
    list($old,$new)=$h1s[$id];
    $from='<h1 class="elementor-heading-title elementor-size-default">'.$old.'</h1>';
    $to='<h1 class="elementor-heading-title elementor-size-default">'.esc_html($new).'</h1>';
    if (substr_count($content,$from)===1) $content=str_replace($from,$to,$content);
  }
  $edits=array(
    array(10814,'9833a41',4,'<p>Dubai has become one of the most attractive destinations','Why Dubai is a Global Leader for Safe Property Investment in Dubai UAE','How can investors assess property investment risks in Dubai?',
      '<p>No property investment is risk-free. Assess the specific property, developer, financing, purchase terms and exit plan before committing capital. For an off-plan unit, request current project documentation, construction milestones, the agreed payment schedule and written remedies for delay. For a completed unit, review title documentation, condition, building charges and rental comparables.</p><p>Compare the full cost of ownership, including transaction expenses, financing, vacancy, maintenance and service charges. Review the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> to compare asset types, then consult the <a href="https://zenithdeveloper.com/dubai-property-investment-strategies/">investment strategies guide</a> to match the purchase to your objective.</p>'),
    array(10814,'d09c7cf',4,'<p>One of the strongest advantages','Key Benefits of Safe Property Investment in Dubai UAE','What should a property investor verify before committing?',
      '<p>Request a written quotation and payment schedule, verify the identity and track record of the developer or seller, compare registered transaction evidence, and confirm the documents relevant to the unit or project. Obtain independent advice on ownership, tax, financing and eligibility questions that apply to your circumstances; advertised yields and residency benefits are not guarantees.</p><p>Stress-test vacancy, higher operating expenses, delays and a lower resale price. Decide whether you can meet payment obligations under each scenario. Use the <a href="https://zenithdeveloper.com/top-investment-projects-in-dubai/">investment project comparison guide</a> to evaluate shortlisted options.</p>'),
    array(9917,'23902ac',3,'<p><strong>Top Investment Projects in Dubai</strong> include world-class','Luxury Opportunities in Top Investment Projects in Dubai','How should buyers compare luxury investment projects?',
      '<p>Compare luxury projects by location, usable floor area, actual finishes, amenities, maintenance obligations, service charges and comparable sales or rental evidence. A premium specification or waterfront location does not establish future appreciation. Confirm the current unit availability, included features and full purchase price.</p><p>For a high-net-worth buyer checklist, see the <a href="https://zenithdeveloper.com/millionaires-invest-in-dubai-property/">luxury property investment guide</a>. For a broader comparison of residential, commercial and off-plan options, use the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a>.</p>'),
    array(9917,'0318579',2,'<p>Off-plan properties remain a core component','','',
      '<p>Compare off-plan and completed investment projects using the complete payment schedule, current written price, unit specifications, construction or handover milestones, recurring ownership costs and conditions for resale. Where a payment plan is advertised, confirm that it applies to the specific unit and review the contractual terms before relying on it.</p><p>Do not assume a launch discount guarantees value or that tenants will be available immediately at handover. Review the <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">property investment risk checklist</a> and request supporting evidence for any projected income or appreciation.</p>'),
    array(9981,'b0409e2',1,'<p>Dubai has become a leading destination for global investors','Why Property Investment Partnership in Dubai Is a Global Investment Trend','What is a property investment partnership in Dubai?',
      '<p>A property investment partnership can involve parties contributing capital, land, development expertise or other agreed resources to a specific project. The commercial arrangement should clearly identify the project, each contribution, ownership interests, decision rights, expenses, distribution rules and exit conditions. It is distinct from buying an individual completed or off-plan unit.</p><p>Compare structures using the <a href="https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> and obtain project-specific written terms and independent professional advice before making a commitment.</p>'),
    array(9981,'a841f23',1,'<p>One of the key advantages','Benefits of Property Investment Partnership in Dubai','What terms and risks should development partners compare?',
      '<p>Review the agreed project budget, land or asset contribution, financing obligations, management responsibilities, approval rights, project accounts, distributions, treatment of losses and additional funding requirements. Clarify what happens if costs rise, construction is delayed, sales are slower than expected or a partner wants to exit.</p><p>Shared capital does not automatically reduce risk or guarantee returns. Compare proposed arrangements using the <a href="https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/">property investment risk guide</a> and request a clear written agreement before committing funds.</p>')
  );
  foreach($edits as $e) {
    list($page,$widget,$count,$start,$oldh,$newh,$body)=$e;
    if ($page!==$id) continue;
    $pattern='/(<div\b[^>]*\belementor-element-'.preg_quote($widget,'/').'\b[^>]*>\s*<div\b[^>]*class="elementor-widget-container"[^>]*>\s*)(<p>(?:(?!<\/?div\b).)*?<\/p>(?:\s*<p>(?:(?!<\/?div\b).)*?<\/p>)*)\s*(<\/div>)/s';
    if (preg_match_all($pattern,$content,$m,PREG_SET_ORDER)!==1) continue;
    $original=$m[0][2];
    if (strpos($original,$start)!==0 || preg_match_all('/<p>/i',$original)!==$count || preg_match('/<(a|form|button|img|script|iframe|div)\b/i',$original)) continue;
    $candidate=preg_replace_callback($pattern,function($m)use($body){return $m[1].'<div class="zenith-phase37-specialist-answer">'.$body.'</div>'.$m[3];},$content,1);
    if (!is_string($candidate)) continue;
    if ($oldh!=='') {
      $old='<h2 class="elementor-heading-title elementor-size-default">'.esc_html($oldh).'</h2>';
      $new='<h2 class="elementor-heading-title elementor-size-default">'.esc_html($newh).'</h2>';
      if(substr_count($candidate,$old)===1) {
        $candidate=str_replace($old,$new,$candidate);
        $oldtoc='<span class="elementor-icon-list-text">'.esc_html($oldh).'</span>';
        $newtoc='<span class="elementor-icon-list-text">'.esc_html($newh).'</span>';
        if(substr_count($candidate,$oldtoc)===1) $candidate=str_replace($oldtoc,$newtoc,$candidate);
      }
    }
    $content=$candidate;
  }
  return $content;
}, 120);
