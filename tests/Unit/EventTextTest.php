<?php

/**
 * OptelyaEventText names the texts written on each event: a field renamed in
 * the JSON, or a case without field or start text, would read nothing.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaEventState.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaEventText.php';
require_once OPTELYA_THEME_DIR . 'inc/seed-catalog-pages-data.php';

/** @return list<string> */
function eventTextFields(): array
{
    $json = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_event.json'), true);
    $labels = array_column($json['fields'], 'label');
    $tab = (int) array_search('Textes de la page', $labels, true);
    $next = (int) array_search('Libellés', $labels, true);

    return array_values(array_filter(array_column(array_slice($json['fields'], $tab + 1, $next - $tab - 1), 'name')));
}

$cases = static fn(): array => array_map(static fn(OptelyaEventText $text): string => $text->value, OptelyaEventText::cases());

it('names exactly the fields of the part « Textes de la page » of an event', function () use ($cases): void {
    expect($cases())->toEqualCanonicalizing(eventTextFields());
});

it('gives every text of a new event a start', function () use ($cases): void {
    expect(array_keys(optelya_event_text_defaults()))->toEqualCanonicalizing($cases());
});

it('keeps none of them in Événements → Réglages', function () use ($cases): void {
    $json = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_event_settings.json'), true);

    expect(array_intersect($cases(), array_column($json['fields'], 'name')))->toBe([]);
});

it('picks the message once registration is over', function (): void {
    expect(OptelyaEventText::closed(OptelyaEventState::Ended))->toBe(OptelyaEventText::Ended)
        ->and(OptelyaEventText::closed(OptelyaEventState::Full))->toBe(OptelyaEventText::Full)
        ->and(OptelyaEventText::closed(OptelyaEventState::Closed))->toBe(OptelyaEventText::Closed);
});
