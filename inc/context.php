<?php
/**
 * Extend Timber context with menus.
 */
add_filter('timber/context', function (array $context): array {
    $context['menus'] = [
        'primary' => Timber::get_menu('primary'),
        'footer'  => Timber::get_menu('footer'),
        'mobile'  => Timber::get_menu('mobile'),
    ];
    return $context;
});
