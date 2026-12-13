<?php

/**
 * The 500 and maintenance pages are served by the drop-ins while WordPress
 * cannot run: the copy written by the theme, or a page of last resort.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaSystemPage.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaSetting.php';

function systemPageOutput(OptelyaSystemPage $page, string $contentDir): string
{
    ob_start();
    $page->serve($contentDir);

    return (string) ob_get_clean();
}

it('keeps each copy under uploads, where the deployment never deletes it', function (): void {
    expect(OptelyaSystemPage::ServerError->path('/site/app'))->toBe('/site/app/uploads/optelya/500.html')
        ->and(OptelyaSystemPage::Maintenance->path('/site/app'))->toBe('/site/app/uploads/optelya/maintenance.html');
});

it('answers 500 for an error and 503 for a maintenance, with a delay to come back', function (): void {
    expect(OptelyaSystemPage::ServerError->status())->toBe(500)
        ->and(OptelyaSystemPage::Maintenance->status())->toBe(503)
        ->and(OptelyaSystemPage::Maintenance->retryAfter())->toBeGreaterThan(0);
});

it('serves the copy written by the theme', function (): void {
    $contentDir = sys_get_temp_dir() . '/optelya-system-page-' . uniqid();
    $copy = OptelyaSystemPage::Maintenance->path($contentDir);
    mkdir(dirname($copy), 0777, true);
    file_put_contents($copy, '<p>Nous revenons vers 14 h 30.</p>');

    expect(systemPageOutput(OptelyaSystemPage::Maintenance, $contentDir))->toBe('<p>Nous revenons vers 14 h 30.</p>');

    unlink($copy);
    rmdir(dirname($copy));
    rmdir(dirname($copy, 2));
    rmdir($contentDir);
});

it('serves a page of last resort when the copy is missing', function (OptelyaSystemPage $page, string $title): void {
    expect(systemPageOutput($page, '/nowhere'))
        ->toBe($page->fallback())
        ->toContain("<h1>{$title}</h1>")
        ->toContain('noindex');
})->with([
    [OptelyaSystemPage::ServerError, 'Le site rencontre un problème.'],
    [OptelyaSystemPage::Maintenance, 'Le site est en maintenance.'],
]);

it('names exactly the fields of the site settings', function (): void {
    $json = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_settings.json'), true);
    $cases = array_map(static fn(OptelyaSetting $setting): string => $setting->value, OptelyaSetting::cases());

    expect($cases)->toEqualCanonicalizing(array_values(array_filter(array_column($json['fields'], 'name'))));
});
