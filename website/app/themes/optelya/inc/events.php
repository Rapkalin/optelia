<?php

/**
 * Events: the agenda (G11), every event year by year (G13) and an event's
 * page (G12). Dates and their wording: OptelyaEvent, without WordPress.
 * The events are read from the cached catalogue (optelya_catalog()).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/** Query variable of the page of every event (/evenements/tous/). */
const OPTELYA_ALL_EVENTS_VAR = 'optelya_all_events';
const OPTELYA_ALL_EVENTS_PATH = 'tous';

function optelya_register_all_events_page(): void
{
    add_rewrite_rule(
        '^' . OptelyaPostType::Event->slug() . '/' . OPTELYA_ALL_EVENTS_PATH . '/?$',
        'index.php?post_type=' . OptelyaPostType::Event->value . '&' . OPTELYA_ALL_EVENTS_VAR . '=1',
        'top',
    );
}
add_action('init', 'optelya_register_all_events_page');

/**
 * @param list<string> $vars
 * @return list<string>
 */
function optelya_all_events_query_vars(array $vars): array
{
    return [...$vars, OPTELYA_ALL_EVENTS_VAR, OptelyaEvent::YEAR_PARAMETER];
}
add_filter('query_vars', 'optelya_all_events_query_vars');

function optelya_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone(OptelyaEvent::TIMEZONE));
}

/**
 * Every published event, from the first to start; in the agenda's preview,
 * those pending review too.
 *
 * @return list<array<string, mixed>> See optelya_catalog()['events'].
 */
function optelya_events(): array
{
    $events = optelya_is_agenda_preview()
        ? OptelyaEvent::withPending(optelya_catalog()['events'], optelya_pending_events(), __('En attente de relecture', 'optelya'))
        : array_values(optelya_catalog()['events']);
    usort($events, static fn(array $a, array $b): int => OptelyaEvent::startsAt($a['days']) <=> OptelyaEvent::startsAt($b['days']));

    return $events;
}

/**
 * The agenda and its lists as they will be once the events pending review are
 * published: for whoever can edit pages, never cached nor indexed. Opened from
 * an event pending review, or by « Prévisualiser » on the page « Événements »,
 * whose address is the list's (WordPress adds `preview` or `preview_id`).
 */
function optelya_is_agenda_preview(): bool
{
    return is_post_type_archive(OptelyaPostType::Event->value)
        && array_intersect_key($_GET, [OptelyaEvent::PREVIEW_PARAMETER => 1, 'preview' => 1, 'preview_id' => 1]) !== []
        && current_user_can('edit_pages');
}

/**
 * The events pending review the current user can edit, dated, linked to their
 * preview.
 *
 * @return list<array<string, mixed>>
 */
function optelya_pending_events(): array
{
    $ids = get_posts(['post_type' => OptelyaPostType::Event->value, 'post_status' => 'pending', 'numberposts' => -1, 'fields' => 'ids']);
    $editable = array_filter(array_map('intval', $ids), static fn(int $id): bool => current_user_can('edit_post', $id));
    $events = array_map(static fn(int $id): array => ['url' => (string) get_preview_post_link($id)] + optelya_event($id), $editable);

    return array_values(array_filter($events, static fn(array $event): bool => $event['days'] !== []));
}

/**
 * @param array<string, bool|string> $robots
 * @return array<string, bool|string>
 */
function optelya_agenda_preview_robots(array $robots): array
{
    return optelya_is_agenda_preview() ? wp_robots_no_robots($robots) : $robots;
}
add_filter('wp_robots', 'optelya_agenda_preview_robots');

/**
 * On an event pending review, the link to the agenda that shows it.
 */
function optelya_agenda_preview_link(WP_Post $post): void
{
    if ($post->post_type !== OptelyaPostType::Event->value || $post->post_status !== 'pending') {
        return;
    }

    $url = add_query_arg(OptelyaEvent::PREVIEW_PARAMETER, '1', (string) get_post_type_archive_link(OptelyaPostType::Event->value));
    printf('<div class="misc-pub-section"><a href="%s" target="_blank" rel="noopener">%s</a></div>', esc_url($url), esc_html__('Voir dans l’agenda (aperçu)', 'optelya'));
}
add_action('post_submitbox_misc_actions', 'optelya_agenda_preview_link');

