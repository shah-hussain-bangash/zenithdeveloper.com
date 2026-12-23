<?php
/** Sanitized public implementation evidence; already active, do not install a duplicate. */
/** Phase 286: exact path and exact paragraph guards. No redirects, schema, tracking or form changes. */
add_action('template_redirect', static function () {
  if (is_admin() || is_feed() || wp_doing_ajax() || !is_page()) return;
  $path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
  $path = '/' . trim((string)$path, '/') . '/';
  if ($path === '//') $path = '/';
  $config = [
    '/' => ['title' => 'Zenith Developer Dubai | Zenith Group Residential Projects', 'desc' => 'Explore Dubai homes by Zenith Developer, part of Zenith Group: Zenith J1 in JVC, Armas and Manarina in Dubai South. Ask about availability and payment options.', 'old' => '<p>From the first design to life after handover, Zenith Group brings every stage of your home together. Discover our off-plan residences with flexible post-handover payment plans of 10 years.</p>', 'replacement' => '<p data-zenith-phase286="brand-intent">Zenith Developer brings together Zenith Group’s Dubai residential development expertise, from design and construction to support after handover. Explore <a href="/zenith-j1-2/" style="color:inherit;text-decoration:underline">Zenith J1 in JVC</a>, <a href="/zenith-armas/" style="color:inherit;text-decoration:underline">Armas</a> and <a href="/manarina/" style="color:inherit;text-decoration:underline">Manarina in Dubai South</a>. Compare the <a href="/residential-and-commercial-projects-in-dubai/" style="color:inherit;text-decoration:underline">project portfolio</a> and ask about current units and written payment terms.</p>'],
    '/blog/' => ['title' => 'Zenith Journal | Dubai Property Buying & Investment Guides', 'desc' => 'Read the Zenith Journal for Dubai property buying guides, off-plan investment questions, developer comparisons and development partnerships.', 'old' => '<p>Ideas, guidance and local insight for buying, investing and living in Dubai.</p>', 'replacement' => '<p data-zenith-phase286="journal-intent">The Zenith Journal publishes Dubai property buying guides, investment research and development insights. For Zenith Developer’s current residential project information, visit the <a href="/residential-and-commercial-projects-in-dubai/" style="color:inherit;text-decoration:underline">project portfolio</a>. For availability, floor plans or written payment terms, <a href="/contact/#zb-enquiry" style="color:inherit;text-decoration:underline">contact the Zenith sales team</a>.</p>'],
    '/residential-and-commercial-projects-in-dubai/' => ['old' => '<p>Explore further developments across Dubai. Speak with our team for the latest project details and release information.</p>', 'replacement' => '<p data-zenith-phase286="portfolio-intent">Explore further Zenith development references across Dubai. Confirm release status and availability with the team before relying on any project as a purchase option. For buying and investment research, read the <a href="/blog/" style="color:inherit;text-decoration:underline">Zenith Journal</a>. To discuss a specific project, <a href="/contact/#zb-enquiry" style="color:inherit;text-decoration:underline">share your preferred community, unit type and budget with Zenith</a>.</p>']
  ];
  if (!isset($config[$path])) return;
  $c = $config[$path];
  ob_start(static function ($html) use ($c) {
    if (substr_count($html, $c['old']) === 1 && strpos($html, 'data-zenith-phase286=') === false) {
      $html = str_replace($c['old'], $c['replacement'], $html);
    }
    if (!isset($c['title'], $c['desc'])) return $html;
    $end = stripos($html, '</head>');
    if ($end === false) return $html;
    $head = substr($html, 0, $end);
    $rest = substr($html, $end);
    $head = preg_replace_callback('~<title>[^<]*</title>~i', static function () use ($c) { return '<title>' . esc_html($c['title']) . '</title>'; }, $head, 1);
    $head = preg_replace_callback('~<meta\\b[^>]*>~i', static function ($m) use ($c) {
      $tag = $m[0];
      if (preg_match('~\\b(?:name|property)=["\\x27](?:description|og:description|twitter:description)["\\x27]~i', $tag)) $value = $c['desc'];
      elseif (preg_match('~\\b(?:name|property)=["\\x27](?:og:title|twitter:title)["\\x27]~i', $tag)) $value = $c['title'];
      else return $tag;
      return preg_replace_callback('~\\bcontent=(["\\x27]).*?\\1~is', static function () use ($value) { return 'content="' . esc_attr($value) . '"'; }, $tag, 1);
    }, $head);
    return $head . $rest;
  });
}, -100);
