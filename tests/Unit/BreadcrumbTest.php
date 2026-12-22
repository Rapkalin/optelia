<?php

/**
 * The breadcrumb of a content names the list of its own type: a vendor's page
 * used to say « Solutions ».
 */

foreach (['add_action', 'add_filter'] as $hook) {
    if (! function_exists($hook)) {
        eval("function {$hook}(string \$hook, callable \$callback, int \$priority = 10, int \$arguments = 1): void {}");
    }
}

if (! function_exists('home_url')) {
    function home_url(string $path = ''): string
    {
        return 'https://optelya.test' . $path;
    }
}

if (! function_exists('locate_template')) {
    // No list is built here: each step comes without link.
    function locate_template(string $template): string
    {
        return '';
    }
}

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaPostType.php';
require_once OPTELYA_THEME_DIR . 'inc/catalog.php';

it('names the list of the content’s own type', function (OptelyaPostType $type, string $list): void {
    expect(array_column(optelya_content_breadcrumb($type, 'Fiche'), 'label'))->toBe(['Accueil', $list, 'Fiche']);
})->with([
    [OptelyaPostType::Solution, 'Solutions'],
    [OptelyaPostType::Vendor, 'Éditeurs'],
    [OptelyaPostType::Industry, 'Industries'],
    [OptelyaPostType::Study, 'Études de cas'],
    [OptelyaPostType::Event, 'Événements'],
]);
