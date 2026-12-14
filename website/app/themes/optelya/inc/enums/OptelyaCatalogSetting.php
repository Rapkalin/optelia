<?php

/**
 * Fields of the shared event settings (Événements → Réglages, tabs « E-mails »
 * and « Annulation »): the e-mails sent to registrants and the cancellation
 * page are not pages to contribute one by one. One enum keeps their names in
 * step with acf-json/group_optelya_event_settings.json
 * (tests/Unit/CatalogSettingTest.php). A heading or a page head is a cloned
 * part (acf-json/group_optelya_part_*.json), read as one value.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaCatalogSetting: string
{
    // E-mails to registrants.
    case RegistrationMailSubject = 'registration_mail_subject';
    case RegistrationMailBody = 'registration_mail_body';
    case ConfirmedMailSubject = 'confirmed_mail_subject';
    case ConfirmedMailBody = 'confirmed_mail_body';
    case ReminderMailSubject = 'reminder_mail_subject';
    case ReminderMailBody = 'reminder_mail_body';
    case CancelledMailSubject = 'cancelled_mail_subject';
    case CancelledMailBody = 'cancelled_mail_body';
    case RegistrationMailFooter = 'registration_mail_footer';

    // Cancellation page.
    case CancelHead = 'cancel_head';
    case CancelEvent = 'cancel_event';
    case CancelAll = 'cancel_all';
    case CancelDone = 'cancel_done';
    case CancelMuted = 'cancel_muted';
    case CancelInvalid = 'cancel_invalid';
}
