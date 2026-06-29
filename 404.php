<?php
/**
 * 404 Error Page Template
 *
 * @package %THEME_URI_DASH%
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();

Timber::render('pages/404.twig', $context);
