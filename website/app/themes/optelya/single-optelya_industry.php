<?php

/**
 * Industry page (template G5): the head, then the blocks in the order chosen
 * in the admin (layouts/industry/): its issues and answers, its figures and
 * studies — or, without any study yet, the closest cases. The section titles
 * are written once in Industries → Réglages. An optional block left empty is
 * not shown.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$industryId = (int) get_the_ID();
$blocks = optelya_blocks($industryId);
$context = optelya_industry_context($industryId, $blocks);
$sector = $context['name'];
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, [
        'breadcrumb' => optelya_catalog_breadcrumb(),
        'title' => $sector,
        'claim' => optelya_text(optelya_field('claim', $industryId)),
        'lead' => optelya_text(optelya_field('lead', $industryId)),
        'primary' => optelya_contact_link(),
        'secondary' => [
            'label' => optelya_text(optelya_field($context['has_studies'] ? 'studies_link' : 'near_link', $industryId)),
            'url' => $context['anchored'] !== '' ? OptelyaSection::Studies->anchor() : '',
            'target' => '',
        ],
        /* translators: %s: sector name */
        'media' => optelya_head_media($industryId, __('Visuel secteur', 'optelya'), sprintf(__('%s — image à fournir', 'optelya'), $sector)),
    ]); ?>

    <?php optelya_render_blocks(OptelyaPostType::Industry, $blocks, $context + ['section_class' => optelya_section_classes()]); ?>
</main>

<?php
get_footer();
