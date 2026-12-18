<?php

/**
 * List of the studies (template G3): filtered by industry, solution, issue
 * and words, figured studies first, 12 a page. Texts on the page « Études de
 * cas » of Pages (inc/list-pages.php); the cards come from the studies.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$catalog = optelya_catalog();
$query = optelya_study_filters()['query'];
$matches = optelya_study_matches();
$page = optelya_study_page();
$studies = array_slice($matches, ($page - 1) * OptelyaCatalog::STUDIES_PER_PAGE, OptelyaCatalog::STUDIES_PER_PAGE);
$head = optelya_page_head(OptelyaPageText::StudiesHead);
$empty = optelya_heading(OptelyaPageText::StudiesEmpty);
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, $head + ['breadcrumb' => optelya_catalog_breadcrumb()]); ?>

    <section class="section">
        <div class="section__inner">
            <?php get_template_part('components/filter-bar', null, [
                'action' => optelya_study_page_url(1),
                'fields' => optelya_study_filter_fields(),
                'search' => optelya_study_filters()['search'],
                'count' => optelya_study_count(count($matches)),
                'reset' => $query === [] ? '' : optelya_study_page_url(1),
            ]); ?>
            <div class="study-results" data-filter-results>
                <h2 class="visually-hidden"><?php esc_html_e('Résultats', 'optelya'); ?></h2>
                <?php if ($matches === []) : ?>
                    <?php get_template_part('components/empty-state', null, ['title' => $empty['title'], 'text' => $empty['intro']]); ?>
                    <?php get_template_part('components/card-grid', null, ['cards' => array_map('optelya_study_reading_card', array_slice(OptelyaCatalog::matchingStudies($catalog['studies'], 0, 0, '', ''), 0, OPTELYA_ROW_OF_CARDS)), 'keep_width' => true]); ?>
                    <p><?php get_template_part('components/link', null, ['link' => optelya_contact_link(), 'class' => 'button button--large']); ?></p>
                <?php else : ?>
                    <?php get_template_part('components/card-grid', null, ['cards' => array_map('optelya_study_reading_card', $studies), 'keep_width' => true]); ?>
                    <?php get_template_part('components/pagination', null, ['links' => optelya_study_pagination($page, OptelyaCatalog::studyPages(count($matches)), $query)]); ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php get_template_part('components/contact-block', null, optelya_contact_of(optelya_field('contact', optelya_list_page_id(OptelyaPostType::Study)), '')); ?>
</main>

<?php
get_footer();
