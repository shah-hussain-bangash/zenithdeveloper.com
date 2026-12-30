<?php
/** Existing page-scoped commercial snippet, amended. Replace existing snippet; do not install a duplicate. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(9062)) {
        return;
    }
    ob_start(static function ($html) {
        $oldTitle = 'Dubai Commercial Real Estate Development and Investment';
        $newTitle = 'Dubai Commercial Property Developers and Investment Guide';
        $oldDescription = 'Compare Dubai offices, retail, warehouses and mixed-use developments. Review four project examples, delivery stages and investor due diligence.';
        $newDescription = 'Compare commercial property developers in Dubai: offices, retail, warehouses and mixed-use projects. Check delivery evidence, costs and investor due diligence.';
        // Synchronize exact legacy metadata values across title, social and structured fields.
        foreach ([$oldTitle => $newTitle, $oldDescription => $newDescription] as $old => $new) {
            $count = substr_count($html, $old);
            if ($count >= 1 && $count <= 12) {
                $html = str_replace($old, $new, $html);
            }
        }
        $needle = 'Request written scope and terms before sharing confidential documents.</p>';
        if (strpos($html, 'zenith-phase81-b2b-enquiry') !== false && substr_count($html, $needle) === 1 && strpos($html, 'What should a corporate commercial development brief include?') === false) {
            $extra = '<p><strong>What should a corporate commercial development brief include?</strong> In addition to asset type and location, specify the intended occupier or business activity, approximate floor area, utility and access requirements, target handover date and any fit-out responsibilities. Ask prospective development partners to identify the proposed scope, exclusions, reporting milestones and handover acceptance criteria in writing. For a proposed build, review the <a href="/in-house-project-execution-dubai/" data-zenith-commercial-execution="2026-12-30">commercial project execution and design-build scope guide</a> to compare delivery models, inspection responsibilities, programme and change control before appointing a partner.</p><p>Separate a request for premises or an investment property from a development or construction proposal. <a href="#zenith-enquiry">Share your non-confidential commercial project brief with Zenith</a> to discuss potential fit; confirm actual capacity, scope and availability before relying on a proposal.</p>';
            $html = str_replace($needle, $needle . $extra, $html);
        }
        if (strpos($html, 'id="zenith-enquiry"') !== false) {
            $links = [
                '<a href="https://zenithdeveloper.com/contact/">Discuss your commercial project requirements with Zenith</a>' => '<a href="#zenith-enquiry">Discuss your commercial project requirements with Zenith</a>',
                '<a href="https://zenithdeveloper.com/contact/">Request project-specific information from Zenith</a>' => '<a href="#zenith-enquiry">Request project-specific information from Zenith</a>',
            ];
            foreach ($links as $old => $new) {
                if (substr_count($html, $old) === 1) {
                    $html = str_replace($old, $new, $html);
                }
            }
        }
        return $html;
    });
}, -100001);
