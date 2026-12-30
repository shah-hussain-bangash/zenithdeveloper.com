<?php
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(8316)) { return; }
    ob_start(static function ($html) {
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
