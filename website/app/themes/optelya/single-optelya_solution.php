<?php

/**
 * Solution page (template G4b, zones PR.1–PR.7 of the zoning): the head, then
 * the blocks in the order chosen in the admin (layouts/solution/). An optional
 * block left empty is not shown; the background alternates over the blocks
 * actually shown.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$solutionId = (int) get_the_ID();
$blocks = optelya_blocks($solutionId);
$context = optelya_solution_context($solutionId, $blocks);
$product = $context['name'];
$vendor = $context['vendor'];
$secondaryLabel = optelya_text(optelya_field('secondary_label', $solutionId));
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, [
        'breadcrumb' => optelya_catalog_breadcrumb(),
        'eyebrow' => $vendor,
        'title' => $product,
        'lead' => optelya_text(optelya_field('promise', $solutionId)),
        'primary' => optelya_contact_link(),
        'secondary' => [
            'label' => OptelyaCatalog::withName($secondaryLabel, $product),
            'url' => $context['proofs'] !== [] || $context['applications'] !== [] ? $context['proof_section']->anchor() : '',
            'target' => '',
        ],
        /* translators: 1: product name, 2: vendor name */
        'media' => optelya_head_media($solutionId, __('Capture d’interface', 'optelya'), sprintf(__('%1$s — visuel à fournir par %2$s', 'optelya'), $product, $vendor)),
    ]); ?>

    <?php optelya_render_blocks(OptelyaPostType::Solution, $blocks, $context + ['section_class' => optelya_section_classes()]); ?>
</main>

<?php
get_footer();
