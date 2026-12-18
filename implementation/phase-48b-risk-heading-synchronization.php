<?php
// Phase 48B – correct the observed trailing space in one heading.
add_filter('elementor/frontend/the_content', function($content) {
    if (is_admin() || !is_page(10814)) { return $content; }
    return str_replace('<h2 class="elementor-heading-title elementor-size-default">Strategies for Successful Safe Property Investment in Dubai </h2>', '<h2 class="elementor-heading-title elementor-size-default">Building a Risk Assessment Before Purchase</h2>', $content);
}, 230);
