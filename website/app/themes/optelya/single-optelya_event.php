<?php

/**
 * Event page (template G12): the head, its key facts, the programme of an
 * event on several days, the blocks in the order chosen in the admin
 * (layouts/event/), then how to register — the site's form, the organiser's
 * site, or a request once registration is over — and the next events. The
 * section titles are written once in Événements → Réglages.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$event = optelya_current_event();
$eventId = (int) $event['id'];
$state = optelya_event_state($event);
$sectionClass = optelya_section_classes(true);
$registers = $state === OptelyaEventState::Open;
$external = $state === OptelyaEventState::External ? optelya_event_external_link($event) : null;
$others = optelya_other_events($eventId);
$schedule = optelya_event_schedule($event);
$closed = optelya_heading($state === OptelyaEventState::Ended ? OptelyaCatalogSetting::EventEnded : OptelyaCatalogSetting::EventClosed);
$primary = match (true) {
    $registers => ['label' => __('S’inscrire', 'optelya'), 'url' => OptelyaSection::Contact->anchor(), 'target' => ''],
    $external !== null => $external,
    default => [],
};
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, [
        'breadcrumb' => optelya_catalog_breadcrumb(),
        'eyebrow' => $event['type'],
        'title' => $event['title'],
        'lead' => $event['lead'],
        'primary' => $primary,
        /* translators: %s: event title */
        'media' => optelya_head_media($eventId, __('Visuel de l’événement', 'optelya'), sprintf(__('%s — image à fournir', 'optelya'), $event['title'])),
    ]); ?>

    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/vendor-chips', null, ['vendors' => [optelya_event_vendor($event)], 'tags' => $event['tags'], 'class' => 'event-tags vendor-chips']); ?>
            <?php get_template_part('components/key-facts', null, ['facts' => optelya_event_facts($event)]); ?>
        </div>
    </section>

    <?php if ($schedule !== []) : ?>
        <?php $scheduleHeading = optelya_heading(OptelyaCatalogSetting::EventSchedule); ?>
        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <?php get_template_part('components/section-heading', null, $scheduleHeading); ?>
                <?php get_template_part('components/schedule', null, ['caption' => $scheduleHeading['title'], 'days' => $schedule]); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php optelya_render_blocks(OptelyaPostType::Event, optelya_blocks($eventId), [
        'post_id' => $eventId,
        'name' => $event['title'],
        'section_class' => $sectionClass,
    ]); ?>

    <?php if ($registers) : ?>
        <?php $registration = optelya_heading(OptelyaCatalogSetting::EventRegistration); ?>
        <?php get_template_part('components/contact-block', null, ['title' => $registration['title'], 'lead' => $registration['intro']] + optelya_contact_texts()); ?>
    <?php elseif ($external !== null) : ?>
        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::EventExternal, optelya_event_organizer($event))); ?>
                <p><?php get_template_part('components/link', null, ['link' => $external, 'class' => 'button button--large']); ?></p>
            </div>
        </section>
    <?php else : ?>
        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <?php get_template_part('components/empty-state', null, ['title' => $closed['title'], 'text' => $closed['intro']]); ?>
                <p class="empty-state__action">
                    <?php get_template_part('components/link', null, ['link' => optelya_contact_link(), 'class' => 'button button--large']); ?>
                </p>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($others !== []) : ?>
        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <div class="section__header">
                    <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::EventOthers)); ?>
                    <?php get_template_part('components/link', null, [
                        'link' => ['label' => __('Tous les événements', 'optelya'), 'url' => optelya_list_url(OptelyaPostType::Event), 'target' => ''],
                        'class' => 'text-link',
                    ]); ?>
                </div>
                <?php get_template_part('components/event-grid', null, ['cards' => array_map(static fn(array $event): array => optelya_event_card($event, true), $others)]); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (! $registers && $external === null) : ?>
        <?php get_template_part('components/contact-block', null, optelya_contact_args(optelya_catalog_text(OptelyaCatalogSetting::EventContactTitle), '')); ?>
    <?php endif; ?>
</main>

<?php
get_footer();
