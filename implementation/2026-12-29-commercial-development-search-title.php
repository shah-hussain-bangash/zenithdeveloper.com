<?php
// Page-specific title alignment with observed commercial development search intent.
add_action('template_redirect', function () {
    if (!is_page(9062) || is_feed() || is_preview()) { return; }
    ob_start(function ($html) {
        $old = 'Commercial Property Investment in Dubai | Developer Guide';
        $new = 'Dubai Commercial Real Estate Development and Investment';
        $end = strpos($html, '</head>');
        if ($end === false) { return $html; }
        $head = substr($html, 0, $end);
        if (substr_count($head, '<title>' . $old . '</title>') !== 1 || substr_count($head, $old) < 3) {
            return $html;
        }
        return str_replace($old, $new, $head) . substr($html, $end);
    });
}, -2000);
