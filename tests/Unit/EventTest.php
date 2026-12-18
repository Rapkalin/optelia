<?php

/**
 * Dates, hours and their wording on the agenda, the cards and the event page
 * (inc/enums/OptelyaEvent.php), checked against the mockups G11–G13.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaEventState.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaLabel.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaEvent.php';

/**
 * @param list<array{0: string, 1: string, 2: string}> $rows date, start, end
 * @return list<array{date: string, start: string, end: string, label: string}>
 */
function optelya_test_days(array $rows): array
{
    return OptelyaEvent::days(array_map(static fn(array $row): array => ['date' => $row[0], 'start' => $row[1], 'end' => $row[2]], $rows));
}

function optelya_test_now(string $at): DateTimeImmutable
{
    return new DateTimeImmutable($at, new DateTimeZone(OptelyaEvent::TIMEZONE));
}

it('keeps the valid days in date order, whatever the order typed', function (): void {
    $days = OptelyaEvent::days([
        ['date' => '20270317', 'start' => '08:30:00', 'end' => '17:30:00', 'label' => ' Écrire '],
        ['date' => '2027-03-16', 'start' => '09:00', 'end' => '17:30'],
        ['date' => '2027-02-30', 'start' => '09:00', 'end' => '17:30'],
        ['date' => '2027-03-18', 'start' => '12:30', 'end' => '09:00'],
        ['date' => '', 'start' => '09:00', 'end' => '10:00'],
    ]);

    expect($days)->toBe([
        ['date' => '2027-03-16', 'start' => '09:00', 'end' => '17:30', 'label' => ''],
        ['date' => '2027-03-17', 'start' => '08:30', 'end' => '17:30', 'label' => 'Écrire'],
    ]);
});

it('writes hours the French way', function (string $time, string $text): void {
    expect(OptelyaEvent::hour($time))->toBe($text);
})->with([['11:00', '11 h'], ['11:45', '11 h 45'], ['09:05', '9 h 05']]);

it('words a one-day event as the mockups do', function (): void {
    $days = optelya_test_days([['2026-12-10', '11:00', '11:45']]);

    expect(OptelyaEvent::badge($days))->toBe(['day' => '10', 'month' => 'déc. 2026'])
        ->and(OptelyaEvent::dateText($days))->toBe('Jeudi 10 décembre 2026')
        ->and(OptelyaEvent::when($days, 'En ligne', false))->toBe('11 h – 11 h 45 · En ligne')
        ->and(OptelyaEvent::when($days, 'En ligne', true))->toBe('10 déc. 2026 · 11 h – 11 h 45 · En ligne');
});

it('words a multi-day event, its hours differing or not', function (): void {
    $differ = optelya_test_days([['2027-03-16', '09:00', '17:30'], ['2027-03-17', '08:30', '17:30'], ['2027-03-18', '09:00', '12:30']]);
    $same = optelya_test_days([['2026-03-10', '09:00', '17:00'], ['2026-03-12', '09:00', '17:00']]);

    expect(OptelyaEvent::badge($differ))->toBe(['day' => '16–18', 'month' => 'mars 2027'])
        ->and(OptelyaEvent::dateText($differ))->toBe('Du mardi 16 mars au jeudi 18 mars 2027')
        ->and(OptelyaEvent::hours($differ))->toBe('')
        ->and(OptelyaEvent::when($differ, 'Paris', false))->toBe('Horaires selon le jour · Paris')
        ->and(OptelyaEvent::when($same, 'Paris', true))->toBe('10–12 mars 2026 · 9 h – 17 h · Paris');
});

it('names both months, and both years, when the event spans them', function (): void {
    expect(OptelyaEvent::shortDate(optelya_test_days([['2027-03-30', '09:00', '17:00'], ['2027-04-02', '09:00', '17:00']])))->toBe('30 mars – 2 avr. 2027')
        ->and(OptelyaEvent::shortDate(optelya_test_days([['2026-12-30', '09:00', '17:00'], ['2027-01-02', '09:00', '17:00']])))->toBe('30 déc. 2026 – 2 janv. 2027')
        ->and(OptelyaEvent::dateText(optelya_test_days([['2026-12-30', '09:00', '17:00'], ['2027-01-02', '09:00', '17:00']])))->toBe('Du mercredi 30 décembre 2026 au samedi 2 janvier 2027');
});

it('keeps an event on the agenda until its end time, in Paris time', function (): void {
    $days = optelya_test_days([['2026-12-10', '11:00', '11:45']]);

    expect(OptelyaEvent::isPast($days, optelya_test_now('2026-12-10 11:44')))->toBeFalse()
        ->and(OptelyaEvent::isPast($days, optelya_test_now('2026-12-10 11:45')))->toBeTrue()
        ->and(OptelyaEvent::isPast($days, new DateTimeImmutable('2026-12-10 10:44', new DateTimeZone('UTC'))))->toBeFalse()
        ->and(OptelyaEvent::isPast($days, new DateTimeImmutable('2026-12-10 10:45', new DateTimeZone('UTC'))))->toBeTrue();
});

it('closes registration at the start, or after the deadline day', function (): void {
    $days = optelya_test_days([['2026-12-10', '11:00', '11:45']]);

    expect(OptelyaEvent::isOpen($days, '', optelya_test_now('2026-12-10 10:59')))->toBeTrue()
        ->and(OptelyaEvent::isOpen($days, '', optelya_test_now('2026-12-10 11:00')))->toBeFalse()
        ->and(OptelyaEvent::isOpen($days, '20261208', optelya_test_now('2026-12-08 23:59')))->toBeTrue()
        ->and(OptelyaEvent::isOpen($days, '2026-12-08', optelya_test_now('2026-12-09 00:00')))->toBeFalse()
        ->and(OptelyaEvent::deadlineText('2026-12-08'))->toBe('mardi 8 décembre');
});

it('tells where an event stands: ended first, then external, open or closed', function (): void {
    $days = optelya_test_days([['2026-12-10', '11:00', '11:45']]);
    $before = optelya_test_now('2026-12-09 12:00');

    expect(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_SITE, '', $before))->toBe(OptelyaEventState::Open)
        ->and(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_SITE, '2026-12-08', $before))->toBe(OptelyaEventState::Closed)
        ->and(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_EXTERNAL, '2026-12-08', $before))->toBe(OptelyaEventState::External)
        ->and(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_EXTERNAL, '', optelya_test_now('2026-12-10 12:00')))->toBe(OptelyaEventState::Ended);
});

it('adds the events pending review after the published ones, marked, each once', function (): void {
    $published = [7 => ['id' => 7, 'tags' => ['Webinaire']]];
    $pending = [['id' => 7, 'tags' => []], ['id' => 9, 'tags' => ['Formation']], ['id' => 11]];

    expect(OptelyaEvent::withPending($published, $pending, 'En attente'))->toBe([
        ['id' => 7, 'tags' => ['Webinaire']],
        ['tags' => ['En attente', 'Formation'], 'id' => 9],
        ['tags' => ['En attente'], 'id' => 11],
    ]);
});
