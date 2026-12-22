<?php
// Phase 201: canonical targets in generated page-menu HTML.
// Exact href replacement only; do not modify stored URLs, slugs or redirects.
$zenith_phase201_menu_links = static function ($html) {
    if (is_admin() || !is_string($html)) {
        return $html;
    }
    $routes = [
        'https://zenithdeveloper.com/main/' => 'https://zenithdeveloper.com/',
        'https://zenithdeveloper.com/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations/' =>
            'https://zenithdeveloper.com/2024/03/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations-2/',
    ];
    foreach ($routes as $old => $new) {
        foreach (['"', "'"] as $quote) {
            $html = str_replace('href=' . $quote . $old . $quote, 'href=' . $quote . $new . $quote, $html);
        }
    }
    return $html;
};
add_filter('wp_list_pages', $zenith_phase201_menu_links, 20, 1);
add_filter('wp_page_menu', $zenith_phase201_menu_links, 20, 1);
