<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 * 
 * Full width page template with no sidebar
 *
 * @package %THEME_URI_DASH%
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();
$context['post'] = Timber::get_post();

Timber::render('pages/page-full-width.twig', $context);
