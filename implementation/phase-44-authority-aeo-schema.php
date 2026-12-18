<?php
// Phase 44: page-scoped answer content and existing Article schema correction.
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_page(9584) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $id = $widget->get_id();
    if ($id === 'f7d8137' && strpos(wp_strip_all_tags($content), 'Contact our experts to discover top') !== false) {
        return '<div class="zenith-phase44-answers"><h3>What evidence should I check before investing in Dubai property?</h3><p>Compare recent recorded transactions and rents for similar properties, including size, location and completion status. The <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">Dubai Land Department real estate data</a> is a starting point; compare it with property-specific costs and written terms.</p><h3>How can I compare rental income with property costs?</h3><p>Estimate annual rent, vacancy, service charges, maintenance, financing and other relevant costs. The official <a href="https://dubailand.gov.ae/en/eservices/rental-index-overview/rental-index/?lang=en" target="_blank" rel="noopener noreferrer">DLD rental index</a> can provide a reference for applicable rental comparisons; it is not a guarantee of income.</p><h3>How can I check an off-plan project\'s status?</h3><p>Use the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing/real-estate-project-status" target="_blank" rel="noopener noreferrer">DLD project status enquiry</a> to review available project details. Confirm the specific unit, payment schedule, expected completion and conditions in the written agreement before committing.</p><h3>Does a projected return guarantee my investment outcome?</h3><p>No. A projected return depends on assumptions about costs, timing, rental income, resale value and market conditions. Review conservative scenarios and ask for the written calculation and project risks.</p><p>Contact Zenith to discuss available project options and request current written terms. Review the evidence and seek independent advice where appropriate before making an investment decision.</p></div>';
    }
    if ($id === '713b48b' && strpos($content, 'Review recent comparable transactions') !== false && strpos($content, 'zenith-phase44-market-source') === false) {
        return $content . '<p class="zenith-phase44-market-source">For recorded sale comparisons, consult the <a href="https://dubailand.gov.ae/en/eservices/real-estate-transaction/" target="_blank" rel="noopener noreferrer">Dubai Land Department transaction service</a>. Compare like-for-like assets and confirm the dates and scope of the data.</p>';
    }
    return $content;
}, 150, 2);
add_action('elementor/frontend/widget/before_render', function ($widget) {
    if (is_admin() || !is_page(9584) || !is_object($widget) || !method_exists($widget, 'get_id') || !method_exists($widget, 'get_settings') || !method_exists($widget, 'set_settings')) return;
    $id = $widget->get_id();
    if ($id === 'eeb00a4' && trim((string) $widget->get_settings('title')) === 'Call-to-Action') {
        $widget->set_settings('title', 'Investor questions and next steps');
    }
    if ($id === 'a189493') {
        $items = $widget->get_settings('icon_list');
        if (!is_array($items)) return;
        foreach ($items as &$item) {
            if (isset($item['text']) && $item['text'] === 'Call-to-Action') $item['text'] = 'Investor questions and next steps';
        }
        unset($item);
        $widget->set_settings('icon_list', $items);
    }
}, 150);
add_filter('elementor/frontend/the_content', function ($content) {
    if (is_admin() || !is_page(9584)) return $content;
    $pairs = [
        '<h2 class="elementor-heading-title elementor-size-default">Call-to-Action</h2>' => '<h2 class="elementor-heading-title elementor-size-default">Investor questions and next steps</h2>',
        '<span class="elementor-icon-list-text">Call-to-Action</span>' => '<span class="elementor-icon-list-text">Investor questions and next steps</span>',
    ];
    foreach ($pairs as $old => $new) if (substr_count($content, $old) === 1) $content = str_replace($old, $new, $content);
    return $content;
}, 150);
add_filter('rank_math/json_ld', function ($data, $jsonld) {
    if (is_admin() || !is_page(9584) || !is_array($data)) return $data;
    $fix = function (&$entity) use (&$fix) {
        if (!is_array($entity)) return;
        if (isset($entity['@id']) && $entity['@id'] === 'https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/#article' && isset($entity['@type']) && in_array('BlogPosting', (array) $entity['@type'], true)) {
            $entity['headline'] = 'Dubai Property Investment: Opportunities, Costs and Risks';
            $entity['description'] = 'Compare Dubai real estate investment opportunities by property type, costs, risks and project terms before choosing where to invest.';
        } else {
            foreach ($entity as &$child) if (is_array($child)) $fix($child);
            unset($child);
        }
    };
    $fix($data);
    return $data;
}, 9999, 2);
