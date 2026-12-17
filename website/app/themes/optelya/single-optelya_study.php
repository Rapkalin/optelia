<?php

/**
 * Case study page (template G6): the head and its PDF, the key facts, then the
 * blocks in the order chosen in the admin (layouts/study/). The PDF is
 * downloaded directly, without a form (decision 13).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$studyId = (int) get_the_ID();
$title = get_the_title($studyId);
$industryId = (int) optelya_field('industry', $studyId);
$industry = optelya_study_sector(['industry' => $industryId]);
$solutionIds = optelya_ids(optelya_field('solutions', $studyId));
$pdfId = optelya_attachment_id(optelya_field('pdf', $studyId));
$pdfSize = optelya_file_size($pdfId);
// A PDF deleted from the server gives no link, not a broken one.
$pdf = $pdfSize === '' ? [] : ['label' => optelya_label(OptelyaLabel::StudyPdf, ['taille' => $pdfSize]), 'url' => (string) wp_get_attachment_url($pdfId), 'target' => ''];
$sectionClass = optelya_section_classes(true);
$facts = array_values(array_filter([
    ['term' => optelya_label(OptelyaLabel::FactSolutions), 'detail' => optelya_products($solutionIds)],
    ['term' => optelya_label(OptelyaLabel::FactIndustry), 'detail' => $industry],
    ['term' => optelya_label(OptelyaLabel::FactSource), 'detail' => mb_ucfirst(optelya_text(optelya_field('source', $studyId)))],
    /* translators: %s: file size */
    ['term' => optelya_label(OptelyaLabel::FactDocument), 'detail' => $pdfSize === '' ? '' : sprintf(__('PDF, %s', 'optelya'), $pdfSize)],
], static fn(array $fact): bool => $fact['detail'] !== ''));
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, [
        'breadcrumb' => optelya_catalog_breadcrumb(),
        'eyebrow' => $industry,
        'title' => $title,
        'lead' => optelya_text(optelya_field('summary', $studyId)),
        'primary' => optelya_contact_link(),
        'secondary' => $pdf,
        /* translators: %s: study title */
        'media' => optelya_head_media($studyId, __('Visuel de l’étude', 'optelya'), sprintf(__('%s — image à fournir', 'optelya'), $title)),
    ]); ?>

    <?php if ($facts !== []) : ?>
        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <?php get_template_part('components/key-facts', null, ['facts' => $facts]); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php optelya_render_blocks(OptelyaPostType::Study, optelya_blocks($studyId), [
        'post_id' => $studyId,
        'name' => $title,
        'industry_id' => $industryId,
        'solution_ids' => $solutionIds,
        'figure' => optelya_text(optelya_field('figure', $studyId)),
        'result' => optelya_text(optelya_field('result', $studyId)),
        'pdf' => $pdf,
        'section_class' => $sectionClass,
    ]); ?>
</main>

<?php
get_footer();
