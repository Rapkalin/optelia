<?php

/**
 * Registrations to an event (inc/enums/OptelyaRegistration.php): places
 * left, the state « Complet », how long a registration is kept, the texts of
 * the « demande reçue » e-mail.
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

it('fills the e-mail written in the admin', function (): void {
    expect(OptelyaRegistration::fill('Bonjour {participant}, « {événement} » le {date}. {inconnu}', 'Ada Lovelace', 'Optimus', 'jeudi 14 janvier 2027'))
        ->toBe('Bonjour Ada Lovelace, « Optimus » le jeudi 14 janvier 2027. {inconnu}');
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
