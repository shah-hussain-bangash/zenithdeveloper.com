<?php
// Phase 329: scoped server-rendered buyer navigation and investor-intent section.
add_action( 'template_redirect', function () {
    if ( ! is_page( 10761 ) || is_admin() ) { return; }
    ob_start( function ( $html ) {
        $heading = '<h1 class="elementor-heading-title elementor-size-default">How to Choose the Best Property Investment in Dubai</h1>';
        if ( 1 !== substr_count( $html, $heading ) || false !== strpos( $html, 'id="zenith-phase329-buyer-nav"' ) ) { return $html; }
        $investor = '<p data-zenith-phase314="investor-types"><strong>Who are the top real estate investors in Dubai and the UAE?</strong>';
        $investor_link = '';
        if ( 1 === substr_count( $html, $investor ) && false === strpos( $html, 'id="zenith-investor-types"' ) ) {
            $section = '<h3 id="zenith-investor-types" style="scroll-margin-top:120px">Who are the top real estate investors in Dubai and the UAE?</h3><p data-zenith-phase314="investor-types">';
            $html = str_replace( $investor, $section, $html );
            $investor_link = '<a href="#zenith-investor-types" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Investor types and partner search</a>';
        }
        $nav = '<nav id="zenith-phase329-buyer-nav" aria-label="Buyer guide quick links" style="display:flex;flex-wrap:wrap;gap:10px 22px;margin:14px 0 4px;line-height:1.5;font-size:15px;font-weight:600"><a href="#article-3daeb01" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Compare costs and rental income</a>' . $investor_link . '<a href="#zenith-enquiry" style="color:#d7b77a;text-decoration:underline;text-underline-offset:3px">Request current unit details</a></nav>';
        // Keep cross-page fragment arrivals readable without changing the global layout.
        if ( 1 === substr_count( $html, '</head>' ) && false === strpos( $html, 'id="zenith-buyer-example-anchor-style"' ) ) {
            $html = str_replace( '</head>', '<style id="zenith-buyer-example-anchor-style">#article-3daeb01{scroll-margin-top:120px}</style></head>', $html );
        }
        // Align the rendered residential buyer heading and BlogPosting headline.
        $old_headline = 'How to Choose the Best Property Investment in Dubai';
        $new_headline = 'How to Choose the Best Residential Property Investment in Dubai';
        $new_heading = str_replace( $old_headline, $new_headline, $heading );
        $schema_old = '"headline":"' . $old_headline . '"';
        $schema_new = '"headline":"' . $new_headline . '"';
        if ( 1 === substr_count( $html, $schema_old ) ) {
            $html = str_replace( $schema_old, $schema_new, $html );
        }
        return str_replace( $heading, $new_heading . $nav, $html );
    } );
}, -10000 );
