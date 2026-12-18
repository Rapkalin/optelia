<?php

/**
 * First content of the lists and of the industry and vendor pages (2.1.0),
 * taken from the validated mockups (ux/maquettes/, G2, G4, G5) — edit it in the
 * admin, not here. Links to the homepage's contact block are written as such:
 * the pages turn them into their own (optelya_page_head()).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Intro, steps and notice of a contact block: the homepage's first content,
 * and the start of each page's own (5.0.0).
 *
 * @return array{lead: string, steps: list<array{text: string}>, notice: string}
 */
function optelya_seed_contact_texts(): array
{
    return [
        'lead' => "Un expert vous aide à choisir la bonne approche, quel que soit l'éditeur.",
        'steps' => [
            ['text' => "Un expert vous répond, par e-mail ou par téléphone si vous l'avez indiqué."],
            ['text' => 'Vous échangez sur votre enjeu.'],
            ['text' => 'Démonstration ou benchmark sur votre cas.'],
        ],
        'notice' => "Un expert vous répond par e-mail, ou par téléphone si vous l'avez indiqué, sous [délai à fournir]. Vos données servent uniquement à traiter votre demande.",
    ];
}

/**
 * Section titles of the solution page, written in the template until 2.2.0
 * (same words), and the two shared with the vendor page.
 *
 * @return array<string, mixed>
 */
function optelya_seed_page_headings_data(): array
{
    return [
        OptelyaPageText::ProofsHeading->value => ['title' => '{nom} en situation', 'intro' => 'Des gains mesurés, tirés d’études publiées.'],
        OptelyaPageText::DemoHeading->value => ['title' => '{nom} en démonstration', 'intro' => 'Moins de 3 minutes, sous-titrée.'],
        OptelyaPageText::SolutionProofsLink->value => 'Voir {nom} en situation',
        OptelyaPageText::SolutionBenefits->value => ['title' => 'Ce que {nom} résout', 'intro' => ''],
        OptelyaPageText::SolutionSectorsLabel->value => 'Industries concernées :',
        OptelyaPageText::SolutionOthers->value => ['title' => 'Découvrir les autres solutions {éditeur}', 'intro' => ''],
        OptelyaPageText::SolutionDetails->value => ['title' => 'Détails techniques', 'intro' => 'Pour l’ingénieur qui veut vérifier avant d’échanger.'],
        OptelyaPageText::SolutionDatasheetLink->value => 'Fiche produit {nom}',
        OptelyaPageText::SolutionContactTitle->value => 'Parlons de votre cas {nom}',
    ];
}

/**
 * @return array<string, mixed>
 */
