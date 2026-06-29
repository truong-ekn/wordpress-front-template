<?php
/**
 * Main Template File
 *
 * @package THEME_URI
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();
$context['posts'] = Timber::get_posts();
$context['menu'] = Timber::get_menu('primary');

Timber::render('pages/index.twig', $context);
