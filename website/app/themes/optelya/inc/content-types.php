<?php

/**
 * Registration of the catalogue's content types and taxonomies.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

function optelya_register_content_types(): void
{
    foreach (OptelyaPostType::cases() as $type) {
        register_post_type($type->value, [
            'labels' => [
                'name' => $type->plural(),
                'singular_name' => $type->singular(),
                /* translators: %s: content type name */
                'add_new_item' => sprintf(__('Ajouter : %s', 'optelya'), $type->singular()),
                /* translators: %s: content type name */
                'edit_item' => sprintf(__('Modifier : %s', 'optelya'), $type->singular()),
            ],
            'public' => true,
            'has_archive' => $type->hasArchive() ? $type->slug() : false,
            'rewrite' => ['slug' => $type->slug(), 'with_front' => false],
            'menu_icon' => $type->menuIcon(),
            'menu_position' => 21,
            'capability_type' => 'page',
            'map_meta_cap' => true,
            // Edited through their ACF fields: no block editor.
            'supports' => ['title', 'revisions'],
            'show_in_rest' => false,
        ]);
    }

    foreach (OptelyaTaxonomy::cases() as $taxonomy) {
        register_taxonomy($taxonomy->value, array_map(static fn(OptelyaPostType $type): string => $type->value, $taxonomy->postTypes()), [
            'labels' => [
                'name' => $taxonomy->plural(),
                'singular_name' => $taxonomy->singular(),
            ],
            'public' => false,
            'show_ui' => true,
            'show_admin_column' => true,
            'hierarchical' => true,
            // Chosen in an ACF field among the terms of the list: the core box would let anyone add one.
            'meta_box_cb' => $taxonomy === OptelyaTaxonomy::EventTag ? false : null,
            'rewrite' => false,
        ]);
    }
}
add_action('init', 'optelya_register_content_types');

/**
 * Every field linking contents (relationship, post object) offers those
 * published and pending review, whatever its group says: one rule for the
 * whole site, new fields included.
 *
 * @param array<string, mixed> $field
 * @return array<string, mixed>
 */
function optelya_linkable_statuses(array $field): array
{
    if (OptelyaPostType::areAll((array) ($field['post_type'] ?? []))) {
        $field['post_status'] = OptelyaPostType::LINKABLE_STATUSES;
    }

    return $field;
}
add_filter('acf/load_field/type=relationship', 'optelya_linkable_statuses');
add_filter('acf/load_field/type=post_object', 'optelya_linkable_statuses');

/**
 * Each content offered by a linking field, with its status: « Publié » or
 * « En attente de relecture » (ACF's own « (pending) » replaced).
 *
 * @param array<string, mixed> $field
 */
function optelya_linkable_title(string $title, WP_Post $post, array $field): string
{
    if (! OptelyaPostType::areAll((array) ($field['post_type'] ?? []))) {
        return $title;
    }

    $name = get_the_title($post);

    return ($name !== '' ? $name : __('(sans titre)', 'optelya')) . ' — ' . OptelyaPostType::statusLabel($post->post_status);
}
add_filter('acf/fields/relationship/result', 'optelya_linkable_title', 10, 3);
add_filter('acf/fields/post_object/result', 'optelya_linkable_title', 10, 3);
