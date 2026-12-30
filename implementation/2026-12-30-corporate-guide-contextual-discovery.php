<?php

// 2026-12-30: replace generic homepage navigation with verified service/project destinations.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || wp_doing_ajax() || !is_page(11)) return;
    ob_start(static function ($html) {
        if (!is_string($html) || strpos($html, 'data-zenith-phase287="corporate-identity"') === false ||
            strpos($html, 'data-zenith-corporate-discovery') !== false) return $html;
        $generic = '<a class="zr-link" href="https://zenithdeveloper.com/">WWW.ZENITHDEVELOPER.COM ↗</a>';
        $routes = [
            ['From concept to completion, we create iconic destinations that shape the future of urban living.', '/residential-and-commercial-projects-in-dubai/', 'Explore residential and commercial projects'],
            ['The result is durable, high-quality developments completed on time and built to exceed client expectations.', '/full-inhouse-construction-services-in-dubai/', 'Review construction scope and contractor responsibilities'],
            ['We work seamlessly with project teams to ensure timely delivery, outstanding performance, and lasting results.', '/in-house-project-execution-dubai/', 'Review in-house and subcontracted work packages'],
            ['We transform visions into beautifully crafted spaces that inspire and elevate everyday living.', '/luxury-interior-design-services-dubai/', 'Explore interior design and fit-out scope'],
        ];
        $original = $html;
        foreach ($routes as $route) {
            $needle = '<p>' . $route[0] . '</p>' . $generic;
            if (substr_count($html, $needle) !== 1) return $original;
            $link = '<a class="zr-link" data-zenith-corporate-discovery="service" href="' . $route[1] . '">' . $route[2] . ' ↗</a>';
            $html = str_replace($needle, '<p>' . $route[0] . '</p>' . $link, $html);
        }
        $cards = [
            ['Zenith J1', 'Jumeirah Village Circle', '/zenith-j1-2/'],
            ['Armas By Zenith', 'Dubai South', '/zenith-armas/'],
        ];
        foreach ($cards as $card) {
            $needle = '<div class="zr-project-body"><h3>' . $card[0] . '</h3><p>' . $card[1] . '</p></div>';
            if (substr_count($html, $needle) !== 1) return $original;
            $replacement = '<div class="zr-project-body"><h3><a data-zenith-corporate-discovery="project" href="' . $card[2] . '" style="color:inherit;text-decoration:underline;text-underline-offset:3px">' . $card[0] . '</a></h3><p>' . $card[1] . '</p></div>';
            $html = str_replace($needle, $replacement, $html);
        }
        $reference = 'The contractor record is not a residential developer licence or project completion certificate; confirm the specific project’s registration and current terms before purchase.</p>';
        if (substr_count($html, $reference) !== 1) return $original;
        $html = str_replace($reference, $reference . '<p>Comparing property developers in Dubai? Use the <a data-zenith-corporate-discovery="comparison" href="/top-20-property-developers-in-dubai/" style="color:inherit;text-decoration:underline">developer comparison guide</a> to review named project references and compare evidence. This corporate profile is not an independent ranking.</p>', $html);
        return $html;
    });
}, -100001);
