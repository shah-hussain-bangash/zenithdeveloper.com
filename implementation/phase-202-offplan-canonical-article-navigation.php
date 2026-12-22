<?php
// Phase 202: scoped article-navigation repair on the retained off-plan guide.
// Do not modify database permalinks, redirect rules, canonical tags or noindex settings.
add_filter('post_link', static function ($url, $post) {
    if (is_admin() || !is_single(3302)) {
        return $url;
    }
    $routes = [
        'https://zenithdeveloper.com/2024/03/understanding-the-ai-revolution-impacting-jobs-and-economies-2/' =>
            'https://zenithdeveloper.com/understanding-the-ai-revolution-impacting-jobs-and-economies/',
        'https://zenithdeveloper.com/2024/03/how-does-zenith-add-value-to-the-property/' =>
            'https://zenithdeveloper.com/how-does-zenith-add-value-to-the-property/',
    ];
    return $routes[$url] ?? $url;
}, 20, 2);

add_filter('next_post_link', static function ($html) {
    if (is_admin() || !is_single(3302) || !is_string($html)) {
        return $html;
    }
    $retired = 'https://zenithdeveloper.com/2024/04/the-impact-of-crypto-on-dubais-rental-market/';
    foreach (['"', "'"] as $quote) {
        if (strpos($html, 'href=' . $quote . $retired . $quote) !== false) {
            return '';
        }
    }
    return $html;
}, 20, 1);
