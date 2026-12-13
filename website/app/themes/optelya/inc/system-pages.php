<?php

/**
 * Error and maintenance pages (templates G9 and G10), their texts in
 * Settings → Configuration, tab « Pages d'erreur ». The 404 is a template
 * (404.php). The 500 and the maintenance page show while WordPress cannot
 * run: a fixed copy of each is written while it can — on each save of the
 * settings and once per version — and the drop-ins serve it
 * (OptelyaSystemPage).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/** Version whose copies are written: a release restyles them (main.css) and may change their texts. */
const OPTELYA_SYSTEM_PAGES_VERSION_OPTION = 'optelya_system_pages_version';

/**
 * Head of an error page, as components/hero.php takes it.
 *
 * @return array<string, mixed>
 */
function optelya_system_head(OptelyaSetting $setting): array
{
    return optelya_hero_head((array) optelya_option($setting), 'optelya_link');
}

/**
 * A card per list shown (optelya_live_lists()): a list emptied or not built
 * yet answers 404 itself, never linked. Its text is the lead of its head.
 *
 * @return list<array<string, mixed>>
 */
function optelya_not_found_cards(): array
{
    return array_map(static function (string $value): array {
        $type = OptelyaPostType::from($value);
        $head = OptelyaCatalogSetting::listHead($type);
        $name = $type->plural();

        return [
            'title' => $name,
            'text' => $head === null ? '' : optelya_page_head($head)['lead'],
            'link' => [
                /* translators: %s: name of a list, in lower case (solutions, industries…). */
                'label' => sprintf(__('Voir les %s', 'optelya'), mb_strtolower($name)),
                'url' => optelya_list_url($type),
                'target' => '',
            ],
        ];
    }, optelya_live_lists());
}

/**
 * Writes the copy of each page. Without ACF the texts would be empty: nothing
 * written. The version is kept only once both copies are written: a failure
 * is retried by the next request.
 */
function optelya_write_system_pages(): void
{
    if (! optelya_has_acf()) {
        return;
    }

    // WP-CLI (the deployment) is not HTTPS: WordPress would write the theme and
    // media addresses in http://, blocked as mixed content on the https site.
    // Read before the filter: home_url() goes through set_url_scheme too.
    $scheme = (string) wp_parse_url(home_url(), PHP_URL_SCHEME);
    $homeScheme = static fn(string $url): string => (string) preg_replace('#^https?://#', $scheme . '://', $url);
    add_filter('set_url_scheme', $homeScheme);
    $written = array_filter(array_map('optelya_write_system_page', OptelyaSystemPage::cases()));
    remove_filter('set_url_scheme', $homeScheme);

    if (count($written) === count(OptelyaSystemPage::cases())) {
        update_option(OPTELYA_SYSTEM_PAGES_VERSION_OPTION, optelya_site_version(), true);
    }
}

/**
 * Written aside under a name of its own, then moved: a visitor never gets
 * half a page, and two requests writing at once never mix their copies.
 */
function optelya_write_system_page(OptelyaSystemPage $page): bool
{
    $path = $page->path(WP_CONTENT_DIR);

    if (! wp_mkdir_p(dirname($path))) {
        return false;
    }

    ob_start();
    get_template_part('system-page', null, ['page' => $page]);
    $html = (string) ob_get_clean();
    $draft = $path . '.' . wp_generate_password(8, false) . '.tmp';

    if (file_put_contents($draft, $html) === false) {
        return false;
    }

    return rename($draft, $path);
}

function optelya_refresh_system_pages(): void
{
    if (get_option(OPTELYA_SYSTEM_PAGES_VERSION_OPTION) !== optelya_site_version()) {
        optelya_write_system_pages();
    }
}
add_action('wp_loaded', 'optelya_refresh_system_pages');

/**
 * After ACF saved an options page (logo, header colour, texts).
 */
function optelya_write_system_pages_on_save(mixed $postId): void
{
    if ($postId === 'options') {
        optelya_write_system_pages();
    }
}
add_action('acf/save_post', 'optelya_write_system_pages_on_save', 20);