function optelya_seed_catalog_pages_data(): array
{
    $expert = ['title' => 'Parler à un expert', 'url' => '{home}#expert', 'target' => ''];
    $proved = 'Chaque réponse porte sa preuve : une étude publiée, ou la validation d’un expert Optelya.';

    return [
        'options' => [
            OptelyaPageText::SolutionsHead->value => [
                'eyebrow' => 'Solutions',
                'title' => '7 logiciels, 1 formation : partez de votre enjeu.',
                'lead' => 'Optelya sélectionne parmi trois éditeurs complémentaires. Un expert vous aide à choisir.',
                'primary_link' => $expert,
                'secondary_link' => ['title' => 'Nos 3 éditeurs', 'url' => '#editeurs', 'target' => ''],
            ],
            OptelyaPageText::SolutionsBand->value => [
                'help_text' => 'Vous hésitez entre deux logiciels ?',
                'help_link' => ['title' => 'Un expert vous oriente', 'url' => '{home}#expert', 'target' => ''],
            ],
            OptelyaPageText::SolutionsFilterLabel->value => 'Enjeux',
            OptelyaPageText::SolutionsAll->value => ['title' => 'Toutes les solutions', 'intro' => '7 logiciels et 1 formation, de 3 éditeurs.'],
            OptelyaPageText::SolutionsVendors->value => ['title' => 'Nos 3 éditeurs', 'intro' => 'Trois spécialistes complémentaires, un seul interlocuteur en France.'],
            OptelyaPageText::SolutionsContactTitle->value => 'Pas sûr du bon logiciel ? Parlons-en.',
            OptelyaPageText::VendorToolsLink->value => 'Quel outil pour quel besoin ?',
            OptelyaPageText::VendorTools->value => ['title' => 'Quel outil {nom} pour quel besoin ?', 'intro' => ''],
            OptelyaPageText::VendorContactTitle->value => 'Un projet autour de {nom} ? Parlons-en.',
            OptelyaPageText::IndustriesHead->value => [
                'eyebrow' => 'Industries',
                'title' => 'Votre secteur d’abord, le bon logiciel ensuite.',
                'lead' => 'Les secteurs où nos experts accompagnent les équipes de conception et de calcul.',
                'primary_link' => $expert,
            ],
            OptelyaPageText::IndustriesChoose->value => ['title' => 'Choisissez votre secteur', 'intro' => ''],
            OptelyaPageText::IndustriesBand->value => [
                'help_text' => 'Un autre secteur ? Nos études couvrent aussi l’énergie, le médical et l’optique.',
                'label' => 'Vous connaissez votre enjeu ?',
                'links' => [['link' => ['title' => 'Voir les solutions par enjeu', 'url' => '{home}solutions/', 'target' => '']]],
            ],
            OptelyaPageText::IndustriesContactTitle->value => 'Un projet dans votre secteur ? Parlons-en.',
            OptelyaPageText::IndustryStudiesLink->value => 'Voir les études du secteur',
            OptelyaPageText::IndustryNearLink->value => 'Voir des cas proches',
            OptelyaPageText::IndustryIssues->value => ['title' => 'Vos enjeux, nos réponses', 'intro' => $proved],
            OptelyaPageText::IndustryFigures->value => ['title' => 'Les résultats en chiffres', 'intro' => 'Des gains mesurés, tirés d’études publiées.'],
            OptelyaPageText::IndustryStudies->value => ['title' => 'Autres études du secteur', 'intro' => ''],
            OptelyaPageText::IndustryContactTitle->value => 'Un projet dans votre secteur ? Parlons-en.',
        ],
        'issues' => [
            'optimiser' => 'Automatiser vos chaînes de calcul et explorer les compromis de conception.',
            'donnees' => 'Réutiliser vos simulations passées pour prédire sans relancer le calcul.',
            'tolerances' => 'Anticiper les dispersions de fabrication avant l’outillage.',
            'mecanismes' => 'Prédire efforts, contacts et vibrations des systèmes en mouvement.',
        ],
        'vendors' => [
            'sigmetrix' => ['tools_intro' => 'Quatre réponses à la même question : vos tolérances tiendront-elles ?'],
        ],
        'industries' => [
            'automobile-mobilite' => [
                'claim' => 'Simulation et optimisation pour l’automobile et la mobilité.',
                'lead' => 'Châssis, transmissions, suspensions, motorisations : concevoir et valider avant les essais physiques.',
                'card_text' => 'Concevoir, valider et optimiser châssis, transmissions et suspensions.',
                'card_examples' => 'Suspensions · Transmissions · NVH',
                'card_proof' => 'bus-mixed-material-optimization',
                'answers' => [
                    ['title' => 'Allègement des structures', 'text' => 'Réduire masse et coût sans perdre en rigidité.', 'solutions' => ['optimus'], 'proof' => 'bus-mixed-material-optimization'],
                    ['title' => 'Motorisations électriques et hybrides', 'text' => 'Rendement, couple et autonomie optimisés sur modèle.', 'solutions' => ['optimus'], 'proof' => 'maplesim-hev-multidomain-optimization'],
                    ['title' => 'Suspensions et liaison au sol', 'text' => 'Confort, tenue de route et stabilité, explorés automatiquement.', 'solutions' => ['optimus', 'id8'], 'proof' => ''],
                    ['title' => 'Transmissions et engrenages', 'text' => 'Contacts, frottements et pertes, simulés en dynamique.', 'solutions' => ['recurdyn'], 'proof' => ''],
                    ['title' => 'Tolérancement fonctionnel', 'text' => 'Sécuriser les assemblages avant l’industrialisation.', 'solutions' => ['cetol-6-sigma', 'eztol'], 'proof' => ''],
                ],
                'contact_title' => 'Un projet en automobile ? Parlons-en.',
            ],
            'aeronautique-defense' => [
                'lead' => 'Simuler mécanismes, actionneurs et tolérances critiques avant les essais.',
                'card_text' => 'Simuler mécanismes, actionneurs et tolérances critiques avant les essais.',
                'card_examples' => 'Trains d’atterrissage · Actionneurs · Mécanismes spatiaux',
                'card_proof' => 'fhi-winglet-optimization',
            ],
            'robotique-automatisation' => [
                'claim' => 'Des robots plus rapides et plus précis, validés par la simulation.',
                'lead' => 'Trajectoires, efforts, vibrations et précision : modéliser la cellule avant de la construire.',
                'card_text' => 'Maîtriser trajectoires, efforts, vibrations et précision des systèmes robotisés.',
                'card_examples' => 'Robots industriels · Cobots · Préhenseurs',
                'answers' => [
                    ['title' => 'Robots industriels', 'text' => 'Cellules de soudage, pick-and-place et assemblage.', 'solutions' => ['recurdyn'], 'proof' => ''],
                    ['title' => 'Préhenseurs', 'text' => 'Contacts, flexibilité et efforts de maintien.', 'solutions' => ['recurdyn'], 'proof' => ''],
                    ['title' => 'Trajectoires et cycles', 'text' => 'Raccourcir le cycle sans surdimensionner la mécanique.', 'solutions' => ['recurdyn', 'optimus'], 'proof' => ''],
                ],
                'no_study_title' => 'Pas encore d’étude publiée en robotique.',
                'no_study_text' => 'Ces cas proches traitent de câbles en mouvement, de lignes d’assemblage et d’actionneurs. Un expert peut aussi vous montrer RecurDyn sur votre propre cellule.',
                'near_studies' => ['optimus-flexstructures-ai-cables-hoses', 'optimus-sogeti-factory-optimization', 'cloud-electromagnetic-optimization'],
                'contact_title' => 'Un projet en robotique ? Parlons-en.',
            ],
            'machines-industrielles' => [
                'lead' => 'Livrer plus vite, avec moins d’itérations physiques.',
                'card_text' => 'Livrer plus vite, avec moins d’itérations physiques.',
                'card_examples' => 'Machines spéciales · Convoyeurs · Réducteurs',
            ],
            'off-road-agriculture' => [
                'lead' => 'Prédire le comportement dynamique en environnement sévère.',
                'card_text' => 'Prédire le comportement dynamique en environnement sévère.',
                'card_examples' => 'Tracteurs · Engins de chantier · Suspensions',
            ],
        ],
    ];
}

