<?php

/**
 * Registrations to an event (inc/enums/OptelyaRegistration.php): places
 * left, the state « Complet », how long a registration is kept, when the
 * reminder leaves, the key of the personal link, the texts of the e-mails.
 */

$enums = OPTELYA_THEME_DIR . 'inc/enums/';
require_once $enums . 'OptelyaContactField.php';
require_once $enums . 'OptelyaContactOutcome.php';
require_once $enums . 'OptelyaContactForm.php';
require_once $enums . 'OptelyaForm.php';
require_once $enums . 'OptelyaEventState.php';
require_once $enums . 'OptelyaEvent.php';
require_once $enums . 'OptelyaRegistration.php';
require_once $enums . 'OptelyaRegistrationStatus.php';
require_once $enums . 'OptelyaPostType.php';
require_once $enums . 'OptelyaCatalogSetting.php';
require_once $enums . 'OptelyaRegistrationMail.php';

function registration_test_days(string $date, string $start, string $end): array
{
    return OptelyaEvent::days([['date' => $date, 'start' => $start, 'end' => $end]]);
}

function registration_test_at(string $at): DateTimeImmutable
{
    return new DateTimeImmutable($at, new DateTimeZone(OptelyaEvent::TIMEZONE));
}

it('counts the places left, none without a limit', function (int $places, int $taken, ?int $remaining): void {
    expect(OptelyaRegistration::remaining($places, $taken))->toBe($remaining);
})->with([
    'no limit' => [0, 12, null],
    'places left' => [20, 2, 18],
    'last one taken' => [2, 2, 0],
    'more taken than places (limit lowered)' => [2, 5, 0],
]);

it('says « Complet » only while registration would be open', function (): void {
    $days = registration_test_days('2027-01-14', '14:00', '17:00');
    $before = registration_test_at('2027-01-10 09:00');

    expect(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_SITE, '', $before, true))->toBe(OptelyaEventState::Full)
        ->and(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_SITE, '', $before, false))->toBe(OptelyaEventState::Open)
        ->and(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_SITE, '2027-01-08', $before, true))->toBe(OptelyaEventState::Closed)
        ->and(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_EXTERNAL, '', $before, true))->toBe(OptelyaEventState::External)
        ->and(OptelyaEvent::state($days, OptelyaEvent::REGISTRATION_SITE, '', registration_test_at('2027-01-14 18:00'), true))->toBe(OptelyaEventState::Ended);
});

it('keeps a registration three months after the end of the event, not a minute more', function (): void {
    $days = [...registration_test_days('2027-01-14', '14:00', '17:00'), ...registration_test_days('2027-01-15', '09:00', '12:00')];

    expect(OptelyaRegistration::isExpired($days, registration_test_at('2027-04-15 11:59')))->toBeFalse()
        ->and(OptelyaRegistration::isExpired($days, registration_test_at('2027-04-15 12:00')))->toBeTrue()
        ->and(OptelyaRegistration::isExpired([], registration_test_at('2030-01-01 00:00')))->toBeFalse();
});

it('fills the e-mail written in the admin, an unknown mark left as typed', function (): void {
    $values = ['participant' => 'Ada Lovelace', 'événement' => 'Optimus', 'date' => 'jeudi 14 janvier 2027', 'accès' => 'Teams', 'annulation' => 'https://example.com/x'];

    expect(OptelyaRegistration::fill('Bonjour {participant}, « {événement} » le {date}, {accès} : {annulation}. {inconnu}', $values))
        ->toBe('Bonjour Ada Lovelace, « Optimus » le jeudi 14 janvier 2027, Teams : https://example.com/x. {inconnu}')
        ->and(array_keys($values))->toBe(array_keys(OptelyaRegistrationMail::PLACEHOLDERS));
});

it('reminds two days before the start, until the end of that day, never on the eve', function (): void {
    $days = [...registration_test_days('2027-01-14', '14:00', '17:00'), ...registration_test_days('2027-01-15', '09:00', '12:00')];

    expect(OptelyaRegistration::isReminderDue($days, registration_test_at('2027-01-12 13:59')))->toBeFalse()
        ->and(OptelyaRegistration::isReminderDue($days, registration_test_at('2027-01-12 14:00')))->toBeTrue()
        ->and(OptelyaRegistration::isReminderDue($days, registration_test_at('2027-01-12 23:59')))->toBeTrue()
        ->and(OptelyaRegistration::isReminderDue($days, registration_test_at('2027-01-13 00:00')))->toBeFalse()
        ->and(OptelyaRegistration::isReminderDue([], registration_test_at('2027-01-12 14:00')))->toBeFalse();
});

