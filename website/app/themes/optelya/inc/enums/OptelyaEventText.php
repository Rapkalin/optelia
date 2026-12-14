<?php

/**
 * The texts of an event page, written on each event (tab « Textes de la
 * page » of acf-json/group_optelya_event.json), filled in at its creation.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaEventText: string
{
    case Schedule = 'event_schedule';
    case Registration = 'event_registration';
    case RegistrationSteps = 'registration_steps';
    case RegistrationConsent = 'registration_consent';
    case RegistrationNotice = 'registration_notice';
    case Received = 'event_received';
    case Full = 'event_full';
    case Closed = 'event_closed';
    case External = 'event_external';
    case Ended = 'event_ended';
    case Others = 'event_others';
    case ContactTitle = 'event_contact_title';

    /** The message replacing the registration once it can no longer be made. */
    public static function closed(OptelyaEventState $state): self
    {
        return match ($state) {
            OptelyaEventState::Ended => self::Ended,
            OptelyaEventState::Full => self::Full,
            default => self::Closed,
        };
    }
}