/**
 * The agenda: the events not over yet, the next one first.
 *
 * @return list<array<string, mixed>>
 */
function optelya_upcoming_events(): array
{
    $now = optelya_now();

    return array_values(array_filter(optelya_events(), static fn(array $event): bool => ! OptelyaEvent::isPast($event['days'], $now)));
}

/**
 * The events over, the latest first.
 *
 * @return list<array<string, mixed>>
 */
function optelya_past_events(): array
{
    $now = optelya_now();

    return array_reverse(array_values(array_filter(optelya_events(), static fn(array $event): bool => OptelyaEvent::isPast($event['days'], $now))));
}

/**
 * The years with an event, the latest first.
 *
 * @return list<int>
 */
function optelya_event_years(): array
{
    $years = array_values(array_unique(array_map(static fn(array $event): int => OptelyaEvent::year($event['days']), optelya_events())));
    rsort($years);

    return $years;
}

function optelya_is_all_events(): bool
{
    return is_post_type_archive(OptelyaPostType::Event->value) && get_query_var(OPTELYA_ALL_EVENTS_VAR) !== '';
}

/** The year shown without parameter: the current one, else the latest with an event. */
function optelya_default_events_year(): int
{
    $years = optelya_event_years();
    $current = (int) optelya_now()->format('Y');

    return in_array($current, $years, true) ? $current : ($years[0] ?? 0);
}

/** The year shown on the page of every event; 0 when the year asked has none. */
function optelya_all_events_year(): int
{
    $asked = get_query_var(OptelyaEvent::YEAR_PARAMETER);
    // ?annee[]=… arrives as an array.
    $asked = is_string($asked) ? $asked : '-';

    if ($asked === '') {
        return optelya_default_events_year();
    }

    return ctype_digit($asked) && in_array((int) $asked, optelya_event_years(), true) ? (int) $asked : 0;
}

/**
 * Address of the page of every event; the default year has no parameter, so
 * one page has one address.
 */
function optelya_all_events_url(int $year = 0): string
{
    $url = trailingslashit((string) get_post_type_archive_link(OptelyaPostType::Event->value)) . OPTELYA_ALL_EVENTS_PATH . '/';

    $url = optelya_is_agenda_preview() ? add_query_arg(OptelyaEvent::PREVIEW_PARAMETER, '1', $url) : $url;

    return $year === 0 || $year === optelya_default_events_year() ? $url : add_query_arg(OptelyaEvent::YEAR_PARAMETER, $year, $url);
}

/**
 * The events of a year, the latest first.
 *
 * @return list<array<string, mixed>>
 */
function optelya_events_of_year(int $year): array
{
    return array_reverse(array_values(array_filter(optelya_events(), static fn(array $event): bool => OptelyaEvent::year($event['days']) === $year)));
}

/** A year without event, or a page of every event without any, answers 404. */
function optelya_refuse_unknown_year(): void
{
    if (optelya_is_all_events() && optelya_all_events_year() === 0) {
        optelya_force_404();
    }
}
add_action('template_redirect', 'optelya_refuse_unknown_year', 2);

/**
 * The event of the current page, as the catalogue has it; empty while not
 * published (a preview).
 *
 * @return array<string, mixed>
 */
function optelya_current_event(): array
{
    return optelya_event((int) get_queried_object_id());
}

/**
 * An event as the catalogue has it; read from the post while not published.
 *
 * @return array<string, mixed>
 */
function optelya_event(int $id): array
{
    return optelya_catalog()['events'][$id] ?? ['id' => $id, 'title' => get_the_title($id), 'url' => (string) get_permalink($id)] + optelya_event_fields($id);
}

/**
 * The fields of an event, as the catalogue keeps them.
 *
 * @return array{type: string, lead: string, vendor: int, tags: list<string>, days: list<array{date: string, start: string, end: string, label: string}>, place: string, place_details: string, registration: string, registration_url: string, organizer: string, deadline: string, places: int}
 */
