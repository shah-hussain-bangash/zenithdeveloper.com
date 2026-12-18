<?php
add_action('wp_head', static function () {
    if (!is_page(6611)) {
        return;
    }
    echo '<style id="zenith-j1-phase59-mobile">
@media (max-width: 767px) {
  body.page-id-6611 .elementor-element-c3e907e > .elementor-widget-container {
    transform: none !important;
    margin-top: 8px;
  }
  body.page-id-6611 .elementor-element-cd75d58 .elementor-button-wrapper,
  body.page-id-6611 .elementor-element-c3e907e .elementor-button-wrapper {
    display: flex;
    justify-content: center;
  }
  body.page-id-6611 .elementor-element-cd75d58 .elementor-button,
  body.page-id-6611 .elementor-element-c3e907e .elementor-button {
    max-width: 100%;
    box-sizing: border-box;
  }
}
</style>';
}, 99);
