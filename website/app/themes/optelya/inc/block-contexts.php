<?php

/**
 * Values a content computes for its blocks (`$context` of
 * optelya_render_blocks()), from its fields and those of its blocks: its page
 * and a flexible page showing one of its blocks use the same.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * @param list<array<string, mixed>> $blocks
 * @return array<string, mixed>
 */
function optelya_block_context(OptelyaPostType $type, int $postId, array $blocks): array
{
    return match ($type) {
        OptelyaPostType::Solution => optelya_solution_context($postId, $blocks),
        OptelyaPostType::Vendor => optelya_vendor_context($postId),
        OptelyaPostType::Industry => optelya_industry_context($postId, $blocks),
        OptelyaPostType::Study => optelya_study_context($postId),
        OptelyaPostType::Event => ['post_id' => $postId, 'name' => get_the_title($postId)],
    };
}

/**
 * @param list<array<string, mixed>> $blocks
 * @return array<string, mixed>
 */
function optelya_solution_context(int $solutionId, array $blocks): array
{
    $vendorId = (int) optelya_field('vendor', $solutionId);
    // A vendor pending review shows once published, like any linked content.
    $vendorId = isset(optelya_catalog()['vendors'][$vendorId]) ? $vendorId : 0;
    $proofsBlock = optelya_block($blocks, 'proofs');
    $proofs = $proofsBlock !== null ? optelya_study_cards(array_values(array_filter(array_map('optelya_study', optelya_ids(optelya_field('proofs', $solutionId)))))) : [];
    $applications = $proofsBlock !== null && $proofs === [] ? optelya_title_text_rows($proofsBlock['applications'] ?? null) : [];

    return [
        'post_id' => $solutionId,
        'name' => get_the_title($solutionId),
        'vendor_id' => $vendorId,
        'vendor' => $vendorId > 0 ? get_the_title($vendorId) : '',
        'proofs' => $proofs,
        'applications' => $applications,
        'industries' => optelya_industry_links(optelya_ids($proofsBlock['industries'] ?? [])),
        'proof_section' => $proofs !== [] ? OptelyaSection::Studies : OptelyaSection::Applications,
    ];
}

/**
 * @return array<string, mixed>
 */
function optelya_vendor_context(int $vendorId): array
{
    return [
        'post_id' => $vendorId,
        'name' => get_the_title($vendorId),
        'vendor_id' => $vendorId,
        'solutions' => optelya_solutions_of($vendorId),
    ];
}

/**
 * The studies of a sector, or what stands in for them. The head links to the
 * first of its blocks that shows some (`anchored`).
 *
 * @param list<array<string, mixed>> $blocks
 * @return array<string, mixed>
 */
function optelya_industry_context(int $industryId, array $blocks): array
{
    $sector = get_the_title($industryId);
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

    return [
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
        'studies_label' => OptelyaCatalog::studiesLabel(count($studies), $sector, count($figured) + count($others), optelya_label_text(OptelyaLabel::StudiesOne), optelya_label_text(OptelyaLabel::StudiesMany)),
        'figures_link' => ! ($shown['studies'] && $hasStudies && $others !== []),
    ];
}

/**
 * @return array<string, mixed>
 */
function optelya_study_context(int $studyId): array
{
    $pdfId = optelya_attachment_id(optelya_field('pdf', $studyId));
    $pdfSize = optelya_file_size($pdfId);

    return [
        'post_id' => $studyId,
        'name' => get_the_title($studyId),
        'industry_id' => (int) optelya_field('industry', $studyId),
        'solution_ids' => optelya_ids(optelya_field('solutions', $studyId)),
        'figure' => optelya_text(optelya_field('figure', $studyId)),
        'result' => optelya_text(optelya_field('result', $studyId)),
        'pdf_size' => $pdfSize,
        // A PDF deleted from the server gives no link, not a broken one.
        'pdf' => $pdfSize === '' ? [] : ['label' => optelya_label(OptelyaLabel::StudyPdf, ['taille' => $pdfSize]), 'url' => (string) wp_get_attachment_url($pdfId), 'target' => ''],
    ];
}
