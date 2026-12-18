<?php
// Phase 55: reversible, page-specific project comparison editorial cleanup.
add_filter('elementor/widget/render_content', function($content, $widget) {
    if (is_admin() || !is_page(9917) || !is_object($widget) || !method_exists($widget, 'get_id')) return $content;
    $blocks = array(
        'afa5a64' => array('Residential real estate forms a major portion', '<p>Compare residential units by usable space, layout, condition, accessibility and likely tenant needs. For an income-focused purchase, compare registered leases for similar unit types and sizes through <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">Dubai Land Department real estate data</a>. Estimate vacancy, service charges, management, maintenance and financing rather than treating advertised rent as net income.</p><p>For owner occupation, assess commute, amenities and affordability. The <a href="/best-dubai-property-for-investors-uae/">property buyer guide</a> provides a decision checklist. No residential property type guarantees rent or appreciation.</p>'),
        '27ec396' => array('Commercial real estate is another pillar', '<p>For an office or retail purchase, assess permitted use, fit-out obligations, lease duration, tenant quality, downtime between leases and recurring building costs. Compare actual lease evidence for similar spaces and consider how a vacant unit affects annual carrying costs.</p><p>Commercial and residential assets have different leasing and operating assumptions. Use the <a href="/dubai-real-estate-investment-opportunities/">Dubai property investment overview</a> to compare asset categories before selecting a project.</p>'),
        '69d3575' => array('Not all Top Investment Projects', '<p>Set a maximum total acquisition budget and a reserve for ongoing ownership costs, rather than comparing headline prices alone. Request written unit prices, payment milestones, fees, handover terms and any financing conditions. Test whether payments remain affordable if income falls or costs increase.</p><p>A lower advertised price or extended payment plan does not establish value or a higher return. Review the <a href="/safe-property-investment-in-dubai-uae/">property investment risk checklist</a> before committing.</p>'),
        'f5a43b2' => array('Top waterfront projects in Dubai are among', '<p>Compare actual unit orientation, access, privacy, maintenance needs, operating costs, recreational facilities and recorded comparable sales. Confirm whether a view or amenity is included in the specific unit and whether access or maintenance carries additional charges.</p><p>Waterfront positioning can affect lifestyle preferences, but a premium address is not evidence of future resale performance. Read the <a href="/millionaires-invest-in-dubai-property/">luxury property investment guide</a> for a premium-asset checklist.</p>'),
        'fd127d5' => array('Emerging neighborhoods are becoming', '<p>Compare current transport access, actual completed facilities, occupancy, construction activity and planned competing supply. Distinguish facilities already operating from proposals or future development announcements. Verify a project\'s recorded stage using the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing/real-estate-project-status/" target="_blank" rel="noopener noreferrer">DLD project status enquiry</a>.</p><p>Test the effect of a delayed handover or slower leasing on total costs. An emerging location does not guarantee a higher return.</p>'),
        '11634f7' => array('Mixed-use communities are a key trend', '<p>Compare the residential, office and retail components separately. Check access, parking, noise, operating hours, management arrangements and the allocation of shared costs. Assess whether each use serves the intended buyer or tenant and whether commercial vacancy could affect the wider community.</p><p>Different unit types require different assumptions. Use the <a href="/dubai-property-investment-strategies/">investment strategies guide</a> to distinguish income, holding and resale objectives.</p>'),
        'c5c421f' => array('Sustainable developments are gaining prominence', '<p>Request documented energy-efficiency specifications, warranty terms, maintenance responsibilities and evidence for any sustainability certification claimed. Compare estimated utility costs, component replacement expenses and recurring charges, taking account of differences in unit size and usage.</p><p>Environmental features can inform a lifecycle-cost comparison, but do not guarantee higher rents or resale values. Compare similar recorded sales and leases using <a href="https://dubailand.gov.ae/en/open-data/real-estate-data/" target="_blank" rel="noopener noreferrer">DLD real estate data</a> and evaluate each project on its written specifications.</p>'),
    );
    $id = $widget->get_id();
    if (isset($blocks[$id]) && strpos(wp_strip_all_tags($content), $blocks[$id][0]) !== false) return $blocks[$id][1];
    if ($id === '97c2460') {
        $old = '<span>Content updated <time datetime="2026-12-17T09:00:48+00:00">17 December 2026</time></span>';
        $new = '<span>Content updated <time datetime="2026-12-18">18 December 2026</time></span>';
        if (substr_count($content, $old) === 1) return str_replace($old, $new, $content);
    }
    return $content;
}, 200, 2);
add_filter('elementor/frontend/the_content', function($content) {
    if (is_admin() || !is_page(9917)) return $content;
    $pairs = array(
        'Residential Demand in Top Investment Projects in Dubai' => 'How should buyers compare apartments and villas?',
        'Commercial Growth in Top Investment Projects in Dubai' => 'How should investors assess commercial projects?',
        'Affordable Options in Top Investment Projects in Dubai' => 'How can buyers compare lower-budget projects?',
        'Waterfront Living in Top Investment Projects in Dubai' => 'What matters when comparing waterfront projects?',
        'Emerging Districts Featuring Top Investment Projects in Dubai' => 'How should buyers evaluate emerging districts?',
        'Mixed-Use Developments in Top Investment Projects in Dubai' => 'How should investors compare mixed-use developments?',
        'Green and Sustainable Top Investment Projects in Dubai' => 'How should buyers assess energy efficiency and lifecycle costs?',
    );
    foreach ($pairs as $old => $new) {
        $content = str_replace('<h2 class="elementor-heading-title elementor-size-default">'.$old.'</h2>', '<h2 class="elementor-heading-title elementor-size-default">'.$new.'</h2>', $content);
        $content = str_replace('<h2 class="elementor-heading-title elementor-size-default">'.$old.' </h2>', '<h2 class="elementor-heading-title elementor-size-default">'.$new.'</h2>', $content);
        $content = str_replace('<span class="elementor-icon-list-text">'.$old.'</span>', '<span class="elementor-icon-list-text">'.$new.'</span>', $content);
    }
    return $content;
}, 240);
add_filter('rank_math/json_ld', function($data, $jsonld) {
    if (is_admin() || !is_page(9917) || !is_array($data)) return $data;
    $fix = function (&$entity) use (&$fix) {
        if (!is_array($entity)) return;
        if (isset($entity['@id'], $entity['@type']) && $entity['@id'] === 'https://zenithdeveloper.com/top-investment-projects-in-dubai/#article' && in_array('BlogPosting', (array) $entity['@type'], true)) {
            $entity['dateModified'] = '2026-12-18';
        } else {
            foreach ($entity as &$child) if (is_array($child)) $fix($child);
            unset($child);
        }
    };
    $fix($data);
    return $data;
}, 10010, 2);
