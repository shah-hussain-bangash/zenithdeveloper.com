<?php
add_action('wp_head', static function () {
    if (!is_page(6611)) {
        return;
    }
    echo '<style id="zenith-j1-phase61-compact-desktop">
@media (min-width: 1025px) and (max-width: 1279px) {
  body.page-id-6611 .elementor-element-5e17d651 > .e-con-inner {
    padding-inline: 24px !important;
    box-sizing: border-box;
  }
  body.page-id-6611 .elementor-element-2109420 > .elementor-widget-container,
  body.page-id-6611 .elementor-element-7b16f962 > .elementor-widget-container,
  body.page-id-6611 .elementor-element-4a4abb5b > .elementor-widget-container,
  body.page-id-6611 .elementor-element-78f60a1b {
    transform: none !important;
  }
  body.page-id-6611 .elementor-element-7b16f962,
  body.page-id-6611 .elementor-element-4a4abb5b {
    animation: none !important;
    visibility: visible !important;
  }
  body.page-id-6611 .elementor-element-78f60a1b {
    display: flex !important;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: flex-start;
    gap: 12px !important;
  }
  body.page-id-6611 .elementor-element-78f60a1b > .elementor-widget-button {
    width: auto !important;
    flex: 0 1 auto;
    min-width: 0;
  }
  body.page-id-6611 .elementor-element-78f60a1b .elementor-button {
    max-width: 100%;
    box-sizing: border-box;
  }
  body.page-id-6611 .elementor-element-615eca46 .elementor-button {
    max-width: 100%;
    padding-inline: 30px !important;
    box-sizing: border-box;
  }
}
</style>';
}, 99);
