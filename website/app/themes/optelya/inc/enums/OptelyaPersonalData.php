<?php

/**
 * Rules of the personal data the forms leave on the site that need no
 * WordPress: how long a contact request is kept, when a registration goes,
 * what the search of Contact → Données personnelles finds. PURE, hence
 * tests/Unit/PersonalDataTest.php. The glue lives in inc/personal-data.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

final class OptelyaPersonalData
{
    /** A contact request: who wrote, from which page. Its message stays in the e-mail. */
    public const string CONTACT_POST_TYPE = 'optelya_contact_req';

    /** Kept three months after it was sent, then erased (decision of 14/12/2026). */
    public const int MONTHS_KEPT = 3;

    public const int PER_PAGE = 50;

    public static function contactErasedAt(DateTimeImmutable $received): DateTimeImmutable
    {
        return $received->modify('+' . self::MONTHS_KEPT . ' months');
    }

    /**
     * @param list<array{date: string, start: string, end: string, label: string}> $days
     */
    public static function registrationErasedAt(array $days): ?DateTimeImmutable
    {
        return $days === [] ? null : OptelyaEvent::endsAt($days)->modify('+' . OptelyaRegistration::MONTHS_KEPT . ' months');
    }

    /**
     * Name, e-mail or page containing the search, case and accents ignored by
     * the case only (the e-mail is what is searched for, the rest helps).
     *
     * @param array{name: string, email: string, page: string} $row
     */
    public static function matches(array $row, string $search): bool
    {
        $search = mb_strtolower(trim($search));

        return $search === '' || str_contains(mb_strtolower($row['name'] . ' ' . $row['email'] . ' ' . $row['page']), $search);
    }
}
