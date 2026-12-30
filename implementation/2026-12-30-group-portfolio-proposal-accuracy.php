<?php
add_action('template_redirect', function () {
    if (is_admin() || !is_page(9149)) return;
    ob_start(function ($html) {
        $old_heading = '<h2 class="elementor-heading-title elementor-size-default">INTRODUCTION</h2>';
        $old_para = 'With over 20 years of experience in Dubai and a network of 15+ specialized companies, Zenith Group delivers fully integrated property development solutions, covering development, design, construction, and comprehensive post-handover services.';
        $old_desc = 'With over 20 years of experience in Dubai and a network of 15+ specialized companies, Zenith Group delivers fully integrated property development solutions,';
        if (substr_count($html, $old_heading) !== 2 || substr_count($html, $old_para) !== 2 || strpos($html, 'ZENITH - Zenith Developer') === false) return $html;
        $html = str_replace($old_heading, '<h1 class="elementor-heading-title elementor-size-default">Zenith Group: Development and Project Portfolio</h1>', $html);
        $html = str_replace($old_para, 'Explore the Zenith Group portfolio in Dubai, including property development, design, construction, interior works and post-handover services. View the <a href="https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/" style="color:inherit;text-decoration:underline;">Zenith project collection</a> for project-specific resources, or <a href="https://zenithdeveloper.com/contact/" style="color:inherit;text-decoration:underline;">contact Zenith</a> to discuss the scope of a proposed service or development.', $html);
        $html = str_replace('ZENITH - Zenith Developer', 'Zenith Group Portfolio | Development, Construction &amp; Interiors', $html);
        $html = str_replace($old_desc, 'Explore the Zenith Group portfolio in Dubai: developments, construction, interior works, project resources and service enquiries.', $html);

        // 2026-12-30: distinguish portfolio/proposal examples from verified contractual terms.
        $replacements = [
            'offerings go beyond those of typical Dubai developers, who mainly focus on off-plan property sales. Our offering include the following:' =>
                'development, partnership and property service models include the following. The figures and payment examples below are previously published proposal information, not confirmed current offers. Request dated project-specific terms, cost details, payment instructions and independent review before committing. <a href="/real-estate-development-partnerships/">Compare property development funding models</a> or <a href="/zenith-off-plan-offer/">review Zenith off-plan home options</a>.',
            'progressing step by step to maximize mutual benefits and ensure the successful completion of the projects.' =>
                'with responsibilities, milestones, costs and risks to be defined in the written agreement. Completion and investment performance are not guaranteed.',
            'Strengthens <b>project delivery</b> and minimizes <b>development risks</b>' =>
                'Defines <b>project delivery responsibilities</b> and the process for managing <b>development risks</b>',
            'Secure deposit <b>protection</b>' =>
                'Verify the applicable deposit terms, payment instructions and refund conditions',
            'High <b>ROI </b>from sales or rental income' =>
                'Review documented sales or rental assumptions, costs and downside scenarios; returns are not guaranteed',
            'Optional buyback guarantee <b>(20%)</b>' =>
                'Ask whether any buyback option is available and verify the counterparty, eligibility, amount and written conditions',
            'This offer invites investors to participate as pooled partners alongside a qualified developer, providing access to high-ROI property development investment opportunities in Dubai.' =>
                'This previously published proposal describes pooled participation in property development in Dubai. Review the project-specific contribution schedule, rights, costs, risks and exit terms before considering participation.',
            'Investors can establish their own development entity with <b>100% ownership</b>, maintaining full control while participating in the development process.' =>
                'A self-funded development structure may be considered; confirm entity ownership, control rights, approvals and obligations in the project-specific written agreement with qualified advisers.',
            'Investment Offer Price: ' => 'Previously published example prices: ',
            'For park views and higher floors, the unit price will be increased. Developer sales price not less than 1500 AED/FT²' =>
                'Price may vary by view, floor and unit. The previously published developer sales assumption of AED 1,500 per sq. ft. is not a guaranteed resale price; request updated written terms and comparable evidence.',
            'Investment Payment Plan:' => 'Previously published payment example:',
            '✔ Funds secured in an escrow account' =>
                '✔ Verify the specific project payment and escrow arrangements before transferring funds',
            'These investors benefit from engaging a branded and reputable developer, ensuring maximum credibility and optimized returns on investment.' =>
                'Investors can request a written service scope, fee quotation and delivery responsibilities; project results and returns remain uncertain.',
            'Re-engage existing investors with new, high-return investment offers.' =>
                'Share current project-specific investment information, including terms, assumptions, and risks, with interested investors.',
        ];
        foreach ($replacements as $old => $new) {
            // Both original responsive variants must match before changing shared copy.
            if (substr_count($html, $old) === 2) {
                $html = str_replace($old, $new, $html);
            }
        }
        return $html;
    });
}, 999);