it('gives each registration its own key, whatever the case of the address', function (): void {
    $key = OptelyaRegistration::key(12, 'ada@example.com', 'secret');

    expect($key)->toHaveLength(32)
        ->and(OptelyaRegistration::key(12, 'Ada@Example.com', 'secret'))->toBe($key)
        ->and(OptelyaRegistration::key(13, 'ada@example.com', 'secret'))->not->toBe($key)
        ->and(OptelyaRegistration::key(12, 'eve@example.com', 'secret'))->not->toBe($key)
        ->and(OptelyaRegistration::key(12, 'ada@example.com', 'other'))->not->toBe($key);
});

it('writes each e-mail in its own two settings', function (): void {
    $settings = [];

    foreach (OptelyaRegistrationMail::cases() as $mail) {
        $settings = [...$settings, $mail->subject(), $mail->body()];
    }

    expect(array_unique(array_map(static fn(OptelyaCatalogSetting $setting): string => $setting->value, $settings)))->toHaveCount(count(OptelyaRegistrationMail::cases()) * 2);
});

it('asks a registration for name, e-mail, company and an optional job title', function (): void {
    $checked = OptelyaContactForm::validate([
        'contact_name' => 'Ada Lovelace',
        'contact_email' => 'ada@example.com',
        'contact_company' => 'Acme',
        'contact_phone' => 'not asked',
    ], OptelyaForm::Registration);

    expect($checked['invalid'])->toBe([])
        ->and(array_keys($checked['values']))->toBe(['name', 'email', 'company', 'role'])
        ->and(OptelyaContactForm::validate([], OptelyaForm::Registration)['invalid'])->toBe([OptelyaContactField::Name, OptelyaContactField::Email, OptelyaContactField::Company])
        ->and(OptelyaForm::Contact->fields())->not->toContain(OptelyaContactField::Role);
});

it('stores what was typed besides the name, which is the title', function (): void {
    expect(OptelyaRegistration::storedFields())->toBe([OptelyaContactField::Email, OptelyaContactField::Company, OptelyaContactField::Role])
        ->and(OptelyaRegistration::meta('email'))->toStartWith('_');
});

it('ends a registration on its own success, shown to a robot too', function (): void {
    expect(OptelyaForm::Registration->success())->toBe(OptelyaContactOutcome::Registered)
        ->and(OptelyaContactOutcome::Registered->isSuccess())->toBeTrue()
        ->and(OptelyaContactOutcome::Closed->isSuccess())->toBeFalse();
});

it('reads an unknown status as « to confirm »', function (): void {
    expect(OptelyaRegistrationStatus::of('confirmed'))->toBe(OptelyaRegistrationStatus::Confirmed)
        ->and(OptelyaRegistrationStatus::of('anything'))->toBe(OptelyaRegistrationStatus::Pending)
        ->and(OptelyaRegistrationStatus::of(null))->toBe(OptelyaRegistrationStatus::Pending);
});

it('leaves the cancellation to the person: not an action of the list', function (): void {
    expect(OptelyaRegistrationStatus::settable())->toBe([OptelyaRegistrationStatus::Pending, OptelyaRegistrationStatus::Confirmed])
        ->and(OptelyaRegistrationStatus::of('cancelled'))->toBe(OptelyaRegistrationStatus::Cancelled);
});

it('lets each event type the address of its registrations, without a shared list', function (): void {
    $group = static fn(string $name): array => json_decode((string) file_get_contents(OPTELYA_THEME_DIR . "acf-json/group_optelya_{$name}.json"), true)['fields'];
    $recipient = array_values(array_filter($group('event'), static fn(array $field): bool => $field['name'] === 'recipient'))[0];

    expect($recipient['type'])->toBe('email')
        ->and(array_column($group('contact_settings'), 'name'))->toBe(['contact_recipient']);
});
