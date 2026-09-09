<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 * 
 * Full width page template with no sidebar
 *
 * @package __theme_uri_dash__
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();
$context['post'] = Timber::get_post();

Timber::render('pages/page-full-width.twig', $context);