function optelya_event_fields(int $id): array
{
    $text = static fn(string $name): string => optelya_text(optelya_field($name, $id));
    $tags = get_the_terms($id, OptelyaTaxonomy::EventTag->value);

    return [
        'type' => $text('type'),
        'lead' => $text('lead'),
        'vendor' => (int) optelya_field('vendor', $id),
        'tags' => is_array($tags) ? array_values(array_map(static fn(WP_Term $term): string => $term->name, $tags)) : [],
        'days' => OptelyaEvent::days(optelya_field('days', $id)),
        'place' => $text('place'),
        'place_details' => $text('place_details'),
        'registration' => $text('registration'),
        'registration_url' => $text('registration_url'),
        'organizer' => $text('organizer'),
        'deadline' => $text('deadline'),
        'places' => (int) optelya_field('places', $id),
    ];
}

/** An event page without any valid day has nothing to show: 404. */
function optelya_refuse_undated_event(): void
{
    if (is_singular(OptelyaPostType::Event->value) && optelya_current_event()['days'] === []) {
        optelya_force_404();
    }
}
add_action('template_redirect', 'optelya_refuse_undated_event', 2);

/**
 * An event's state (open, closed, over) is read at the time of the visit: the
 * page cache would keep « S'inscrire » for hours after the deadline. Events
 * pages are not cached; the catalogue behind them still is.
 */
function optelya_do_not_cache_events(): void
{
    if ((is_post_type_archive(OptelyaPostType::Event->value) || is_singular(OptelyaPostType::Event->value)) && ! defined('DONOTCACHEPAGE')) {
        define('DONOTCACHEPAGE', true);
    }
}
add_action('template_redirect', 'optelya_do_not_cache_events');

/**
 * Each day ends after it starts: a day typed otherwise is refused on saving,
 * not dropped silently (the event would answer 404).
 */
function optelya_validate_event_days(mixed $valid, mixed $value): mixed
{
    if ($valid !== true || ! is_array($value)) {
        return $valid;
    }

    foreach ($value as $row) {
        $start = (string) ($row['field_optelya_event_day_start'] ?? '');
        $end = (string) ($row['field_optelya_event_day_end'] ?? '');

        if ($start !== '' && $end !== '' && $end <= $start) {
            return __('Chaque journée doit finir après son début (heure de Paris, le même jour).', 'optelya');
        }
    }

    return $valid;
}
add_filter('acf/validate_value/key=field_optelya_event_days', 'optelya_validate_event_days', 10, 2);

/**
 * @param array<string, mixed> $event
 */
function optelya_event_state(array $event): OptelyaEventState
{
    return OptelyaEvent::state($event['days'], $event['registration'], $event['deadline'], optelya_now(), optelya_event_remaining($event) === 0);
}

/**
 * Places left, null without a limit. Read at the time of the visit, never
 * from the catalogue's cache.
 *
 * @param array<string, mixed> $event
 */
function optelya_event_remaining(array $event): ?int
{
    return OptelyaRegistration::remaining($event['places'], optelya_registrations_taken()[$event['id']] ?? 0);
}

/**
 * « 18 places restantes », '' without a limit.
 *
 * @param array<string, mixed> $event
 */
function optelya_event_places_text(array $event): string
{
    $remaining = optelya_event_remaining($event);

    return match ($remaining) {
        null => '',
        0 => optelya_label(OptelyaLabel::Full),
        /* translators: %d: places left */
        default => optelya_label($remaining > 1 ? OptelyaLabel::PlaceMany : OptelyaLabel::PlaceOne, ['n' => $remaining]),
    };
}

/**
 * Above the registration form: « 18 places restantes, inscriptions jusqu'au
 * mardi 8 décembre. », '' with neither.
 *
 * @param array<string, mixed> $event
 */
function optelya_event_availability(array $event): string
{
    $deadline = OptelyaEvent::deadlineText($event['deadline']);
    /* translators: %s: last day to register, « mardi 8 décembre » */
    $until = $deadline !== '' ? optelya_label(OptelyaLabel::FormUntil, ['date' => $deadline]) : '';
    $text = implode(', ', array_filter([optelya_event_places_text($event), $until]));

    return $text !== '' ? mb_ucfirst($text) . '.' : '';
}

/**
 * Name of the vendor an event is about, '' without one.
 *
 * @param array<string, mixed> $event
 */