/**
 * Texts of Événements → Réglages, from the mockups G11–G13 (27/11/2026).
 *
 * @return array<string, mixed>
 */
function optelya_seed_event_settings_data(): array
{
    $contactTitle = 'Une démonstration sur votre cas ? Parlons-en.';

    return [
        OptelyaPageText::EventsHead->value => [
            'eyebrow' => 'Événements',
            'title' => 'Webinaires, journées techniques et formations.',
            'lead' => 'Voir les logiciels en situation, avec les experts Optelya et les éditeurs.',
        ],
        OptelyaPageText::EventsUpcoming->value => ['title' => 'À venir', 'intro' => ''],
        OptelyaPageText::EventsEmpty->value => [
            'title' => 'Aucun événement n’est prévu pour l’instant.',
            'intro' => 'Les prochaines dates seront annoncées ici. Sans attendre, un expert peut vous montrer un logiciel sur votre propre cas.',
        ],
        OptelyaPageText::EventsPast->value => ['title' => 'Événements passés', 'intro' => ''],
        OptelyaPageText::EventsAllLink->value => 'Voir tous les événements',
        OptelyaPageText::EventsContactTitle->value => $contactTitle,
        OptelyaPageText::AllEventsHead->value => [
            'eyebrow' => 'Événements',
            'title' => 'Tous les événements.',
            'lead' => 'Webinaires, journées techniques et formations, année par année.',
            'primary_link' => ['title' => 'Voir les prochains événements', 'url' => '{home}' . OptelyaPostType::Event->slug() . '/', 'target' => ''],
        ],
    ];
}

