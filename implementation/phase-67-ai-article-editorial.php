<?php
// Phase 67: scoped editorial and metadata correction for retained AI article.
add_filter('rank_math/frontend/title', function($title) {
    return is_page(2798) ? 'AI, Jobs and Economic Change in the UAE | Zenith Developer' : $title;
}, 260);
add_filter('rank_math/frontend/description', function($description) {
    return is_page(2798) ? 'Explore how AI may reshape jobs, business workflows and property development in the UAE, with practical examples, human oversight and skills development.' : $description;
}, 260);
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_page(2798) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $id = $widget->get_id();
    $paragraphs = array(
        '5936876' => array('From concerns about AI replacing people', 'Artificial intelligence can help people complete some tasks faster, analyze information and organize repetitive work. Its effect on jobs and economies depends on how organizations adopt it, which tasks are affected and what training and safeguards they provide. This article revisits the themes of our four-part AI discussion, with practical considerations for businesses and property development in the UAE.'),
        '6de9281' => array('Initially we took a closer look', 'AI can support document classification, scheduling, drafting and data analysis, but its outputs can be incomplete or incorrect. An occupation is made up of multiple tasks: some may be automated while others still require professional judgment, collaboration and accountability. Avoid assuming a specific share of workers will lose their jobs; outcomes vary by industry, location and implementation.'),
        'a5fdf08' => array('Then we shifted our focus', 'Different economies may approach AI adoption differently. Infrastructure, workforce skills, regulation, data quality and the cost of implementation all influence business decisions. Compare specific use cases rather than attributing national employment changes to AI alone. For example, a development team might use software to organize tender documents or flag inconsistencies, while qualified staff review every important decision.'),
        '56e82f6' => array('If we talk about the UAE', 'For UAE property businesses, potential AI applications include organizing project documents, assisting with customer enquiries, summarizing maintenance reports and comparing project assumptions. These are examples, not claims about any specific company system. Protect confidential information, check outputs against authoritative documents and assign a responsible person to approve decisions. For related context, see <a href="https://zenithdeveloper.com/full-inhouse-construction-services-in-dubai/">in-house construction services</a>.'),
        '6e859b1' => array('As we concluded our 4 episodes', 'Start with a bounded task, select a measurable baseline such as review time or error rate, test on representative examples and compare the results with a manual process. Train staff to verify outputs and escalate uncertain cases. In property transactions, do not rely on generated advice instead of current official records, written contracts or qualified professional review. See the <a href="https://zenithdeveloper.com/2024/03/how-can-we-ensure-that-an-off-plan-project-meets-the-clients-expectations-2/">off-plan buyer due diligence guide</a> for related checks.'),
    );
    if (isset($paragraphs[$id])) {
        $pair = $paragraphs[$id];
        if (strpos(trim(wp_strip_all_tags($content)), $pair[0]) !== 0) return $content;
        return preg_replace_callback('~<p\\b[^>]*>.*?</p>~is', function() use ($pair) { return '<p>' . $pair[1] . '</p>'; }, $content, 1);
    }
    return $content;
}, 260, 2);
