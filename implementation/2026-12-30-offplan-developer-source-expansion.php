<?php
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(8316)) { return; }
    ob_start(static function ($html) {

        // Broaden the existing non-ranked primary-source examples, without changing buying guidance.
        $examples_end = '</li></ul><p>These examples cover different products and budgets; compare like-for-like properties and verify the specific project through the DLD status enquiry linked below.';
        if (strpos($html, 'zenith-phase85-developer-examples') !== false &&
            strpos($html, 'data-zenith-offplan-source-expansion') === false &&
            substr_count($html, $examples_end) === 1) {
            $extra_examples = <<<'ZENITH_SOURCES'
<li data-zenith-offplan-source-expansion="emaar"><strong>Emaar:</strong> consult the developer's <a href="https://properties.emaar.com/wp-content/uploads/2024/09/GOLF_HILLSIDE_BROCHURE-FINAL.pdf#page=8" target="_blank" rel="noopener noreferrer">Golf Hillside brochure (PDF)</a> for published apartment layouts in Dubai Hills Estate. Confirm whether the specific unit is available, its registration and status, and the current written offer.</li><li data-zenith-offplan-source-expansion="meraas"><strong>Meraas:</strong> review <a href="https://meraas.com/en/the-edit-at-d3" target="_blank" rel="noopener noreferrer">The Edit at d3 official project page</a> in Dubai Design District, which provides floor plan and payment plan resources and construction updates. Request dated progress information and compare the quoted unit's specifications and payments.</li><li data-zenith-offplan-source-expansion="dubai-properties"><strong>Dubai Properties:</strong> review <a href="https://www.dp.ae/our-portfolio/all-projects/143/la-tilia/" target="_blank" rel="noopener noreferrer">La Tilia at Villanova</a> in Dubailand for published project and floor-plan information. Confirm the individual phase, unit availability, status, price and contractual payment milestones before comparing offers.</li>
ZENITH_SOURCES;
            $html = str_replace($examples_end, '</li>' . $extra_examples . substr($examples_end, 5), $html);
            $heading = '<h3>Dubai off-plan developer and project research examples</h3>';
            if (substr_count($html, $heading) === 1) {
                $html = str_replace($heading, '<h3>Six Dubai off-plan developer and project research examples</h3>', $html);
            }
            $old_description = 'Compare Dubai off-plan developers and project examples from Zenith, Sobha and Nakheel. Check DLD project status, delivery evidence, fees and payment plans.';
            $description_count = substr_count($html, $old_description);
            if ($description_count >= 1 && $description_count <= 12) {
                $html = str_replace($old_description, 'Compare six Dubai off-plan developer project examples, official sources, DLD status checks, delivery evidence, fees and payment plans.', $html);
            }
        }
        if (strpos($html, 'data-zenith-offplan-buyer-assistance') !== false) { return $html; }
        $anchor = '<p data-zenith-phase269="project-path">Start with the <a href="/residential-and-commercial-projects-in-dubai/">Zenith project portfolio</a> and compare it with other developers against these criteria. <a href="https://zenithdeveloper.com/contact/">Ask Zenith for current written project details</a>, including available unit types, itemised costs, construction milestones and the payment schedule. This is a buyer checklist, not an independent ranking or endorsement.</p>';
        if (substr_count($html, $anchor) !== 1) { return $html; }
        $section = <<<'ZENITH'
<section data-zenith-offplan-buyer-assistance="1" style="margin:1.5rem 0">
<h3>Who can help you buy an off-plan property in Dubai?</h3>
<p>Choose the route according to whether you have already shortlisted a developer or need to compare different projects. A sales representative or broker is not a substitute for independent review.</p>
<ul>
<li><strong>Developer-direct sales:</strong> suitable when you have identified a specific development. For Zenith's own projects, review the <a href="https://zenithdeveloper.com/zenith-off-plan-offer/">published off-plan homes and payment options</a> and ask for a dated unit-specific quotation. Contact other developers directly for their own project offers.</li>
<li><strong>Real estate broker:</strong> useful for comparing projects from multiple developers within the broker's scope. Search the Dubai Land Department's <a href="https://dubailand.gov.ae/en/eservices/licensed-real-estate-brokers/licensed-real-estate-brokers-list/" target="_blank" rel="noopener noreferrer">licensed real estate broker directory</a> by broker, office or registration number. Confirm current credentials, which parties the broker represents, project authorization, fees and commission arrangements in writing. Licensing alone does not prove a recommendation is impartial or a project is suitable.</li>
<li><strong>Independent adviser:</strong> engage a qualified legal adviser for contract, ownership and payment questions; use an appropriately qualified technical specialist for specifications, progress or condition concerns, and an independent financial adviser where relevant. Ask what each adviser will review and whether they have a commercial relationship with the seller.</li>
</ul>
<p>Whichever route you choose, record the project identifier, developer identity, proposed unit, total price, dated payment schedule and written fee disclosure. Check the project independently through DLD; compare upfront costs using the <a href="https://zenithdeveloper.com/dubai-property-purchase-cost-calculator/">purchase cost calculator</a> with quoted figures. Verify instructions before paying. No developer, sales route or licence guarantees completion, suitability or returns.</p>
</section>
ZENITH;
        return str_replace($anchor, $anchor . $section, $html);
    });
}, -100040);
