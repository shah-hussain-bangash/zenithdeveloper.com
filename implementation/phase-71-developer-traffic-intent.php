<?php
// Phase 71: distinguish present-day developer research from the historical 2025 review.
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $id = $widget->get_id();
    if (is_page(1997) && $id === 'd1bbb08') {
        $old = 'sample size, scoring weights and survey dates are not documented here.</p>';
        $new = $old . '<p><strong>Looking for a current developer shortlist?</strong> Read the <a href="/top-20-property-developers-in-dubai/">2026 comparison of 20 Dubai property developers</a> for project examples, official source links and practical buyer checks. This 2025 report is retained for historical context.</p>';
        if (substr_count($content, $old) === 1) return str_replace($old, $new, $content);
    }
    if (!is_page(9228)) return $content;
    if ($id === '1e2a442') {
        $old = 'This guide brings together 20 developers with Dubai projects or communities shown on their official websites, and a practical question to ask about each.</p>';
        $new = 'This guide brings together 20 developers with Dubai projects or communities shown on their official websites, and a practical question to ask about each.</p><p><strong>Developer shortlist:</strong> Aldar, Binghatti, DAMAC, Danube, Deyaar, Dubai Properties, Emaar, Ellington, Expo City Dubai, Iman, Majid Al Futtaim, Meraas, Nakheel, Nshama, OMNIYAT, Select Group, Sobha Realty, Union Properties, Wasl and Zenith Developer. <a href="#developer-comparison">Compare the 20 developer profiles and project examples</a>. For off-plan purchasing, see the <a href="/best-off-plan-developers-in-dubai/">off-plan developer due-diligence guide</a>.</p>';
        if (substr_count($content, $old) === 1) return str_replace($old, $new, $content);
    }
    $promos = [
        'f6cf692' => ['Published projected return: 50% over approximately two years.', 'Request the project-specific investment proposal, funding, costs and risks.'],
        '6760024' => ['Zenith D1 and D3: entry from AED 500,000, with published projected returns of 50% over approximately two years.', 'Explore Zenith D1 and D3. Request current project-specific participation terms and assumptions.'],
        '8ad9f09' => ['Projected returns are not guaranteed. Project-specific terms apply.', 'Capital is at risk; returns, timing and participation terms depend on the project and written agreement.'],
    ];
    if (isset($promos[$id]) && substr_count($content, $promos[$id][0]) === 1) return str_replace($promos[$id][0], $promos[$id][1], $content);
    if ($id === '177fc6b') {
        $old = '<span>Content updated <time datetime="2026-12-17T09:13:27+00:00">17 December 2026</time></span>';
        $new = '<span>Content updated <time datetime="2026-12-18">18 December 2026</time></span>';
        if (substr_count($content, $old) === 1) return str_replace($old, $new, $content);
    }
    return $content;
}, 280, 2);
add_filter('rank_math/json_ld', function($data, $jsonld) {
    if (is_admin() || !is_page(9228) || !is_array($data)) return $data;
    $fix = function (&$entity) use (&$fix) {
        if (!is_array($entity)) return;
        if (isset($entity['@id'], $entity['@type']) && $entity['@id'] === 'https://zenithdeveloper.com/top-20-property-developers-in-dubai/#article' && in_array('BlogPosting', (array)$entity['@type'], true)) {
            $entity['description'] = 'Compare 20 Dubai property developers using official project information, delivery checks, registration, ownership costs and questions to ask before buying.';
            $entity['dateModified'] = '2026-12-18';
        } else {
            foreach ($entity as &$child) if (is_array($child)) $fix($child);
            unset($child);
        }
    };
    $fix($data);
    return $data;
}, 10020, 2);
