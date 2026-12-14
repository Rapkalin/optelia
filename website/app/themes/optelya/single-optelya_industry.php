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
$sector = get_the_title($industryId);
$blocks = optelya_blocks($industryId);
$studiesBlock = optelya_block($blocks, 'studies') ?? [];

$studies = optelya_studies_where(static fn(array $study): bool => $study['industry'] === $industryId);
['figured' => $figured, 'others' => $others] = optelya_split_studies($studies);
// The studies chosen on the page, else the sector's own without a figure.
$chosen = array_values(array_filter(array_map('optelya_study', optelya_ids($studiesBlock['other_studies'] ?? []))));
$others = $chosen !== [] ? $chosen : $others;
// Studies to list: the sector's, or those chosen on the page even before the sector has one.
$hasStudies = $studies !== [] || $chosen !== [];
$near = array_values(array_filter(array_map('optelya_study', optelya_ids($studiesBlock['near_studies'] ?? []))));
$video = optelya_video($studiesBlock, $sector);
$noStudy = [
    'title' => optelya_text($studiesBlock['no_study_title'] ?? ''),
    'text' => optelya_text($studiesBlock['no_study_text'] ?? ''),
];

// Studies of the sector, or what stands in for them: the head links to the first of these blocks shown.
$shown = [
    'figures' => optelya_block($blocks, 'figures') !== null && $figured !== [],
    'studies' => $studiesBlock !== [] && ($hasStudies ? $others !== [] || $video !== null : $near !== [] || $video !== null || $noStudy['title'] !== ''),
];
$anchored = '';

foreach ($blocks as $block) {
    if ($shown[$block['acf_fc_layout']] ?? false) {
        $anchored = $block['acf_fc_layout'];
        break;
    }
}
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, [
        'breadcrumb' => optelya_catalog_breadcrumb(),
        'title' => $sector,
        'claim' => optelya_text(optelya_field('claim', $industryId)),
        'lead' => optelya_text(optelya_field('lead', $industryId)),
        'primary' => optelya_contact_link(),
        'secondary' => [
            'label' => optelya_catalog_text($hasStudies ? OptelyaCatalogSetting::IndustryStudiesLink : OptelyaCatalogSetting::IndustryNearLink),
            'url' => $anchored !== '' ? OptelyaSection::Studies->anchor() : '',
            'target' => '',
        ],
        /* translators: %s: sector name */
        'media' => optelya_head_media($industryId, __('Visuel secteur', 'optelya'), sprintf(__('%s — image à fournir', 'optelya'), $sector)),
    ]); ?>

    <?php optelya_render_blocks(OptelyaPostType::Industry, $blocks, [
        'post_id' => $industryId,
        'name' => $sector,
        'figured' => $shown['figures'] ? $figured : [],
        'others' => $others,
        'has_studies' => $hasStudies,
        'shows_studies' => $shown['studies'],
        'near' => $near,
        'video' => $video,
        'no_study' => $noStudy,
        'anchored' => $anchored,
        // « See every study » once per page: under the other studies when they are shown, under the figures otherwise.
        'studies_label' => OptelyaCatalog::studiesLabel(count($studies), $sector, count($figured) + count($others)),
        'figures_link' => ! ($shown['studies'] && $hasStudies && $others !== []),
        'contact_title' => OptelyaCatalogSetting::IndustryContactTitle,
        'section_class' => optelya_section_classes(),
    ]); ?>
</main>

<?php
get_footer();
