<?php
// Phase 70: align the existing off-plan guide Article with its visible revision.
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_page(8316) || !is_object($widget) || !method_exists($widget, 'get_id') || $widget->get_id() !== '2920935') return $content;
    $old = '<span>Content updated <time datetime="2026-12-17T09:22:42+00:00">17 December 2026</time></span>';
    $new = '<span>Content updated <time datetime="2026-12-18">18 December 2026</time></span>';
    if (substr_count($content, $old) === 1) return str_replace($old, $new, $content);
    return $content;
}, 270, 2);
add_filter('elementor/frontend/the_content', function($content) {
    if (is_admin() || !is_page(8316)) return $content;
    $old = '<span>Content updated <time datetime="2026-12-17T09:22:42+00:00">17 December 2026</time></span>';
    $new = '<span>Content updated <time datetime="2026-12-18">18 December 2026</time></span>';
    if (substr_count($content, $old) === 1) return str_replace($old, $new, $content);
    return $content;
}, 270);
add_filter('rank_math/json_ld', function($data, $jsonld) {
    if (is_admin() || !is_page(8316) || !is_array($data)) return $data;
    $fix = function (&$entity) use (&$fix) {
        if (!is_array($entity)) return;
        if (isset($entity['@id'], $entity['@type']) && $entity['@id'] === 'https://zenithdeveloper.com/best-off-plan-developers-in-dubai/#article' && in_array('BlogPosting', (array) $entity['@type'], true)) {
            $entity['description'] = 'Learn how to compare off-plan developers in Dubai, assess project registration, locations, payment terms and delivery records before choosing a property.';
            $entity['dateModified'] = '2026-12-18';
        } else {
            foreach ($entity as &$child) if (is_array($child)) $fix($child);
            unset($child);
        }
    };
    $fix($data);
    return $data;
}, 10010, 2);
