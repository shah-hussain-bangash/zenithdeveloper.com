<?php
// Phase 331: current editorial comparison only; preserve the historical 2025 archive.
function zenith_phase331_comparison_title( $title ) {
    return is_page( 9228 ) ? 'Top 20 Property Developers in Dubai (2026): Compare' : $title;
}
add_filter( 'rank_math/frontend/title', 'zenith_phase331_comparison_title', 9999 );
add_filter( 'pre_get_document_title', 'zenith_phase331_comparison_title', 9999 );
add_action( 'template_redirect', function () {
    if ( ! is_page( 9228 ) || is_admin() ) { return; }
    ob_start( function ( $html ) {
        $heading = '<h1 class="elementor-heading-title elementor-size-default">Top 20 Property Developers in Dubai You Should Know in 2026</h1>';
        if ( 1 !== substr_count( $html, $heading ) || false !== strpos( $html, 'id="zenith-phase331-compare-nav"' ) ) { return $html; }
        $nav = '<nav id="zenith-phase331-compare-nav" aria-label="Developer comparison quick links" style="display:flex;flex-wrap:wrap;gap:10px 22px;margin:14px 0 4px;line-height:1.5;font-size:15px;font-weight:600"><a href="#developer-comparison" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Compare all 20 developers</a><a href="https://zenithdeveloper.com/residential-and-commercial-projects-in-dubai/" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Explore Zenith projects</a></nav>';
        return str_replace( $heading, $heading . $nav, $html );
    } );
}, -10000 );


// 2026-12-30: improve the existing 20 profile references only; fail closed on markup drift.
add_action( 'template_redirect', static function () {
    if ( is_admin() || is_feed() || is_preview() || ! is_page( 9228 ) ) { return; }
    ob_start( static function ( $html ) {
        $sources = [
            'https://www.aldar.com/properties/en/uae/dubai/haven' => ['https://www.aldar.com/properties/en/uae/dubai/haven', 'Aldar: Haven'],
            'https://www.binghatti.com/en/projects' => ['https://www.binghatti.com/en/projects/binghatti-etherea', 'Binghatti: Etherea'],
            'https://www.damacgroup.com/en/press-releases/damac-achieves-handover-50000-homes-55000-pipeline-aed-10-billion-h1-2026-construction-awards/' => ['https://www.damacgroup.com/en/press-releases/damac-achieves-handover-50000-homes-55000-pipeline-aed-10-billion-h1-2026-construction-awards/', 'DAMAC: developer portfolio update'],
            'https://danubeproperties.com/' => ['https://danubeproperties.com/portfolio/bayz102/', 'Danube: Bayz 102'],
            'https://www.deyaar.ae/en/' => ['https://www.deyaar.ae/en/properties/park-five/', 'Deyaar: ParkFive'],
            'https://www.dp.ae/our-portfolio/all-projects/58/mudon/' => ['https://www.dp.ae/our-portfolio/all-projects/58/mudon/', 'Dubai Properties: Mudon'],
            'https://www.emaar.com/en/our-communities/dubai-hills-estate' => ['https://www.emaar.com/en/our-communities/dubai-hills-estate', 'Emaar: Dubai Hills Estate'],
            'https://ellingtonproperties.ae/en' => ['https://ellingtonproperties.ae/en/property-for-sale/belgravia-gardens-dubailand', 'Ellington: Belgravia Gardens'],
            'https://www.expocitydubai.com/en/' => ['https://www.expocitydubai.com/en/expo-living/expo-valley/', 'Expo City Dubai: Expo Valley'],
            'https://www.imandevelopers.com/properties/oxford-gardens' => ['https://www.imandevelopers.com/properties/oxford-gardens', 'Iman: Oxford Gardens'],
            'https://www.majidalfuttaim.com/en/what-we-do/our-industries/brand/tilal-al-ghaf' => ['https://www.majidalfuttaim.com/en/what-we-do/our-industries/brand/tilal-al-ghaf', 'Majid Al Futtaim: Tilal Al Ghaf'],
            'https://meraas.com/en' => ['https://meraas.com/en/master-development/city-walk', 'Meraas: City Walk'],
            'https://www.nakheel.com/en/developments/nakheel-collections/palmjumeirah' => ['https://www.nakheel.com/en/developments/nakheel-collections/palmjumeirah', 'Nakheel: Palm Jumeirah'],
            'https://nshama.ae/' => ['https://nshama.ae/town-square/', 'Nshama: Town Square'],
            'https://omniyat.com/' => ['https://omniyat.com/', 'OMNIYAT: developer portfolio'],
            'https://www.select-group.ae/' => ['https://www.select-group.ae/developments/six-senses-residences-dubai-marina', 'Select Group: Six Senses Residences Dubai Marina'],
            'https://sobharealty.com/sobha-communities/sobha-hartland' => ['https://sobharealty.com/sobha-communities/sobha-hartland', 'Sobha Realty: Sobha Hartland'],
            'https://up.ae/' => ['https://up.ae/takaya-by-up/', 'Union Properties: Takaya'],
            'https://www.wasl.ae/en/project/wasl-gate' => ['https://www.wasl.ae/en/project/wasl-gate', 'Wasl: Wasl Gate'],
            'https://zenithdeveloper.com/zenith-j1-2/' => ['https://zenithdeveloper.com/zenith-j1-2/', 'Zenith J1 project details'],
        ];
        $pattern = '~<a\b[^>]*>\s*Official project or developer source\s*(?:↗|&#8599;|&#x2197;|&nearr;)?\s*</a>~iu';
        if ( 20 !== preg_match_all( $pattern, $html, $matches ) ) { return $html; }
        $replacements = [];
        $seen = [];
        foreach ( $matches[0] as $anchor ) {
            if ( ! preg_match( '~\bhref\s*=\s*"([^"]+)"~i', $anchor, $href ) ) { return $html; }
            $old = html_entity_decode( $href[1], ENT_QUOTES, 'UTF-8' );
            if ( ! isset( $sources[$old] ) || isset( $seen[$old] ) || 1 !== substr_count( $html, $anchor ) ) { return $html; }
            $seen[$old] = true;
            [$url, $label] = $sources[$old];
            $internal = 'https://zenithdeveloper.com/zenith-j1-2/' === $url;
            $replacements[$anchor] = '<a href="' . esc_url( $url ) . '"' . ( $internal ? '' : ' target="_blank" rel="noopener"' ) . ' data-zenith-source-link="20261230">' . esc_html( $label ) . ( $internal ? '' : ' ↗' ) . '</a>';
        }
        return count( $seen ) === 20 ? strtr( $html, $replacements ) : $html;
    } );
}, -100001 );

