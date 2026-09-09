<?php

use Twig\Environment;
use Twig\TwigFunction;
use Twig\TwigFilter;
use TalesFromADev\TailwindMerge\TailwindMerge;

/**
 * Register custom Twig functions/filters for Timber.
 */
add_filter('timber/twig', function (Environment $twig) {
    $tw = new TailwindMerge();

    // Usage as a function:  {{ tw_merge('px-2 px-4', extra_classes) }}
    $twig->addFunction(new TwigFunction('tw_merge', function (...$classes) use ($tw) {
        return $tw->merge(...$classes);
    }));

    // Usage as a filter:    {{ 'px-2 px-4'|tw_merge(extra_classes) }}
    $twig->addFilter(new TwigFilter('tw_merge', function (string $base, ...$classes) use ($tw) {
        return $tw->merge($base, ...$classes);
    }));

    return $twig;
});