function optelya_event_vendor(array $event): string
{
    return (string) (optelya_catalog()['vendors'][$event['vendor']]['title'] ?? '');
}

/**
 * The vendor's label of an event, a link to the vendor's page once it is
 * built (decided on 14/12/2026).
 *
 * @param array<string, mixed> $event
 * @return array{label: string, url: string}
 */
function optelya_event_vendor_chip(array $event): array
{
    $vendor = optelya_catalog()['vendors'][$event['vendor']] ?? [];

    return ['label' => (string) ($vendor['title'] ?? ''), 'url' => optelya_built_url(OptelyaPostType::Vendor, (string) ($vendor['url'] ?? ''))];
}

/**
 * Who takes the registrations of an event registered elsewhere: the name
 * typed, else its vendor.
 *
 * @param array<string, mixed> $event
 */
function optelya_event_organizer(array $event): string
{
    $organizer = $event['organizer'] !== '' ? $event['organizer'] : optelya_event_vendor($event);

    return $organizer !== '' ? $organizer : optelya_label(OptelyaLabel::Organizer);
}

/**
 * « S'inscrire sur le site de FunctionBay », the external registration link.
 *
 * @param array<string, mixed> $event
 * @return array{label: string, url: string, target: string}
 */
function optelya_event_external_link(array $event): array
{
    return [
        /* translators: %s: organiser of the event */
        'label' => optelya_label(OptelyaLabel::RegisterExternal, ['organisateur' => optelya_event_organizer($event)]),
        'url' => $event['registration_url'],
        'target' => '_blank',
    ];
}

/**
 * An event as components/card.php takes it. Away from the agenda its date
 * comes first; an event over is not linked (27/11/2026, decision 25).
 *
 * @param array<string, mixed> $event
 * @return array<string, mixed>
 */
function optelya_event_card(array $event, bool $dated): array
{
    $state = optelya_event_state($event);
    $deadline = OptelyaEvent::deadlineText($event['deadline']);
    $card = [
        'vendors' => [optelya_event_vendor_chip($event)],
        'tags' => $event['tags'],
        'when' => OptelyaEvent::when($event['days'], $event['place'], $dated, optelya_label_text(OptelyaLabel::CardByDay)),
        'eyebrow' => $event['type'],
        'title' => $event['title'],
        'text' => $event['lead'],
    ];

    return $state === OptelyaEventState::Ended ? $card : $card + [
        'status' => match ($state) {
            /* translators: %s: organiser of the event */
            OptelyaEventState::External => optelya_label(OptelyaLabel::CardExternal, ['organisateur' => optelya_event_organizer($event)]),
            OptelyaEventState::Closed => optelya_label(OptelyaLabel::CardClosed),
            default => optelya_event_places_text($event),
        },
        /* translators: %s: last day to register, « mardi 8 décembre » */
        'source' => $state === OptelyaEventState::Open && $deadline !== '' ? optelya_label(OptelyaLabel::CardUntil, ['date' => $deadline]) : '',
        'link' => [
            'label' => $state === OptelyaEventState::Open ? optelya_label(OptelyaLabel::Register) : optelya_label(OptelyaLabel::ViewEvent),
            'url' => $event['url'],
            'target' => '',
        ],
    ];
}

/**
 * The agenda's timeline: each event under its date.
 *
 * @param list<array<string, mixed>> $events
 * @return list<array<string, mixed>>
 */
function optelya_timeline_items(array $events): array
{
    return array_map(static fn(array $event): array => [
        'datetime' => OptelyaEvent::startsAt($event['days'])->format('Y-m-d\TH:i'),
        'badge' => OptelyaEvent::badge($event['days']),
        'card' => optelya_event_card($event, false),
    ], $events);
}

/**
 * Key facts of an event's page (components/key-facts.php).
 *
 * @param array<string, mixed> $event
 * @return list<array{term: string, detail: string}>
 */
