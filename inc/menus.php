<?php
/**
 * Register navigation menu locations.
 */
add_action('after_setup_theme', function () {
    register_nav_menus([
        'primary' => __('Primary Menu', '__theme_uri__'),
        'footer'  => __('Footer Menu', '__theme_uri__'),
        'mobile'  => __('Mobile Menu', '__theme_uri__'),
    ]);
});
