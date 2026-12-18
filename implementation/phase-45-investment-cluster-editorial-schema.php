<?php
// Phase 45: only seven explicitly reviewed investment pages.
function zenith_phase45_pages() {
    return [
        9584 => ['https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/#article', 'Dubai Property Investment: Opportunities, Costs and Risks', 'Compare Dubai real estate investment opportunities by property type, costs, risks and project terms before choosing where to invest.', '480721d', '2026-12-17T12:41:00+00:00', '17 December 2026'],
        8350 => ['https://zenithdeveloper.com/dubai-property-investment-strategies/#article', 'Dubai Property Investment Strategies for Cash Flow and Growth', 'Compare Dubai property investment strategies for rental cash flow, long-term growth and off-plan investment. Plan your costs, risks and exit.', '59e08c3', '2026-12-17T12:49:25+00:00', '17 December 2026'],
        8377 => ['https://zenithdeveloper.com/millionaires-invest-in-dubai-property/#article', 'Dubai Luxury Property Investment for High-Net-Worth Buyers', 'Compare Dubai luxury property investment options and what to ask developers serving high-net-worth buyers: locations, project terms and risks.', '97de2d0', '2026-12-17T12:53:40+00:00', '17 December 2026'],
        10814 => ['https://zenithdeveloper.com/safe-property-investment-in-dubai-uae/#article', 'Property Investment Risks in Dubai: Due Diligence and Safety Checklist', 'Learn how to assess property investment risks in Dubai, verify developers and projects, compare financing and ownership costs, and plan your exit.', '5e439dc', '2026-12-17T09:32:52+00:00', '17 December 2026'],
        9917 => ['https://zenithdeveloper.com/top-investment-projects-in-dubai/#article', 'Investment Projects in Dubai: How to Compare', 'Explore investment projects in Dubai by location and property type, including Zenith’s developments. Request current project details and payment terms.', '', '', ''],
        9981 => ['https://zenithdeveloper.com/property-investment-partnership-in-dubai/#article', 'Property Investment Partnerships in Dubai: Structures, Terms and Risks', 'Compare property investment partnership in Dubai: capital contributions, governance, costs, profit distribution, project risks and exit terms.', 'aa4a088', '2026-12-18T05:05:13+00:00', '18 December 2026'],
        10761 => ['https://zenithdeveloper.com/best-dubai-property-for-investors-uae/#article', 'How to Choose the Best Property Investment in Dubai', 'Find the best property investment in Dubai for your goals. Compare ready and off-plan homes, areas, ownership costs and risks with a buying checklist.', 'f8ff81c', '2026-12-17T12:46:17+00:00', '17 December 2026'],
    ];
}
function zenith_phase45_date_markup($content, $page) {
    if (!$page[3] || !$page[4]) return $content;
    $old = '<span>Content updated <time datetime="' . $page[4] . '">' . $page[5] . '</time></span>';
    $new = '<span>Content updated <time datetime="2026-12-18">18 December 2026</time></span>';
    if (substr_count($content, $old) === 1) return str_replace($old, $new, $content);
    return $content;
}
add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (is_admin() || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $id = get_queried_object_id();
    $pages = zenith_phase45_pages();
    if (!isset($pages[$id]) || !is_page($id)) return $content;
    $map = [
        8350 => ['7b87874', 'Strong returns are achieved through', '<p>For an income-focused strategy, compare the likely rent with the total acquisition and annual holding costs. Include vacancy, service charges, maintenance and any financing costs; a high advertised gross yield is not a guarantee of net cash flow.</p><p>Use the <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">DLD real estate data</a> to review comparable recorded rents and sales, and test lower-rent and higher-cost scenarios before shortlisting a property.</p>'],
        8377 => ['bbf5648', 'One major advantage is', '<p>Compare the total purchase and ownership costs of a premium property, including transaction fees, service charges, maintenance and any applicable financing costs. Tax treatment depends on individual circumstances and ownership structure; seek qualified independent advice rather than assuming an advertised tax advantage.</p><p>Compare recent recorded sales of similar luxury properties through the <a href="https://dubailand.gov.ae/en/eservices/real-estate-transaction/" target="_blank" rel="noopener noreferrer">DLD transaction service</a>. A premium address does not guarantee capital appreciation or rental income.</p>'],
        10814 => ['8c1cb22', 'Location plays a critical role', '<p>When evaluating location risk, compare relevant recent transactions, rent evidence, building condition, service costs, transport access and expected supply. Neighborhood reputation by itself does not establish a property\'s return or safety.</p><p>Use <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">DLD real estate data</a> and the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing/real-estate-project-status" target="_blank" rel="noopener noreferrer">DLD project status enquiry</a> as starting points. Check the specific property and written terms and seek independent advice where appropriate.</p>'],
        9981 => ['ea4878b', 'Understanding how', '<p>A development partnership should identify the project, parties, contributions, ownership interests, approvals, decision rights, cost allocation, profit distribution, treatment of losses and exit terms. Shared ownership or a signed agreement does not eliminate project, liquidity or counterparty risk.</p><p>Review the written agreement with qualified independent advisers, and where applicable check available project information through the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing/real-estate-project-status" target="_blank" rel="noopener noreferrer">DLD project status enquiry</a>. Official project records do not establish the commercial merits or expected return of a partnership.</p>'],
    ];
    if (isset($map[$id]) && $widget->get_id() === $map[$id][0] && strpos(wp_strip_all_tags($content), $map[$id][1]) !== false) return $map[$id][2];
    if ($widget->get_id() === $pages[$id][3]) return zenith_phase45_date_markup($content, $pages[$id]);
    return $content;
}, 160, 2);
add_filter('elementor/frontend/the_content', function ($content) {
    if (is_admin()) return $content;
    $id = get_queried_object_id();
    $pages = zenith_phase45_pages();
    if (!isset($pages[$id]) || !is_page($id)) return $content;
    return zenith_phase45_date_markup($content, $pages[$id]);
}, 160);
add_filter('rank_math/json_ld', function ($data, $jsonld) {
    if (is_admin() || !is_array($data)) return $data;
    $id = get_queried_object_id();
    $pages = zenith_phase45_pages();
    if (!isset($pages[$id]) || !is_page($id)) return $data;
    $page = $pages[$id];
    $fix = function (&$entity) use (&$fix, $page) {
        if (!is_array($entity)) return;
        if (isset($entity['@id'], $entity['@type']) && $entity['@id'] === $page[0] && in_array('BlogPosting', (array) $entity['@type'], true)) {
            $entity['headline'] = $page[1];
            $entity['description'] = $page[2];
            if ($page[3]) $entity['dateModified'] = '2026-12-18';
        } else {
            foreach ($entity as &$child) if (is_array($child)) $fix($child);
            unset($child);
        }
    };
    $fix($data);
    return $data;
}, 10000, 2);
