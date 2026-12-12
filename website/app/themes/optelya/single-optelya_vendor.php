<?php

/**
 * Vendor page (template G4): the head, then the blocks in the order chosen in
 * the admin (layouts/vendor/): its tools compared, its figures, its
 * demonstration, what Optelya adds. Section titles in Solutions → Réglages,
 * « Fiche éditeur » (« {nom} » = the vendor); the tools and the figures come
 * from its published solutions and their studies. An optional block left
 * empty is not shown.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$vendorId = (int) get_the_ID();
$vendor = get_the_title($vendorId);
$blocks = optelya_blocks($vendorId);
$solutions = optelya_solutions_of($vendorId);
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, [
        'breadcrumb' => optelya_catalog_breadcrumb(),
        'title' => $vendor,
        'lead' => optelya_text(optelya_field('tagline', $vendorId)),
        'primary' => optelya_contact_link(),
        'secondary' => [
            'label' => optelya_catalog_text(OptelyaCatalogSetting::VendorToolsLink),
            'url' => $solutions !== [] && optelya_block($blocks, 'tools') !== null ? OptelyaSection::Tools->anchor() : '',
            'target' => '',
        ],
        /* translators: %s: vendor name */
        'media' => optelya_head_media($vendorId, __('Visuel éditeur', 'optelya'), sprintf(__('Logo et capture %s — à fournir', 'optelya'), $vendor)),
    ]); ?>

    <?php optelya_render_blocks(OptelyaPostType::Vendor, $blocks, [
        'post_id' => $vendorId,
        'name' => $vendor,
        'vendor_id' => $vendorId,
        'solutions' => $solutions,
        'contact_title' => OptelyaCatalogSetting::VendorContactTitle,
        'section_class' => optelya_section_classes(),
    ]); ?>
</main>

<?php
get_footer();
