<?php
/**
 * THEME_NAME Functions
 *
 * @package THEME_URI
 */

declare(strict_types=1);

// Load Composer dependencies from site root
// ABSPATH points to /srv/app/web/, so we go up one level to /srv/app/
$autoloader = dirname(ABSPATH) . '/vendor/autoload.php';

if (file_exists($autoloader)) {
    require_once $autoloader;
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});

// Initialize Timber (Timber v2 uses static init method)
Timber\Timber::init();

// Set Timber directories
Timber\Timber::$dirname = ['views', 'templates'];


// Enqueue scripts and styles
function THEME_URI_scripts(): void
{
    wp_enqueue_style(
        'THEME_URI-style',
        get_template_directory_uri() . '/assets/styles/main.css',
        [],
        '1.0.0'
    );

    wp_enqueue_script(
        'THEME_URI-main',
        get_template_directory_uri() . '/assets/ts/main.ts',
        [],
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'THEME_URI_scripts');
