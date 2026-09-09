<?php
/**
 * 404 Error Page Template
 *
 * @package __theme_uri_dash__
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();

Timber::render('pages/404.twig', $context);