/**
 * Texts of the error and maintenance pages (3.6.0), from the mockups of
 * ux/maquettes/Système/ (G9, G10).
 *
 * @return array<string, mixed>
 */
function optelya_seed_system_pages_data(): array
{
    $home = ['title' => 'Retour à l’accueil', 'url' => '{home}', 'target' => ''];

    return [
        OptelyaSetting::NotFoundHead->value => [
            'eyebrow' => 'Erreur 404',
            'title' => 'Cette page n’existe pas, ou plus.',
            'lead' => 'L’adresse a peut-être changé. Ces pages devraient vous aider.',
            'primary_link' => $home,
            'secondary_link' => ['title' => 'Parler à un expert', 'url' => '{home}#' . OptelyaSection::Contact->value, 'target' => ''],
        ],
        OptelyaSetting::ServerErrorHead->value => [
            'eyebrow' => 'Erreur 500',
            'title' => 'Le site rencontre un problème.',
            'lead' => 'Réessayez dans quelques minutes. Si le problème persiste, écrivez-nous depuis la page contact.',
            'primary_link' => $home,
        ],
        OptelyaSetting::MaintenanceTitle->value => 'Le site est en maintenance.',
        OptelyaSetting::MaintenanceText->value => 'Nous revenons dans quelques minutes. Merci de votre patience.',
    ];
}

/**
 * Text of the registration e-mail until 3.5.0: still the same on a site, it
 * becomes optelya_seed_registration_settings_data()'s.
 *
 * @return array<string, mixed>
 */
function optelya_seed_registration_texts_3_4(): array
{
    return [
        OptelyaCatalogSetting::RegistrationMailBody->value => "Bonjour {participant},

Nous avons bien reçu votre demande d’inscription à « {événement} », le {date}.

L’équipe Optelya vous confirmera votre place par e-mail.

L’équipe Optelya",
    ];
}

/**
 * Texts of the registration on the site (e-mails, page of the personal
 * link), mockup G12. The data rules were decided on 12/12/2026:
 * kept three months after the event, the person says whether Optelya may
 * contact them again. To be read again by Optelya.
 *
 * @return array<string, mixed>
 */
