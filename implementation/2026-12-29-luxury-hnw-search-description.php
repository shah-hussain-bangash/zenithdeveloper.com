<?php
// Match the luxury guide description to observed high-net-worth provider-comparison intent.
add_action('template_redirect', function () {
    if (!is_page(8377) || is_feed() || is_preview()) { return; }
    ob_start(function ($html) {
        $old = "Compare Dubai luxury homes, developer-direct purchases, ownership costs and payment plans. Use Zenith's buyer checklist to assess risks and project terms.";
        $new = 'Compare Dubai property developers, brokers and managers for high-net-worth buyers. Review luxury home costs, service scope and request a Zenith shortlist.';
        $end = strpos($html, '</head>');
        if ($end === false) { return $html; }
        $head = substr($html, 0, $end);
        $variants = array($old, str_replace("'", '&#039;', $old), str_replace("'", '&#39;', $old), str_replace("'", '&apos;', $old));
        $matches = 0;
        foreach ($variants as $variant) { $matches += substr_count($head, $variant); }
        if ($matches < 3) { return $html; }
        return str_replace($variants, $new, $head) . substr($html, $end);
    });
}, -2000);
