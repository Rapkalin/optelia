<?php

/**
 * Event rules that need no WordPress: dates, hours and their French wording,
 * all deduced from the days typed in the admin (one row per day: date, start,
 * end, optional title). PURE, hence tests/Unit/EventTest.php. The glue is
 * inc/events.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

final class OptelyaEvent
{
    /** Hours are typed and shown in Paris time. */
    public const string TIMEZONE = 'Europe/Paris';

    /** Past events on the agenda before « see every event ». */
    public const int PAST_SHOWN = 4;

    /** How the visitor registers: the site's form, or the organiser's site. */
    public const string REGISTRATION_SITE = 'site';
    public const string REGISTRATION_EXTERNAL = 'external';

    /** Address parameter of the year on the page of every event (?annee=2026). */
    public const string YEAR_PARAMETER = 'annee';

    /** Address parameter of the agenda's preview, with the events pending review (?apercu=1). */
    public const string PREVIEW_PARAMETER = 'apercu';

    private const array WEEKDAYS = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
    private const array MONTHS = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    private const array SHORT_MONTHS = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

    /**
     * The days of an event, valid ones only, in date order. ACF gives the
     * date as 2026-12-10 (or 20261210 as stored) and hours as 11:00(:00).
     *
     * @return list<array{date: string, start: string, end: string, label: string}>
     */
    public static function days(mixed $rows): array
    {
        $days = [];

        foreach (is_array($rows) ? $rows : [] as $row) {
            $date = self::date((string) ($row['date'] ?? ''));
            $start = self::time((string) ($row['start'] ?? ''));
            $end = self::time((string) ($row['end'] ?? ''));

            if ($date === '' || $start === '' || $end === '' || $end <= $start) {
                continue;
            }

            $days[] = ['date' => $date, 'start' => $start, 'end' => $end, 'label' => trim((string) ($row['label'] ?? ''))];
        }

        usort($days, static fn(array $a, array $b): int => [$a['date'], $a['start']] <=> [$b['date'], $b['start']]);

        return $days;
    }

    /**
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function startsAt(array $days): DateTimeImmutable
    {
        return self::at($days[0]['date'], $days[0]['start']);
    }

    /**
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function endsAt(array $days): DateTimeImmutable
    {
        $last = $days[array_key_last($days)];

        return self::at($last['date'], $last['end']);
    }

    /**
     * On the agenda until its end time (27/11/2026), then among the past ones.
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function isPast(array $days, DateTimeImmutable $now): bool
    {
        return self::endsAt($days) <= $now;
    }

    /**
     * Registration closes at the latest when the event starts, earlier at the
     * end of its deadline day.
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function isOpen(array $days, string $deadline, DateTimeImmutable $now): bool
    {
        $deadline = self::date($deadline);

        return $now < self::startsAt($days) && ($deadline === '' || $now < self::at($deadline, '00:00')->modify('+1 day'));
    }

    /**
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function state(array $days, string $registration, string $deadline, DateTimeImmutable $now, bool $full = false): OptelyaEventState
    {
        return match (true) {
            self::isPast($days, $now) => OptelyaEventState::Ended,
            $registration === self::REGISTRATION_EXTERNAL => OptelyaEventState::External,
            self::isOpen($days, $deadline, $now) => $full ? OptelyaEventState::Full : OptelyaEventState::Open,
            default => OptelyaEventState::Closed,
        };
    }

    /** « 11 h », « 11 h 45 ». */
    public static function hour(string $time): string
    {
        [$hour, $minute] = array_map('intval', explode(':', $time));

        return $hour . ' h' . ($minute > 0 ? sprintf(' %02d', $minute) : '');
    }

    /**
     * « 11 h – 11 h 45 » when every day keeps the same hours, '' when they
     * differ (the page shows the programme, the card « Horaires selon le jour »).
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function hours(array $days): string
    {
        $distinct = array_unique(array_map(static fn(array $day): string => $day['start'] . '-' . $day['end'], $days));

        return count($distinct) === 1 ? self::hour($days[0]['start']) . ' – ' . self::hour($days[0]['end']) : '';
    }

    /**
     * The days, short: « 10 déc. 2026 », « 16–18 mars 2027 », « 30 mars – 2 avr. 2027 ».
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function shortDate(array $days): string
    {
        ['day' => $day, 'month' => $month] = self::badge($days);

        return $day . ' ' . $month;
    }

    /**
     * The date above a card of the agenda: the day(s) in large, the month and
     * year in small.
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     * @return array{day: string, month: string}
     */
    public static function badge(array $days): array
    {
        $start = self::startsAt($days);
        $end = self::endsAt($days);
        $month = self::SHORT_MONTHS[(int) $end->format('n') - 1] . ' ' . $end->format('Y');

        $day = match (true) {
            $start->format('Y-m-d') === $end->format('Y-m-d') => $start->format('j'),
            $start->format('Y-m') === $end->format('Y-m') => $start->format('j') . '–' . $end->format('j'),
            $start->format('Y') === $end->format('Y') => $start->format('j') . ' ' . self::SHORT_MONTHS[(int) $start->format('n') - 1] . ' – ' . $end->format('j'),
            default => $start->format('j') . ' ' . self::SHORT_MONTHS[(int) $start->format('n') - 1] . ' ' . $start->format('Y') . ' – ' . $end->format('j'),
        };

        return ['day' => $day, 'month' => $month];
    }

    /** « jeudi 10 décembre 2026 » (« jeudi 10 décembre » without the year). */
    public static function longDate(DateTimeImmutable $date, bool $withYear = true): string
    {
        return self::WEEKDAYS[(int) $date->format('N') - 1] . ' ' . $date->format('j') . ' ' . self::MONTHS[(int) $date->format('n') - 1] . ($withYear ? ' ' . $date->format('Y') : '');
    }

    /**
     * The date of the key facts: « Jeudi 10 décembre 2026 », « Du mardi 16 mars au jeudi 18 mars 2027 ».
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function dateText(array $days): string
    {
        $start = self::startsAt($days);
        $end = self::endsAt($days);

        if ($start->format('Y-m-d') === $end->format('Y-m-d')) {
            return mb_ucfirst(self::longDate($start));
        }

        /* translators: 1: first day, 2: last day */
        return sprintf(__('Du %1$s au %2$s', 'optelya'), self::longDate($start, $start->format('Y') !== $end->format('Y')), self::longDate($end));
    }

    /** « mardi 8 décembre »: the last day to register. */
    public static function deadlineText(string $deadline): string
    {
        $deadline = self::date($deadline);

        return $deadline === '' ? '' : self::longDate(self::at($deadline, '00:00'), false);
    }

    /**
     * When and where, on a card: « 11 h – 11 h 45 · En ligne », preceded by
     * the date away from the agenda (« 17 déc. 2026 · 14 h – 17 h · Paris »).
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function when(array $days, string $place, bool $dated, ?string $byDay = null): string
    {
        $hours = self::hours($days);

        return implode(' · ', array_filter([
            $dated ? self::shortDate($days) : '',
            $hours !== '' ? $hours : $byDay ?? OptelyaLabel::CardByDay->default(),
            $place,
        ]));
    }

    /**
     * Year of an event: the year it starts.
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function year(array $days): int
    {
        return (int) self::startsAt($days)->format('Y');
    }

    private static function at(string $date, string $time): DateTimeImmutable
    {
        return new DateTimeImmutable($date . ' ' . $time, new DateTimeZone(self::TIMEZONE));
    }

    /** 2026-12-10 from 2026-12-10 or 20261210, '' when not a real date. */
    private static function date(string $value): string
    {
        $value = trim($value);
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $value) ?: DateTimeImmutable::createFromFormat('!Ymd', $value);

        return $parsed !== false && in_array($parsed->format('Y-m-d'), [$value, substr($value, 0, 4) . '-' . substr($value, 4, 2) . '-' . substr($value, 6, 2)], true) ? $parsed->format('Y-m-d') : '';
    }

    /** 11:00 from 11:00 or 11:00:00, '' when not an hour of the day. */
    private static function time(string $value): string
    {
        return preg_match('/^([01]\d|2[0-3]):([0-5]\d)(:[0-5]\d)?$/', trim($value), $matches) === 1 ? $matches[1] . ':' . $matches[2] : '';
    }

    /**
     * The published events, then those pending review not among them, each
     * marked by a first tag.
     *
     * @param array<array<string, mixed>> $published
     * @param list<array<string, mixed>>  $pending
     * @return list<array<string, mixed>>
     */
    public static function withPending(array $published, array $pending, string $pendingTag): array
    {
        $ids = array_column($published, 'id');
        $marked = array_map(
            static fn(array $event): array => ['tags' => [$pendingTag, ...(array) ($event['tags'] ?? [])]] + $event,
            array_filter($pending, static fn(array $event): bool => ! in_array($event['id'] ?? null, $ids, true)),
        );

        return [...array_values($published), ...array_values($marked)];
    }
}