function optelya_seed_registration_settings_data(): array
{
    $cancelLine = 'Annuler mon inscription ou ne plus recevoir nos invitations : {annulation}';

    return [
        OptelyaCatalogSetting::RegistrationMailSubject->value => 'Demande reçue – {événement}',
        OptelyaCatalogSetting::RegistrationMailBody->value => "Bonjour {participant},

Nous avons bien reçu votre demande d’inscription à « {événement} », le {date}.

L’équipe Optelya vous confirmera votre place par e-mail.

L’équipe Optelya

{$cancelLine}",
        OptelyaCatalogSetting::ConfirmedMailSubject->value => 'Votre place est confirmée – {événement}',
        OptelyaCatalogSetting::ConfirmedMailBody->value => "Bonjour {participant},

Votre place pour « {événement} » est confirmée : {date}.

Lien de connexion / adresse : {accès}

L’équipe Optelya

{$cancelLine}",
        OptelyaCatalogSetting::ReminderMailSubject->value => 'Rappel – {événement}, après-demain',
        OptelyaCatalogSetting::ReminderMailBody->value => "Bonjour {participant},

Rendez-vous le {date}.

Lien de connexion / adresse : {accès}

Un empêchement ? Libérez votre place avec le lien ci-dessous.

L’équipe Optelya

{$cancelLine}",
        OptelyaCatalogSetting::CancelledMailSubject->value => 'Inscription annulée – {événement}',
        OptelyaCatalogSetting::CancelledMailBody->value => "Bonjour {participant},

Votre inscription à « {événement} » est annulée.

Une erreur ? Réinscrivez-vous depuis la page de l’événement, tant qu’il reste des places.

L’équipe Optelya",
        OptelyaCatalogSetting::RegistrationMailFooter->value => 'Optelya · [adresse postale] · Vos données : voir notre politique de confidentialité.',
        OptelyaCatalogSetting::CancelHead->value => [
            'eyebrow' => 'Inscription',
            'title' => 'Annuler votre inscription ?',
            'lead' => 'Une erreur, un empêchement : libérez votre place en un clic.',
        ],
        OptelyaCatalogSetting::CancelEvent->value => 'Annuler mon inscription à cet événement',
        OptelyaCatalogSetting::CancelAll->value => 'Ne plus recevoir aucun e-mail d’Optelya sur les événements',
        OptelyaCatalogSetting::CancelDone->value => [
            'title' => 'C’est fait : votre inscription est annulée.',
            'intro' => 'Un e-mail vous le confirme. Votre place est rendue aux autres participants.',
        ],
        OptelyaCatalogSetting::CancelMuted->value => [
            'title' => 'C’est noté : vous ne recevrez plus d’e-mail d’Optelya sur les événements.',
            'intro' => 'Votre inscription reste valable, sans confirmation ni rappel par e-mail.',
        ],
        OptelyaCatalogSetting::CancelInvalid->value => [
            'title' => 'Ce lien ne mène plus à une inscription.',
            'intro' => 'Elle a peut-être déjà été annulée, ou effacée trois mois après l’événement. Pour toute question, écrivez-nous.',
        ],
    ];
}

/**
 * Texts of a new event page (mockup G12), written on each event since 4.0.0:
 * the start of every new event, and of the events of a site seeded before.
 *
 * @return array<string, mixed>
 */
function optelya_event_text_defaults(): array
{
    return [
        OptelyaEventText::Schedule->value => ['title' => 'Programme jour par jour', 'intro' => 'Heures de Paris. Accueil 15 minutes avant le début.'],
        OptelyaEventText::Registration->value => ['title' => 'Réservez votre place', 'intro' => 'Laissez vos coordonnées : Optelya vous confirme votre place par e-mail.'],
        OptelyaEventText::External->value => ['title' => 'Inscription', 'intro' => 'Cet événement est organisé par {nom} : l’inscription se fait sur son site.'],
        OptelyaEventText::Closed->value => [
            'title' => 'Les inscriptions sont closes.',
            'intro' => 'Laissez votre demande à un expert : nous vous préviendrons de la prochaine session.',
        ],
        OptelyaEventText::Ended->value => [
            'title' => 'Cet événement est terminé.',
            'intro' => 'Laissez votre demande à un expert : nous vous préviendrons de la prochaine session.',
        ],
        OptelyaEventText::Others->value => ['title' => 'Les autres événements', 'intro' => ''],
        OptelyaEventText::Contact->value => ['title' => 'Une autre date vous conviendrait ? Parlons-en.'] + optelya_seed_contact_texts(),
        OptelyaEventText::Full->value => [
            'title' => 'Cet événement est complet.',
            'intro' => 'Laissez votre demande à un expert : nous vous préviendrons de la prochaine session.',
        ],
        OptelyaEventText::RegistrationSteps->value => [
            ['text' => 'Vous demandez votre place : un e-mail confirme la réception.'],
            ['text' => 'Optelya vous confirme votre place par e-mail.'],
            ['text' => 'Un rappel vous est envoyé deux jours avant.'],
        ],
        OptelyaEventText::RegistrationConsent->value => 'J’accepte qu’Optelya me recontacte, par exemple pour ses prochains événements',
        OptelyaEventText::RegistrationNotice->value => 'Vos données sont destinées à Optelya, pour gérer votre inscription et vous envoyer sa confirmation et un rappel. Elles sont effacées trois mois après l’événement. Si vous cochez la case, Optelya pourra vous recontacter ; vous pourrez le refuser à tout moment, depuis le lien de chaque e-mail. Vous pouvez accéder à vos données, les corriger ou les faire effacer en écrivant à Optelya : voir notre politique de confidentialité.',
        OptelyaEventText::Received->value => [
            'title' => 'Votre demande d’inscription est bien reçue.',
            'intro' => 'Un e-mail vient de vous la confirmer. Optelya vous confirmera votre place par e-mail.',
        ],
    ];
}

