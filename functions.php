<?php
/**
 * __theme_name__ Functions
 *
 * @package __theme_uri__
 */

declare(strict_types=1);

require_once get_template_directory() . '/inc/menus.php';
require_once get_template_directory() . '/inc/context.php';
require_once get_template_directory() . '/inc/twig-extensions.php';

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

function get_vite_manifest(): array
{
    static $manifest = null;

    if (null === $manifest) {
        $manifest_path = get_template_directory() . '/dist/.vite/manifest.json';

        if (file_exists($manifest_path)) {
            $manifest_content = file_get_contents($manifest_path);
            $manifest = json_decode($manifest_content, true) ?: [];
        } else {
            $manifest = [];
        }
    }

    return $manifest;
}

function get_asset_url(string $entry): ?string
{
    $manifest = get_vite_manifest();

    if (isset($manifest[$entry]['file'])) {
        return get_template_directory_uri() . '/dist/' . $manifest[$entry]['file'];
    }

    return null;
}

// Enqueue scripts and styles
function __theme_uri___scripts(): void
{
    $IS_VITE_DEV = $_ENV['WP_ENV'] === 'development';
    $VITE_DEV_SERVER = 'http://localhost:3000';
    $theme_uri = get_template_directory_uri();
    $theme_version = wp_get_theme()->get('Version');
    $manifest = get_vite_manifest();

    if ($IS_VITE_DEV) {
        // In development, load the Vite client and main script
        echo '<script crossorigin type="module" src="' . esc_url($VITE_DEV_SERVER . '/@vite/client') . '"></script>';
        echo '<script crossorigin type="module" src="' . esc_url($VITE_DEV_SERVER . '/assets/ts/main.ts') . '"></script>';

        wp_enqueue_style('__theme_uri__-css', esc_url($VITE_DEV_SERVER . '/assets/styles/main.css'), [], null);
    } else {
       $css_entry = 'assets/styles/main.css';
        if (isset($manifest[$css_entry]['file'])) {
            wp_enqueue_style(
                '__theme_uri__-style',
                $theme_uri . '/dist/' . $manifest[$css_entry]['file'],
                [],
                $theme_version
            );
        }

        $ts_entry = 'assets/ts/main.ts';
        if (isset($manifest[$ts_entry]['file'])) {
            wp_enqueue_script(
                '__theme_uri__-script',
                $theme_uri . '/dist/' . $manifest[$ts_entry]['file'],
                [],
                $theme_version,
                ['in_footer' => true]
            );
        }
    }
}

add_action('wp_enqueue_scripts', '__theme_uri___scripts');
