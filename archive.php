<?php
/**
 * Archive Template
 *
 * @package __theme_uri_dash__
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();
$context['posts'] = Timber::get_posts();
$context['title'] = get_the_archive_title();
$context['description'] = get_the_archive_description();

Timber::render('pages/archive.twig', $context);
