<?php
/** Existing Phase 106 page-specific snippet. Replace existing snippet; do not install a duplicate. */
function zenith_phase106_residential_search($html) {
    if (strpos($html, 'id="zenith-residential-scope"') !== false) return $html;
    $section = '<div id="zenith-residential-scope"><p>Residential construction services in Dubai can cover planning, design coordination, procurement, structural works, mechanical and electrical coordination, fit-out, quality inspections and handover. The exact responsibilities depend on the building type, project agreement and appointed contractors.</p><p>When comparing an in-house developer team with separate contractors, ask for a written scope, programme, cost breakdown, exclusions and the named party responsible for each stage. An integrated team can simplify coordination, but does not guarantee cost, timing or quality outcomes.</p><ul><li><strong>Pre-construction:</strong> site information, drawings, feasibility and cost plan.</li><li><strong>Execution:</strong> procurement, structure, building services, finishes and inspection milestones.</li><li><strong>Handover:</strong> snagging, completion records, operating manuals and agreed defect responsibilities.</li></ul><p>Explore Zenith’s <a href="https://zenithdeveloper.com/inhouse-property-development-services-in-dubai/">in-house property development services</a> for the broader development workflow, or <a href="https://zenithdeveloper.com/contact/">contact the team</a> with your project location, building type and requested scope to discuss current service availability.</p></div>';
    $pattern = '~<p\b[^>]*>\s*<strong\b[^>]*>Full Inhouse Construction Services in Dubai</strong> offer a complete, streamlined approach.*?</p>\s*<p\b[^>]*>With inhouse construction teams, developers can closely monitor.*?</p>~s';
    $changed = preg_replace($pattern, $section, $html, 1, $count);
    if ($count !== 1 || !is_string($changed)) return $html;
    return str_replace(array('Full Inhouse Construction Services in Dubai Expert UAE', 'Full Inhouse Construction Services in Dubai for High-Quality Project Delivery', 'In-House Construction Services in Dubai | Zenith', 'Explore integrated construction services in Dubai, from design and planning to project execution, for residential and commercial developments.'), array('Residential and In-House Construction Services in Dubai', 'What do residential construction services include?', 'Residential Construction Services in Dubai | Zenith', 'Compare residential construction services in Dubai, contractor quotations, building scope and quality checks. Discuss your project requirements with Zenith.'), $changed);
}
add_action('template_redirect', function () {
    if (is_page(10528) && !is_feed() && !is_preview()) {
        ob_start('zenith_phase106_residential_search');
    }
}, -1000);
