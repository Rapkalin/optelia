<?php

/**
 * Large visuals served in WebP: the PNG sent by the editors weighed up to ten
 * times more, and was the slowest part of a page on a phone (audit of
 * 25/12/2026). See readme/performance.md.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_WEBP_SEEDED_OPTION = 'optelya_webp_seeded';
const OPTELYA_WEBP_SOURCES = ['image/png', 'image/jpeg'];

/**
 * The sizes shown in the pages. Left as sent: the original, the sharing image
 * (not every network reads WebP) and the small sizes (site icon, logos).
 */
const OPTELYA_WEBP_SIZES = ['medium_large', 'large', '1536x1536', '2048x2048'];

/**
 * The metadata of an image, its large sizes replaced by a WebP copy wherever
 * it is lighter. The replaced files stay in place.
 *
 * @param array<string, mixed> $metadata
 * @return array<string, mixed>
 */
function optelya_webp_metadata(array $metadata, int $attachmentId): array
{
    if (! in_array(get_post_mime_type($attachmentId), OPTELYA_WEBP_SOURCES, true)) {
        return $metadata;
    }

    $folder = dirname((string) get_attached_file($attachmentId));

    foreach (array_intersect_key($metadata['sizes'] ?? [], array_flip(OPTELYA_WEBP_SIZES)) as $name => $size) {
        $source = $folder . '/' . $size['file'];
        $editor = $size['mime-type'] !== 'image/webp' && is_file($source) ? wp_get_image_editor($source) : null;
        // The extension is added, not replaced: photo.png and photo.jpg never share a copy.
        $copy = $editor instanceof WP_Image_Editor ? $editor->save($source . '.webp', 'image/webp') : null;

        if (! is_array($copy)) {
            continue;
        }

        if ($copy['filesize'] >= wp_filesize($source)) {
            wp_delete_file($copy['path']);

            continue;
        }

        unset($copy['path']);
        $metadata['sizes'][$name] = $copy;
    }

    return $metadata;
}

function optelya_webp_supported(): bool
{
    return wp_image_editor_supports(['mime_type' => 'image/webp']);
}

/**
 * On upload, the replaced files go: nothing links to them yet.
 *
 * @param array<string, mixed> $metadata
 * @return array<string, mixed>
 */
function optelya_webp_on_upload(array $metadata, int $attachmentId): array
{
    if (! optelya_webp_supported()) {
        return $metadata;
    }

    $converted = optelya_webp_metadata($metadata, $attachmentId);
    $folder = dirname((string) get_attached_file($attachmentId));

    foreach (array_diff(array_column($metadata['sizes'] ?? [], 'file'), array_column($converted['sizes'] ?? [], 'file')) as $file) {
        wp_delete_file($folder . '/' . $file);
    }

    return $converted;
}
add_filter('wp_generate_attachment_metadata', 'optelya_webp_on_upload', 10, 2);

/**
 * The images sent before 5.7.0, once per environment. Their former files stay:
 * a text or a search engine may link to them.
 */
function optelya_seed_webp(): string
{
    if (get_option(OPTELYA_WEBP_SEEDED_OPTION)) {
        return 'Images déjà converties en WebP sur cet environnement.';
    }

    if (! optelya_webp_supported()) {
        return 'WebP non pris en charge par ce serveur : images laissées telles quelles, la conversion sera rejouée.';
    }

    $converted = 0;

    foreach (get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => implode(',', OPTELYA_WEBP_SOURCES), 'numberposts' => -1, 'fields' => 'ids']) as $attachmentId) {
        $metadata = wp_get_attachment_metadata($attachmentId);

        if (! is_array($metadata)) {
            continue;
        }

        $new = optelya_webp_metadata($metadata, $attachmentId);

        if ($new !== $metadata) {
            wp_update_attachment_metadata($attachmentId, $new);
            $converted++;
        }
    }

    update_option(OPTELYA_WEBP_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Images converties en WebP : %d.', $converted);
}