function optelya_event_facts(array $event): array
{
    $days = $event['days'];
    $hours = OptelyaEvent::hours($days);
    $deadline = OptelyaEvent::deadlineText($event['deadline']);
    $state = optelya_event_state($event);
    $places = in_array($state, [OptelyaEventState::Open, OptelyaEventState::Full], true) ? optelya_event_places_text($event) : '';

    $facts = [
        ['term' => count($days) > 1 ? optelya_label(OptelyaLabel::FactDates) : optelya_label(OptelyaLabel::FactDate), 'detail' => OptelyaEvent::dateText($days)],
        [
            'term' => optelya_label(OptelyaLabel::FactHours),
            /* translators: %s: « 11 h – 11 h 45 » */
            'detail' => $hours !== '' ? optelya_label(OptelyaLabel::FactParis, ['horaires' => $hours]) : optelya_label(OptelyaLabel::FactByDay),
        ],
        ['term' => optelya_label(OptelyaLabel::FactPlace), 'detail' => implode(' · ', array_filter([$event['place'], $event['place_details']]))],
    ];

    if ($places !== '') {
        $facts[] = ['term' => optelya_label(OptelyaLabel::FactPlaces), 'detail' => $places];
    }

    // Full: « Places : Complet » says it all (mockup complet.html).
    return $state === OptelyaEventState::Full ? $facts : [
        ...$facts,
        [
            'term' => optelya_label(OptelyaLabel::FactRegistration),
            'detail' => match ($state) {
                /* translators: %s: organiser of the event */
                OptelyaEventState::External => optelya_label(OptelyaLabel::FactExternal, ['organisateur' => optelya_event_organizer($event)]),
                /* translators: %s: last day to register */
                OptelyaEventState::Open => $deadline !== '' ? optelya_label(OptelyaLabel::FactUntil, ['date' => $deadline]) : optelya_label(OptelyaLabel::FactUntilStart),
                OptelyaEventState::Closed => optelya_label(OptelyaLabel::FactClosed),
                OptelyaEventState::Ended => optelya_label(OptelyaLabel::FactEnded),
            },
        ],
    ];
}

/**
 * One row per day, for an event on several days (components/schedule.php).
 *
 * @param array<string, mixed> $event
 * @return list<array{day: string, start: string, end: string, start_time: string, end_time: string, label: string}>
 */
function optelya_event_schedule(array $event): array
{
    return count($event['days']) < 2 ? [] : array_map(static fn(array $day): array => [
        'day' => mb_ucfirst(OptelyaEvent::longDate(new DateTimeImmutable($day['date'], new DateTimeZone(OptelyaEvent::TIMEZONE)))),
        'start' => OptelyaEvent::hour($day['start']),
        'end' => OptelyaEvent::hour($day['end']),
        'start_time' => $day['date'] . 'T' . $day['start'],
        'end_time' => $day['date'] . 'T' . $day['end'],
        'label' => $day['label'],
    ], $event['days']);
}

/**
 * The events shown under an event: the next ones, itself left out.
 *
 * @return list<array<string, mixed>>
 */
function optelya_other_events(int $eventId): array
{
    return array_slice(array_values(array_filter(optelya_upcoming_events(), static fn(array $event): bool => $event['id'] !== $eventId)), 0, OPTELYA_ROW_OF_CARDS);
}

/**
 * A text of the event page, written on the event.
 */
function optelya_event_text(OptelyaEventText $text, int $eventId): string
{
    return optelya_text(optelya_field($text->value, $eventId));
}

/**
 * Title and intro of a section of the event page, written on the event.
 *
 * @return array{title: string, intro: string}
 */
function optelya_event_heading(OptelyaEventText $text, int $eventId, string $name = ''): array
{
    return optelya_heading_of(optelya_field($text->value, $eventId), $name);
}

/**
 * A new event starts with the texts of the page and the address of its
 * registrations filled in (decided on 14/12/2026: nothing shared, every page
 * written on its own).
 */
function optelya_prefill_event_texts(int $postId, WP_Post $post, bool $update): void
{
    if ($update || $post->post_type !== OptelyaPostType::Event->value || ! function_exists('update_field')) {
        return;
    }

    foreach (optelya_event_text_defaults() as $name => $value) {
        update_field($name, $value, $postId);
    }

    update_post_meta($postId, 'recipient', optelya_contact_recipient());
    update_post_meta($postId, '_recipient', OPTELYA_EVENT_RECIPIENT_FIELD);
}
add_action('wp_insert_post', 'optelya_prefill_event_texts', 10, 3);
