<?php

/**
 * Admin perimeter of the restricted roles — single source.
 *
 * An ALLOW-LIST, not a deny-list: a screen added by a future plugin is denied by
 * default, where a deny-list would let it through unnoticed. `isAllowed()` is
 * PURE (no current user, no database), which is what makes it testable.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

final class OptelyaAdminScreen
{
    /**
     * Slug of the site settings page (Settings → Configuration). Also the
     * location of acf-json/group_optelya_settings.json, kept in step by
     * tests/Unit/AdminScreenTest.php.
     */
    public const string SETTINGS_PAGE = 'optelya-settings';

    /**
     * The Contact menu: its dashboard (the counters), then its settings. The
     * latter is the location of acf-json/group_optelya_contact_settings.json.
     */
    public const string CONTACT_PAGE = 'optelya-contact';

    public const string CONTACT_SETTINGS_PAGE = 'optelya-contact-settings';

    /** Contact → Données personnelles: what the forms left on the site. */
    public const string PERSONAL_DATA_PAGE = 'optelya-personal-data';

    /**
     * Allowed to every restricted role, with Settings → Configuration.
     * `admin-ajax.php`, `admin-post.php` and
     * `async-upload.php` are not screens: denying them would break the editor
     * and the media upload without protecting anything.
     */
    private const array ALWAYS = [
        'index.php',
        'profile.php',
        'upload.php',
        'media-new.php',
        'media-upload.php',
        'admin-ajax.php',
        'admin-post.php',
        'async-upload.php',
    ];

    /**
     * The editor's on top: menus and customizer.
     */
    private const array EDITOR_ONLY = ['nav-menus.php', 'customize.php'];

    private const array TAXONOMY_SCREENS = ['edit-tags.php', 'term.php'];

    private const array POST_TYPES = [
        'page',
        'attachment',
        OptelyaPostType::Solution->value,
        OptelyaPostType::Vendor->value,
        OptelyaPostType::Industry->value,
        OptelyaPostType::Study->value,
        OptelyaPostType::Event->value,
    ];

    public static function isAllowed(OptelyaRole $role, string $pagenow, array $query = []): bool
    {
        if (in_array($pagenow, self::ALWAYS, true)) {
            return true;
        }

        // The site settings, and only them, among the Settings screens.
        if ($pagenow === 'options-general.php') {
            return ($query['page'] ?? '') === self::SETTINGS_PAGE;
        }

        if ($role === OptelyaRole::Editor) {
            if (in_array($pagenow, self::EDITOR_ONLY, true)) {
                return true;
            }

            // Registrations to the events: personal data, as the Contact menu.
            if ($pagenow === 'edit.php' && ($query['post_type'] ?? '') === OptelyaRegistration::POST_TYPE) {
                return true;
            }

            // admin.php serves every plugin's top-level page: ours only.
            if ($pagenow === 'admin.php') {
                return in_array($query['page'] ?? '', [self::CONTACT_PAGE, self::CONTACT_SETTINGS_PAGE, self::PERSONAL_DATA_PAGE], true);
            }

            // Terms of the perimeter's types only: categories and tags belong
            // to posts, which are out of it.
            if (in_array($pagenow, self::TAXONOMY_SCREENS, true)) {
                return self::isPerimeterType($query);
            }
        }

        if (in_array($pagenow, ['edit.php', 'post-new.php'], true)) {
            return self::isPerimeterType($query);
        }

        // post.php does not carry the type in the URL: the caller resolves it.
        if ($pagenow === 'post.php') {
            $type = (string) ($query['post_type'] ?? '');

            return $type === '' || in_array($type, self::POST_TYPES, true);
        }

        return false;
    }

    /**
     * The screen's post type (the core default when absent) is pages or media.
     */
    private static function isPerimeterType(array $query): bool
    {
        return in_array((string) ($query['post_type'] ?? 'post'), self::POST_TYPES, true);
    }

    /**
     * Top-level menu entries removed. NOT `options-general.php`: it would take
     * Settings → Configuration with it. The core Settings screens need
     * `manage_options`, which the role lacks, so WordPress promotes our page to
     * the parent's place.
     *
     * @return list<string>
     */
    public static function forbiddenMenus(): array
    {
        return ['edit.php', 'edit-comments.php', 'tools.php', 'plugins.php', 'users.php'];
    }

    /**
     * Submenus removed. `edit_theme_options` is needed for menus and the
     * customizer, but also opens the site editor and the font library.
     *
     * @return list<array{0: string, 1: string}>
     */
    public static function forbiddenSubmenus(): array
    {
        return [
            ['themes.php', 'themes.php'],
            ['themes.php', 'site-editor.php'],
            ['themes.php', 'font-library.php'],
            ['themes.php', 'widgets.php'],
            ['themes.php', 'theme-editor.php'],
            // Patterns go through the site editor with a parameter: another slug.
            ['themes.php', 'site-editor.php?p=%2Fpattern'],
            ['themes.php', 'site-editor.php?p=/pattern'],
        ];
    }
}
