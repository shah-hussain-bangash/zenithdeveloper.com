<?php
add_action('wp_head', static function () {
    if (!is_page(array(7704, 7044))) {
        return;
    }
    echo '<style id="zenith-j1-phase63-tower">
@media (max-width: 767px) {
  body.page-id-7704 .elementor-element-670058c > .elementor-widget-container,
  body.page-id-7704 .elementor-element-8d71f8e > .elementor-widget-container {
    transform: none !important;
    margin-top: 8px;
  }
  body.page-id-7704 .elementor-element-4be31c9 .elementor-widget-button .elementor-button-wrapper {
    display: flex;
    justify-content: center;
  }
  body.page-id-7704 .elementor-element-4be31c9 .elementor-button {
    max-width: 100%;
    box-sizing: border-box;
  }
}
@media (min-width: 1025px) {
  body.page-id-7704 .elementor-element-522530f > .e-con-inner {
    padding-inline: 24px !important;
    box-sizing: border-box;
  }
  body.page-id-7704 .elementor-element-bf7fdda > .elementor-widget-container,
  body.page-id-7704 .elementor-element-e4ae701 > .elementor-widget-container,
  body.page-id-7704 .elementor-element-463be63 > .elementor-widget-container,
  body.page-id-7704 .elementor-element-96bdc41 > .elementor-widget-container,
  body.page-id-7704 .elementor-element-0ca2fc8 > .elementor-widget-container,
  body.page-id-7704 .elementor-element-31e0633 > .elementor-widget-container,
  body.page-id-7704 .elementor-element-d801aaf {
    transform: none !important;
  }
  body.page-id-7704 .elementor-element-e4ae701,
  body.page-id-7704 .elementor-element-463be63 {
    animation: none !important;
    visibility: visible !important;
  }
  body.page-id-7704 .elementor-element-0ca2fc8 > .elementor-widget-container,
  body.page-id-7704 .elementor-element-31e0633 > .elementor-widget-container {
    margin-top: 12px;
  }
  body.page-id-7704 .elementor-element-522530f .elementor-button {
    max-width: 100%;
    box-sizing: border-box;
  }
}
@media (min-width: 1025px) and (max-width: 1279px) {
  body.page-id-7704 .elementor-element-6ad4161 .elementor-button,
  body.page-id-7044 .elementor-element-566753a .elementor-button {
    max-width: 100%;
    padding-inline: 30px !important;
    box-sizing: border-box;
  }
}
</style>';
}, 99);
