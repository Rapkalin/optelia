<?php

/**
 * Rules of the registrations to an event that need no WordPress: places
 * left, how long a registration is kept, the texts of the e-mails. PURE,
 * hence tests/Unit/RegistrationTest.php. The glue lives in
 * inc/registrations.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

final class OptelyaRegistration
{
    public const string POST_TYPE = 'optelya_registration';

    /**
     * Kept three months after the event at most, then erased (decision of
     * 12/12/2026, as the CNIL does for its own events).
     */
    public const int MONTHS_KEPT = 3;

    /**
     * Prefixed with « _ »: WordPress hides them from the custom fields box.
     */
    public const string META_PREFIX = '_optelya_';

    public const string STATUS = 'status';

    /**
     * What the person typed, stored with the registration; the name is its title.
     *
     * @return list<OptelyaContactField>
     */
    public static function storedFields(): array
    {
        return array_values(array_filter(OptelyaForm::Registration->fields(), static fn(OptelyaContactField $field): bool => $field !== OptelyaContactField::Name));
    }

    public static function meta(string $key): string
    {
        return self::META_PREFIX . $key;
    }

    /**
     * Null without a limit of places. A place is taken from the request on
     * (decision 22).
     */
    public static function remaining(int $places, int $taken): ?int
    {
        return $places > 0 ? max(0, $places - $taken) : null;
    }

    /**
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function isExpired(array $days, DateTimeImmutable $now): bool
    {
        return $days !== [] && $now >= OptelyaEvent::endsAt($days)->modify('+' . self::MONTHS_KEPT . ' months');
    }

    /**
     * « {participant} », « {événement} » and « {date} » of an e-mail written in
     * Événements → Réglages, replaced.
     */
    public static function fill(string $text, string $person, string $event, string $date): string
    {
        return strtr($text, ['{participant}' => $person, '{événement}' => $event, '{date}' => $date]);
    }
}
