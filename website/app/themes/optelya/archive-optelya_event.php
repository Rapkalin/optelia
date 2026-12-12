<?php

/**
 * Events: the agenda (template G11), the upcoming events on a timeline and
 * the last ones over; at /evenements/tous/ every event of a year (template
 * G13). Texts in Événements → Réglages; the cards come from the events.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$contactTitle = optelya_catalog_text(OptelyaCatalogSetting::EventsContactTitle);
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php if (optelya_is_all_events()) : ?>
        <?php
        $year = optelya_all_events_year();
        $events = optelya_events_of_year($year);
        /* translators: 1: number of events, 2: year */
        $count = sprintf(_n('%1$d événement en %2$d', '%1$d événements en %2$d', count($events), 'optelya'), count($events), $year);
        /* translators: %d: year */
        $yearTitle = sprintf(__('Événements %d', 'optelya'), $year);
        ?>
        <?php get_template_part('components/hero', null, optelya_page_head(OptelyaCatalogSetting::AllEventsHead) + ['breadcrumb' => optelya_catalog_breadcrumb()]); ?>

        <section class="section">
            <div class="section__inner">
                <?php get_template_part('components/year-filter', null, ['years' => optelya_event_years(), 'current' => $year]); ?>
                <p class="year-filter__count"><?php echo esc_html($count); ?></p>
                <h2 class="visually-hidden"><?php echo esc_html($yearTitle); ?></h2>
                <?php get_template_part('components/event-grid', null, ['cards' => array_map(static fn(array $event): array => optelya_event_card($event, true), $events)]); ?>
            </div>
        </section>
    <?php else : ?>
        <?php
        $upcoming = optelya_upcoming_events();
        $past = optelya_past_events();
        $sectionClass = optelya_section_classes();
        $empty = optelya_heading(OptelyaCatalogSetting::EventsEmpty);
        ?>
        <?php get_template_part('components/hero', null, optelya_page_head(OptelyaCatalogSetting::EventsHead) + ['breadcrumb' => optelya_catalog_breadcrumb()]); ?>

        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <?php if ($upcoming !== []) : ?>
                    <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::EventsUpcoming)); ?>
                    <?php get_template_part('components/scroller', null, [
                        'kind' => 'h-timeline',
                        'label' => __('Événements à venir, du plus proche au plus lointain', 'optelya'),
                        'previous' => __('Événements précédents', 'optelya'),
                        'next' => __('Événements suivants', 'optelya'),
                        'item' => 'components/timeline-item',
                        'items' => optelya_timeline_items($upcoming),
                    ]); ?>
                <?php else : ?>
                    <?php get_template_part('components/empty-state', null, ['title' => $empty['title'], 'text' => $empty['intro']]); ?>
                    <p class="empty-state__action">
                        <?php get_template_part('components/link', null, ['link' => optelya_contact_link(), 'class' => 'button button--large']); ?>
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($past !== []) : ?>
            <section class="<?php echo esc_attr($sectionClass()); ?>">
                <div class="section__inner">
                    <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::EventsPast)); ?>
                    <?php get_template_part('components/event-grid', null, ['cards' => array_map(static fn(array $event): array => optelya_event_card($event, true), array_slice($past, 0, OptelyaEvent::PAST_SHOWN))]); ?>
                    <?php if (count($past) > OptelyaEvent::PAST_SHOWN) : ?>
                        <p class="past-more">
                            <?php get_template_part('components/link', null, [
                                'link' => ['label' => optelya_catalog_text(OptelyaCatalogSetting::EventsAllLink), 'url' => optelya_all_events_url(), 'target' => ''],
                                'class' => 'button button--large',
                            ]); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>

    <?php get_template_part('components/contact-block', null, optelya_contact_args($contactTitle, '')); ?>
</main>

<?php
get_footer();
