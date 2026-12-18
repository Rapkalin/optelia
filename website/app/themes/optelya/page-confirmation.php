<?php

/**
 * The page reached once a request is sent (template G8, decision 16): thanks,
 * the way back, then studies to read meanwhile.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$pageId = (int) get_queried_object_id();
$studies = array_slice(OptelyaCatalog::matchingStudies(optelya_catalog()['studies'], 0, 0, '', ''), 0, OPTELYA_ROW_OF_CARDS);
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, optelya_hero_head((array) optelya_field('head', $pageId), 'optelya_local_link') + ['breadcrumb' => optelya_contact_breadcrumb(OptelyaContactPage::Confirmation)]); ?>

    <?php if ($studies !== []) : ?>
        <section class="section">
            <div class="section__inner">
                <?php get_template_part('components/section-heading', null, optelya_heading_of(optelya_field('studies', $pageId))); ?>
                <?php get_template_part('components/card-grid', null, ['cards' => array_map('optelya_study_reading_card', $studies), 'keep_width' => true]); ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php
get_footer();
