<?php
/**
 * Single Post Template
 *
 * @package __theme_uri_dash__
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();
$context['post'] = Timber::get_post();

Timber::render('pages/single.twig', $context);
