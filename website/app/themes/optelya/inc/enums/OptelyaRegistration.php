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

    /** Set when the person asked for no e-mail about the events any more. */
    public const string MUTED = 'muted';

    /** Set once the reminder is due: never sent twice. */
    public const string REMINDED = 'reminded';

    /** Set once the « place confirmée » e-mail is sent: never sent twice. */
    public const string CONFIRMED_MAILED = 'confirmed_mailed';

    /**
     * The reminder leaves two days before, to the confirmed only — on that
     * day, never on the eve: its « après-demain » would be wrong.
     */
    public const int REMINDER_DAYS = 2;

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
        $erasedAt = OptelyaPersonalData::registrationErasedAt($days);

        return $erasedAt !== null && $now >= $erasedAt;
    }

    /**
     * From two days before the start to the end of that day (WP-Cron may
     * run late: no visit, no run).
     *
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function isReminderDue(array $days, DateTimeImmutable $now): bool
    {
        if ($days === []) {
            return false;
        }

        $start = OptelyaEvent::startsAt($days);

        $from = $start->modify('-' . self::REMINDER_DAYS . ' days');

        return $now >= $from && $now->format('Y-m-d') === $from->format('Y-m-d');
    }

    /**
     * Key of the personal link of a registration (cancel, no more e-mail): no
     * account, no password, and nobody guesses another one's.
     */
    public static function key(int $id, string $email, string $secret): string
    {
        return substr(hash_hmac('sha256', $id . '|' . strtolower($email), $secret), 0, 32);
    }

    /**
     * The « {…} » of an e-mail written in Événements → Réglages, replaced;
     * an unknown one is left as typed.
     *
     * @param array<string, string> $values Keyed by OptelyaRegistrationMail::PLACEHOLDERS.
     */
    public static function fill(string $text, array $values): string
    {
        $pairs = [];

        foreach ($values as $name => $value) {
            $pairs['{' . $name . '}'] = $value;
        }

        return strtr($text, $pairs);
    }
}
