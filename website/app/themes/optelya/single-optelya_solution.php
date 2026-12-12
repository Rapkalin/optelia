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
$product = get_the_title($solutionId);
$vendorId = (int) optelya_field('vendor', $solutionId);
$vendor = $vendorId > 0 ? get_the_title($vendorId) : '';
$blocks = optelya_blocks($solutionId);

$proofsBlock = optelya_block($blocks, 'proofs');
$proofs = $proofsBlock !== null ? array_values(array_filter(array_map('optelya_study_card', optelya_ids(optelya_field('proofs', $solutionId))))) : [];
$applications = $proofsBlock !== null && $proofs === [] ? optelya_title_text_rows($proofsBlock['applications'] ?? null) : [];
$proofSection = $proofs !== [] ? OptelyaSection::Studies : OptelyaSection::Applications;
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
            'label' => $secondaryLabel !== '' ? $secondaryLabel : optelya_catalog_text_for(OptelyaCatalogSetting::SolutionProofsLink, $product),
            'url' => $proofs !== [] || $applications !== [] ? $proofSection->anchor() : '',
            'target' => '',
        ],
        /* translators: 1: product name, 2: vendor name */
        'media' => optelya_head_media($solutionId, __('Capture d’interface', 'optelya'), sprintf(__('%1$s — visuel à fournir par %2$s', 'optelya'), $product, $vendor)),
    ]); ?>

    <?php optelya_render_blocks(OptelyaPostType::Solution, $blocks, [
        'post_id' => $solutionId,
        'name' => $product,
        'vendor_id' => $vendorId,
        'vendor' => $vendor,
        'proofs' => $proofs,
        'applications' => $applications,
        'proof_section' => $proofSection,
        'contact_title' => OptelyaCatalogSetting::SolutionContactTitle,
        'section_class' => optelya_section_classes(),
    ]); ?>
</main>

<?php
get_footer();
