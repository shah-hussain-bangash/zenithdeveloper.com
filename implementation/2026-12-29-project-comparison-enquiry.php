<?php
// Keep the project-comparison enquiry on the same page when its shared form exists.
add_action('template_redirect', function () {
    if (!is_page(9917) || is_feed() || is_preview()) { return; }
    ob_start(function ($html) {
        $old = '<a href="https://zenithdeveloper.com/contact/">request a project-specific comparison from Zenith</a>';
        $new = '<a href="#zenith-enquiry">request a project-specific comparison from Zenith</a>';
        if (substr_count($html, $old) !== 1 || substr_count($html, 'id="zenith-enquiry"') !== 1) {
            return $html;
        }
        return str_replace($old, $new, $html);
    });
}, -2000);
