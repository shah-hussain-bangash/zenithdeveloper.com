<?php
/** Sanitized implementation evidence; already deployed. Do not install a duplicate. */
/** Phase 287: align existing Rank Math entity IDs; distinguish group and developer. */
add_filter('rank_math/json_ld', static function ($data) {
    if (!is_array($data) || is_admin()) return $data;
    $developer_id = 'https://zenithdeveloper.com/#organization';
    $group_id = 'https://zenithdeveloper.com/zenith/#group';
    $path = '/' . trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') . '/';
    if ($path === '//') $path = '/';
    $nodes = &$data;
    if (isset($data['@graph']) && is_array($data['@graph'])) $nodes = &$data['@graph'];
    $has_developer = false;
    $has_group = false;
    $has_page = false;
    foreach ($nodes as &$node) {
        if (!is_array($node)) continue;
        $id = $node['@id'] ?? '';
        if ($id === $developer_id) {
            $has_developer = true;
            $node['alternateName'] = 'Zenith Developers';
            $node['description'] = 'Zenith Developer is the residential property development brand within Dubai’s Zenith Group, with project information and enquiries for Dubai homes.';
            $node['memberOf'] = ['@id' => $group_id];
            if (isset($node['sameAs']) && is_array($node['sameAs'])) {
                $node['sameAs'] = array_values(array_filter($node['sameAs'], static function ($url) {
                    return !is_string($url) || !in_array(rtrim($url, '/'), ['https://www.facebook.com/zenithgroupuae','https://www.linkedin.com/company/zenith.group'], true);
                }));
            }
        }
        if ($id === $group_id) $has_group = true;
        if ($id === 'https://zenithdeveloper.com/#website') {
            $node['alternateName'] = 'Zenith Developers';
        }
        if ($id === 'https://zenithdeveloper.com/#webpage' && $path === '/') {
            $node['name'] = 'Zenith Developer Dubai | Zenith Group Residential Projects';
            $node['description'] = 'Explore Dubai homes by Zenith Developer, part of Zenith Group: Zenith J1 in JVC, Armas and Manarina in Dubai South. Ask about availability and payment options.';
            $node['about'] = ['@id' => $developer_id];
        }
        if ($id === 'https://zenithdeveloper.com/best-real-estate-developer-in-dubai/#webpage' && $path === '/best-real-estate-developer-in-dubai/') {
            $node['about'] = [['@id' => $developer_id], ['@id' => $group_id]];
        }
        if ($id === 'https://zenithdeveloper.com/zenith/#webpage') {
            $has_page = true;
            if ($path === '/zenith/') $node['about'] = ['@id' => $group_id];
        }
    }
    unset($node);
    if (($has_developer || $path === '/zenith/') && !$has_group) {
        $group = ['@type'=>'Organization','@id'=>$group_id,'name'=>'Zenith Group','url'=>'https://zenithholding.com/','description'=>'Dubai property development, design, construction, interiors and property management group.','sameAs'=>['https://www.facebook.com/zenithgroupuae','https://www.linkedin.com/company/zenith.group/']];
        if (isset($data['@graph'])) $nodes[] = $group;
        else $nodes['zenith_group_phase287'] = $group;
    }
    if ($path === '/zenith/' && !$has_page) {
        $page = ['@type'=>'CollectionPage','@id'=>'https://zenithdeveloper.com/zenith/#webpage','url'=>'https://zenithdeveloper.com/zenith/','name'=>'Zenith Group Portfolio | Development, Construction & Interiors','about'=>['@id'=>$group_id]];
        if (isset($data['@graph'])) $nodes[] = $page;
        else $nodes['zenith_group_collection_phase287'] = $page;
    }
    return $data;
}, 999);
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || wp_doing_ajax() || !is_page()) return;
    if (rtrim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') !== '/best-real-estate-developer-in-dubai') return;
    ob_start(static function ($html) {
        $old = '<p>Zenith Group is a leading property development company based in Dubai with more than two decades of experience in real estate and construction. Our integrated model allows us to manage every aspect of a project in-house—from concept and design to construction, interiors, and post-handover management.</p>';
        $new = '<p data-zenith-phase287="corporate-identity">Zenith Developer is the residential property development brand within Dubai’s Zenith Group. The wider group brings together development, design, construction, interiors and property management. Explore the <a href="/zenith/" style="color:inherit;text-decoration:underline">group services portfolio</a> or <a href="https://zenithholding.com/" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:underline">Zenith Group’s corporate website</a>. Buyers can find current project resources on the <a href="/residential-and-commercial-projects-in-dubai/" style="color:inherit;text-decoration:underline">Zenith Developer project collection</a>.</p><p data-zenith-phase287="public-references">For additional public reference, Property Finder lists <a href="https://www.propertyfinder.ae/en/new-projects/zenith-developers/armas-by-zenith" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:underline">Armas by Zenith</a> and <a href="https://www.propertyfinder.ae/en/new-projects/zenith-developers/manarina" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:underline">Manarina</a> under Zenith Developers. The <a href="https://dcca.my.salesforce-sites.com/ActiveConsultantContractor" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:underline">Dubai Development Authority contractor directory</a> separately lists Zenith Smart Contracting L.L.C. The contractor record is not a residential developer licence or project completion certificate; confirm the specific project’s registration and current terms before purchase.</p>';
        return substr_count($html, $old) === 1 && strpos($html, 'data-zenith-phase287=') === false ? str_replace($old, $new, $html) : $html;
    });
}, -100);
