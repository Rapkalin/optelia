<?php

/**
 * Event page (template G12): the head, its key facts, the programme of an
 * event on several days, the blocks in the order chosen in the admin
 * (layouts/event/), then how to register — the site's form (inc/registrations.php),
 * the organiser's site, or a request once registration is over or full — and
 * the next events. Every title and message is written on the event.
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
$closed = optelya_event_heading(OptelyaEventText::closed($state), $eventId);
// Back from a registration: its acknowledgement replaces the form, even if it took the last place.
$received = optelya_contact_state()['outcome'] === OptelyaContactOutcome::Registered;
// The closing contact block too: after taking the last place, one #expert, one status.
$asksExpert = ! $registers && $external === null && ! $received;
$primary = match (true) {
    $registers => ['label' => optelya_label(OptelyaLabel::Register), 'url' => OptelyaSection::Contact->anchor(), 'target' => ''],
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

    <?php if (! optelya_field('hide_facts', $eventId)) : ?>
        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <?php get_template_part('components/vendor-chips', null, ['vendors' => [optelya_event_vendor_chip($event)], 'tags' => $event['tags'], 'class' => 'event-tags vendor-chips']); ?>
                <?php get_template_part('components/key-facts', null, ['facts' => optelya_event_facts($event)]); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($schedule !== []) : ?>
        <?php $scheduleHeading = optelya_event_heading(OptelyaEventText::Schedule, $eventId); ?>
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

    <?php if ($received) : ?>
        <?php $receivedHeading = optelya_event_heading(OptelyaEventText::Received, $eventId); ?>
        <section id="<?php echo esc_attr(OptelyaSection::Contact->value); ?>" class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner" id="<?php echo esc_attr(OptelyaContactForm::STATUS_ANCHOR); ?>" tabindex="-1" role="status">
                <?php get_template_part('components/empty-state', null, ['title' => $receivedHeading['title'], 'text' => $receivedHeading['intro']]); ?>
                <p class="empty-state__action">
                    <?php get_template_part('components/link', null, [
                        'link' => ['label' => optelya_label(OptelyaLabel::OtherEvents), 'url' => optelya_list_url(OptelyaPostType::Event), 'target' => ''],
                        'class' => 'button button--large',
                    ]); ?>
                </p>
            </div>
        </section>
    <?php elseif ($registers) : ?>
        <?php $registration = optelya_event_heading(OptelyaEventText::Registration, $eventId); ?>
        <?php get_template_part('components/contact-block', null, [
            'form' => OptelyaForm::Registration,
            'title' => $registration['title'],
            'lead' => trim(optelya_event_availability($event) . ' ' . $registration['intro']),
            'steps' => optelya_registration_steps($eventId),
            'notice' => optelya_event_text(OptelyaEventText::RegistrationNotice, $eventId),
            'consent' => optelya_event_text(OptelyaEventText::RegistrationConsent, $eventId),
        ]); ?>
    <?php elseif ($external !== null) : ?>
        <section class="<?php echo esc_attr($sectionClass()); ?>">
            <div class="section__inner">
                <?php get_template_part('components/section-heading', null, optelya_event_heading(OptelyaEventText::External, $eventId, optelya_event_organizer($event))); ?>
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
                    <?php get_template_part('components/section-heading', null, optelya_event_heading(OptelyaEventText::Others, $eventId)); ?>
                    <?php get_template_part('components/link', null, [
                        'link' => ['label' => optelya_label(OptelyaLabel::AllEvents), 'url' => optelya_list_url(OptelyaPostType::Event), 'target' => ''],
                        'class' => 'text-link',
                    ]); ?>
                </div>
                <?php get_template_part('components/event-grid', null, ['cards' => array_map(static fn(array $event): array => optelya_event_card($event, true), $others)]); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($asksExpert) : ?>
        <?php get_template_part('components/contact-block', null, optelya_contact_of(optelya_field(OptelyaEventText::Contact->value, $eventId), '')); ?>
    <?php endif; ?>
</main>

<?php
get_footer();
