<?php

/**
 * What the forms leave on the site (inc/enums/OptelyaPersonalData.php): how
 * long it stays, what the search of Contact → Données personnelles finds.
 */

$enums = OPTELYA_THEME_DIR . 'inc/enums/';
require_once $enums . 'OptelyaEventState.php';
require_once $enums . 'OptelyaEvent.php';
require_once $enums . 'OptelyaContactField.php';
require_once $enums . 'OptelyaContactOutcome.php';
require_once $enums . 'OptelyaContactForm.php';
require_once $enums . 'OptelyaForm.php';
require_once $enums . 'OptelyaRegistration.php';
require_once $enums . 'OptelyaPersonalData.php';

it('keeps a contact request three months after it was sent', function (): void {
    $sent = new DateTimeImmutable('2026-12-14 10:00', new DateTimeZone('Europe/Paris'));

    expect(OptelyaPersonalData::contactErasedAt($sent)->format('Y-m-d H:i'))->toBe('2027-03-14 10:00');
});

it('keeps a registration three months after the end of the event, as the purge does', function (): void {
    $days = [['date' => '2027-01-20', 'start' => '09:00', 'end' => '17:00', 'label' => ''], ['date' => '2027-01-21', 'start' => '09:00', 'end' => '12:30', 'label' => '']];
    $erasedAt = OptelyaPersonalData::registrationErasedAt($days);

    expect($erasedAt?->format('Y-m-d H:i'))->toBe('2027-04-21 12:30')
        ->and(OptelyaRegistration::isExpired($days, $erasedAt->modify('-1 minute')))->toBeFalse()
        ->and(OptelyaRegistration::isExpired($days, $erasedAt))->toBeTrue()
        ->and(OptelyaPersonalData::registrationErasedAt([]))->toBeNull();
});

it('finds a line by e-mail, name or page, whatever the case', function (): void {
    $row = ['name' => 'Claire Martin', 'email' => 'claire.martin@exemple.fr', 'page' => 'Optimus : premiers pas'];

    expect(OptelyaPersonalData::matches($row, 'CLAIRE.martin@'))->toBeTrue()
        ->and(OptelyaPersonalData::matches($row, 'martin'))->toBeTrue()
        ->and(OptelyaPersonalData::matches($row, 'optimus'))->toBeTrue()
        ->and(OptelyaPersonalData::matches($row, ' '))->toBeTrue()
        ->and(OptelyaPersonalData::matches($row, 'paul@exemple.fr'))->toBeFalse();
});
