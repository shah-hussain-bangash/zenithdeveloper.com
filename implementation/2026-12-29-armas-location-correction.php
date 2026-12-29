<?php
// Reversible Code Snippets implementation; remove opening tag when pasting into the plugin.
add_filter( 'elementor/widget/render_content', function ( $content, $widget ) {
    if ( is_admin() || ! is_page( 11693 ) || 'fb96192' !== $widget->get_id() || 'text-editor' !== $widget->get_name() ) {
        return $content;
    }
    return str_replace( '>Jumeirah Village Circle</p>', '>Dubai South</p>', $content );
}, 20, 2 );
