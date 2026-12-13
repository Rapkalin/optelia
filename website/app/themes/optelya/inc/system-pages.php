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
 * Writes the copy of each page, aside then moved: a visitor never gets half
 * a page. Without ACF the texts would be empty: nothing written, retried.
 */
function optelya_write_system_pages(): void
{
    if (! optelya_has_acf()) {
        return;
    }

    foreach (OptelyaSystemPage::cases() as $page) {
        $path = $page->path(WP_CONTENT_DIR);

        if (! wp_mkdir_p(dirname($path))) {
            return;
        }

        ob_start();
        get_template_part('system-page', null, ['page' => $page]);
        $draft = $path . '.tmp';

        if (file_put_contents($draft, (string) ob_get_clean()) !== false) {
            rename($draft, $path);
        }
    }

    update_option(OPTELYA_SYSTEM_PAGES_VERSION_OPTION, optelya_site_version(), true);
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