/**
 * Default texts of a study page (template G6) and of the list of studies (G3).
 *
 * @return array<string, array<string, mixed>|string>
 */
function optelya_seed_study_texts_data(): array
{
    return [
        OptelyaPageText::StudyStory->value => ['title' => 'Problème, solution, résultat', 'intro' => ''],
        OptelyaPageText::StudyInsight->value => ['title' => 'Le regard d’Optelya', 'intro' => ''],
        OptelyaPageText::StudyDetails->value => ['title' => 'Détails techniques', 'intro' => 'Pour l’ingénieur qui veut vérifier.'],
        OptelyaPageText::StudyDocumentHelp->value => 'Un cas similaire chez vous ?',
        OptelyaPageText::StudyDocumentLabel->value => 'Ou lisez l’étude complète :',
        OptelyaPageText::StudyOthers->value => ['title' => 'À lire aussi', 'intro' => ''],
        OptelyaPageText::StudyContactTitle->value => 'Un projet comparable ? Parlons-en.',
        OptelyaPageText::StudiesHead->value => [
            'eyebrow' => 'Études de cas',
            'title' => '{n} études de cas, filtrées par votre contexte.',
            'lead' => 'Des projets réels, publiés par les éditeurs. Filtrez par industrie, logiciel ou enjeu.',
            'primary_link' => ['title' => 'Parler à un expert', 'url' => '{home}#expert', 'target' => ''],
        ],
        OptelyaPageText::StudiesEmpty->value => ['title' => 'Aucune étude ne correspond encore à votre recherche.', 'intro' => 'Voici des cas proches, ou un expert peut vous montrer la simulation sur votre propre cas.'],
        OptelyaPageText::StudiesContactTitle->value => 'Un cas proche du vôtre ? Parlons-en.',
    ];
}

/**
 * Default texts of the contact pages (template G8), by page then field. The
 * contact block takes its steps from the homepage's.
 *
 * @return array<string, array<string, mixed>>
 */
function optelya_seed_contact_pages_data(): array
{
    return [
        OptelyaContactPage::Contact->value => [
            'head' => [
                'eyebrow' => 'Contact',
                'title' => 'Parlons de votre projet de simulation.',
                'lead' => 'Un expert vous répond rapidement, par e-mail, ou par téléphone si vous l’indiquez.',
            ],
            'contact' => ['title' => 'Décrivez votre besoin'],
        ],
        OptelyaContactPage::Confirmation->value => [
            'head' => [
                'eyebrow' => 'Demande envoyée',
                'title' => 'Merci, votre demande est bien partie.',
                'lead' => 'Un expert Optelya vous répond rapidement.',
                'primary_link' => ['title' => 'Retour à l’accueil', 'url' => '{home}', 'target' => ''],
            ],
            'studies' => ['title' => 'En attendant, des cas proches', 'intro' => ''],
        ],
    ];
}
