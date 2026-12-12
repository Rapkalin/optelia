<?php

/**
 * Fields of the catalogue settings (Solutions → Réglages, Industries →
 * Réglages): one enum keeps their names in step with
 * acf-json/group_optelya_{solution,industry}_settings.json
 * (tests/Unit/CatalogSettingTest.php). A heading, a list head or a band is a
 * cloned part (acf-json/group_optelya_part_*.json), read as one value.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaCatalogSetting: string
{
    // Solution and vendor pages.
    case ReadersTitle = 'readers_title';
    case ProofsHeading = 'proofs_heading';
    case DemoHeading = 'demo_heading';

    // Solution page.
    case SolutionProofsLink = 'solution_proofs_link';
    case SolutionBenefits = 'solution_benefits';
    case SolutionSectorsLabel = 'solution_sectors_label';
    case SolutionOthers = 'solution_others';
    case SolutionDetails = 'solution_details';
    case SolutionDatasheetLink = 'solution_datasheet_link';
    case SolutionContactTitle = 'solution_contact_title';

    // Solutions list.
    case SolutionsHead = 'solutions_head';
    case SolutionsBand = 'solutions_band';
    case SolutionsFilterLabel = 'solutions_filter_label';
    case SolutionsAll = 'solutions_all';
    case SolutionsVendors = 'solutions_vendors';
    case SolutionsContactTitle = 'solutions_contact_title';

    // Vendor page.
    case VendorToolsLink = 'vendor_tools_link';
    case VendorTools = 'vendor_tools';
    case VendorContactTitle = 'vendor_contact_title';

    // Industries list.
    case IndustriesHead = 'industries_head';
    case IndustriesChoose = 'industries_choose';
    case IndustriesBand = 'industries_band';
    case IndustriesContactTitle = 'industries_contact_title';

    // Industry page.
    case IndustryStudiesLink = 'industry_studies_link';
    case IndustryNearLink = 'industry_near_link';
    case IndustryIssues = 'industry_issues';
    case IndustryFigures = 'industry_figures';
    case IndustryStudies = 'industry_studies';
    case IndustryContactTitle = 'industry_contact_title';

    // Agenda (G11) and every event (G13).
    case EventsHead = 'events_head';
    case EventsUpcoming = 'events_upcoming';
    case EventsEmpty = 'events_empty';
    case EventsPast = 'events_past';
    case EventsAllLink = 'events_all_link';
    case EventsContactTitle = 'events_contact_title';
    case AllEventsHead = 'all_events_head';

    // Event page (G12).
    case EventSchedule = 'event_schedule';
    case EventRegistration = 'event_registration';
    case EventExternal = 'event_external';
    case EventClosed = 'event_closed';
    case EventFull = 'event_full';
    case EventEnded = 'event_ended';
    case EventOthers = 'event_others';
    case EventContactTitle = 'event_contact_title';

    // Registration on the site (event page and e-mail).
    case RegistrationSteps = 'registration_steps';
    case RegistrationConsent = 'registration_consent';
    case RegistrationNotice = 'registration_notice';
    case EventReceived = 'event_received';
    case RegistrationMailSubject = 'registration_mail_subject';
    case RegistrationMailBody = 'registration_mail_body';

    // E-mails to the registered (OptelyaRegistrationMail).
    case ConfirmedMailSubject = 'confirmed_mail_subject';
    case ConfirmedMailBody = 'confirmed_mail_body';
    case ReminderMailSubject = 'reminder_mail_subject';
    case ReminderMailBody = 'reminder_mail_body';
    case CancelledMailSubject = 'cancelled_mail_subject';
    case CancelledMailBody = 'cancelled_mail_body';
    case RegistrationMailFooter = 'registration_mail_footer';

    // Page of the personal link: cancel, no more e-mail.
    case CancelHead = 'cancel_head';
    case CancelEvent = 'cancel_event';
    case CancelAll = 'cancel_all';
    case CancelDone = 'cancel_done';
    case CancelMuted = 'cancel_muted';
    case CancelInvalid = 'cancel_invalid';

    /**
     * Head of a content type's list, if it has one.
     */
    public static function listHead(OptelyaPostType $type): ?self
    {
        return match ($type) {
            OptelyaPostType::Solution => self::SolutionsHead,
            OptelyaPostType::Industry => self::IndustriesHead,
            OptelyaPostType::Event => self::EventsHead,
            default => null,
        };
    }
}
