<?php
add_action('wp_head', static function () {
    if (!is_page(8208)) {
        return;
    }
    echo '<style id="zenith-j1-phase62-apartment-list">
@media (max-width: 1024px) {
  body.page-id-8208 .elementor-element-67f7d53 {
    left: auto !important;
    right: 0 !important;
    max-width: 100%;
    pointer-events: none;
  }
}
@media (min-width: 1025px) {
  body.page-id-8208 .elementor-element-51f83fd > .elementor-element-c354dc3,
  body.page-id-8208 .elementor-element-51f83fd > .elementor-element-06d2a9e {
    flex: 1 1 0 !important;
    width: auto !important;
    min-width: 0;
  }
}
</style>';
}, 99);
