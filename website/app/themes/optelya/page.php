<?php

/**
 * Flexible page (template G7): its head, with a visual when one is given, then
 * the blocks chosen in the admin (inc/flexible-page.php).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$pageId = (int) get_queried_object_id();
$head = optelya_hero_head((array) optelya_field('head', $pageId), 'optelya_local_link');
$head['title'] = $head['title'] !== '' ? $head['title'] : get_the_title($pageId);
$media = optelya_head_media($pageId, '', '');
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, $head + [
        'breadcrumb' => optelya_page_breadcrumb($pageId),
        'media' => $media['poster_id'] > 0 ? $media : null,
    ]); ?>

    <?php optelya_render_flexible_blocks($pageId); ?>
</main>

<?php
get_footer();
