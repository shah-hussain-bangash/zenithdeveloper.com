<?php
// Append this scoped callback to the existing Phase 286 snippet (omit the opening PHP tag in Code Snippets).
// Align journal card labels with the three current investment guide destinations.
add_action('template_redirect', static function () {
  if (is_admin() || is_feed() || is_preview() || wp_doing_ajax() || !is_page(2199)) return;
  ob_start(static function ($html) {
    $cards = [
      'dubai-real-estate-investment-opportunities' => ['Ultimate Dubai Real Estate Investment Opportunities Guide', 'Dubai Real Estate Investment Opportunities: Costs and Risks'],
      'dubai-property-investment-strategies' => ['Dubai Property Investment Strategies Used by Millionaires', 'Dubai Property Investment Strategies: 5-Step Plan and Yield'],
      'best-dubai-property-for-investors-uae' => ['Best Dubai property for investors UAE', 'Best Residential Property Investment in Dubai: Buyer Checklist'],
    ];
    foreach ($cards as $slug => $labels) {
      $url = 'https://zenithdeveloper.com/' . $slug . '/';
      $pattern = '~<a\b[^>]*href="' . preg_quote($url, '~') . '"[^>]*>(?:(?!</a>).)*</a>~s';
      if (preg_match_all($pattern, $html, $matches) !== 1) continue;
      $old = '<h3>' . esc_html($labels[0]) . '</h3>';
      $new = '<h3>' . esc_html($labels[1]) . '</h3>';
      if (substr_count($matches[0][0], $old) !== 1) continue;
      $updated = str_replace($old, $new, $matches[0][0]);
      $html = str_replace($matches[0][0], $updated, $html);
    }
    // Keep the three core guides discoverable before paginated cards.
    $browse = '<a class="zbj-browse" href="#zbj-library">';
    if (substr_count($html, $browse) === 1 && strpos($html, 'id="zenith-journal-investment-guides"') === false) {
      $quick = '<p id="zenith-journal-investment-guides" style="margin:12px 0;line-height:1.6">Start with <a href="/dubai-real-estate-investment-opportunities/" style="color:inherit;text-decoration:underline">Dubai investment opportunities</a>, the <a href="/best-dubai-property-for-investors-uae/" style="color:inherit;text-decoration:underline">residential buyer checklist</a> or the <a href="/dubai-property-investment-strategies/" style="color:inherit;text-decoration:underline">investment planning worksheet</a>.</p>';
      $html = str_replace($browse, $quick . $browse, $html);
    }
    return $html;
  });
}, -101);
