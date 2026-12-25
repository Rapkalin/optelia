<?php

/**
 * Interface labels of the pages (buttons, links, key facts), written on
 * each page since 5.0.0 (accordion « Libellés »), each with its default:
 * a label left empty shows it, never an empty button. `pages()` names the
 * field groups carrying it, kept in step with acf-json
 * (tests/Unit/LabelTest.php). Tokens between braces ({n}, {nom}…) are
 * replaced on display.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaLabel: string
{
    case StudyRead = 'study_read';
    case StudiesOne = 'studies_one';
    case StudiesMany = 'studies_many';
    case OthersAll = 'others_all';
    case View = 'view';
    case Established = 'established';
    case ToolsSolution = 'tools_solution';
    case ToolsNeed = 'tools_need';
    case VideoPlay = 'video_play';
    case VideoTitle = 'video_title';
    case VideoSubtitles = 'video_subtitles';
    case VideoOnDemand = 'video_on_demand';
    case VideoTranscript = 'video_transcript';
    case Register = 'register';
    case RegisterExternal = 'register_external';
    case Organizer = 'organizer';
    case OtherEvents = 'other_events';
    case AllEvents = 'all_events';
    case ViewEvent = 'view_event';
    case Full = 'full';
    case PlaceOne = 'place_one';
    case PlaceMany = 'place_many';
    case FormUntil = 'form_until';
    case CardExternal = 'card_external';
    case CardClosed = 'card_closed';
    case CardUntil = 'card_until';
    case CardByDay = 'card_by_day';
    case FactDate = 'fact_date';
    case FactDates = 'fact_dates';
    case FactHours = 'fact_hours';
    case FactParis = 'fact_paris';
    case FactByDay = 'fact_by_day';
    case FactPlace = 'fact_place';
    case FactPlaces = 'fact_places';
    case FactRegistration = 'fact_registration';
    case FactExternal = 'fact_external';
    case FactUntil = 'fact_until';
    case FactUntilStart = 'fact_until_start';
    case FactClosed = 'fact_closed';
    case FactEnded = 'fact_ended';
    case ScheduleDay = 'schedule_day';
    case ScheduleProgram = 'schedule_program';
    case FilterAll = 'filter_all';
    case CountOne = 'count_one';
    case CountMany = 'count_many';
    case Compare = 'compare';
    case ProofStudies = 'proof_studies';
    case ProofStudiesLabel = 'proof_studies_label';
    case Discover = 'discover';
    case YearCountOne = 'year_count_one';
    case YearCountMany = 'year_count_many';
    case Year = 'year';
    case FactSolutions = 'fact_solutions';
    case FactIndustry = 'fact_industry';
    case FactSource = 'fact_source';
    case FactDocument = 'fact_document';
    case StudyPdf = 'study_pdf';
    case StoryProblem = 'story_problem';
    case StorySolution = 'story_solution';
    case StoryResult = 'story_result';
    case AllStudies = 'all_studies';
    case FilterIndustry = 'filter_industry';
    case FilterSolution = 'filter_solution';
    case FilterIssue = 'filter_issue';
    case FilterSearch = 'filter_search';
    case SearchHint = 'search_hint';
    case FilterSubmit = 'filter_submit';
    case StudyCountOne = 'study_count_one';
    case StudyCountMany = 'study_count_many';
    case StudyCountNone = 'study_count_none';
    case FilterReset = 'filter_reset';
    case PagePrevious = 'page_previous';
    case PageNext = 'page_next';

    public function default(): string
    {
        return match ($this) {
            self::StudyRead => 'Lire l’étude',
            self::StudiesOne => 'Voir l’étude {nom}',
            self::StudiesMany => 'Voir les {n} études {nom}',
            self::OthersAll => 'Voir les {n} solutions {éditeur}',
            self::View => 'Voir {nom}',
            self::Established => 'Un éditeur établi',
            self::ToolsSolution => 'Solution',
            self::ToolsNeed => 'Pour quel besoin',
            self::VideoPlay => 'Lire la vidéo de démonstration {nom}',
            self::VideoTitle => 'Lire la vidéo : {titre}',
            self::VideoSubtitles => 'sous-titres français',
            self::VideoOnDemand => 'La vidéo ne se charge qu’à votre demande.',
            self::VideoTranscript => 'Lire la transcription',
            self::Register => 'S’inscrire',
            self::RegisterExternal => 'S’inscrire sur le site de {organisateur}',
            self::Organizer => 'l’organisateur',
            self::OtherEvents => 'Voir les autres événements',
            self::AllEvents => 'Tous les événements',
            self::ViewEvent => 'Voir l’événement',
            self::Full => 'Complet',
            self::PlaceOne => '{n} place restante',
            self::PlaceMany => '{n} places restantes',
            self::FormUntil => 'inscriptions jusqu’au {date}',
            self::CardExternal => 'Inscription sur le site de {organisateur}',
            self::CardClosed => 'Inscriptions closes',
            self::CardUntil => 'Inscriptions jusqu’au {date}',
            self::CardByDay => 'Horaires selon le jour',
            self::FactDate => 'Date',
            self::FactDates => 'Dates',
            self::FactHours => 'Horaires',
            self::FactParis => '{horaires} (heure de Paris)',
            self::FactByDay => 'Selon le jour : voir le programme ci-dessous',
            self::FactPlace => 'Lieu',
            self::FactPlaces => 'Places',
            self::FactRegistration => 'Inscriptions',
            self::FactExternal => 'Sur le site de {organisateur}',
            self::FactUntil => 'Jusqu’au {date}',
            self::FactUntilStart => 'Jusqu’au début de l’événement',
            self::FactClosed => 'Closes',
            self::FactEnded => 'Événement terminé',
            self::ScheduleDay => 'Jour',
            self::ScheduleProgram => 'Au programme',
            self::FilterAll => 'Tous',
            self::CountOne => '{n} solution',
            self::CountMany => '{n} solutions',
            self::Compare => 'Comparer les {n} outils {éditeur}',
            self::ProofStudies => '{n} études',
            self::ProofStudiesLabel => 'de cas publiées',
            self::Discover => 'Découvrir {nom}',
            self::YearCountOne => '{n} événement en {année}',
            self::YearCountMany => '{n} événements en {année}',
            self::Year => 'Année',
            self::FactSolutions => 'Logiciel',
            self::FactIndustry => 'Industrie',
            self::FactSource => 'Source',
            self::FactDocument => 'Document',
            self::StudyPdf => 'Télécharger l’étude (PDF, {taille})',
            self::StoryProblem => 'Le problème',
            self::StorySolution => 'La solution',
            self::StoryResult => 'Le résultat',
            self::AllStudies => 'Toutes les études',
            self::FilterIndustry => 'Industrie',
            self::FilterSolution => 'Logiciel',
            self::FilterIssue => 'Enjeu',
            self::FilterSearch => 'Rechercher',
            self::SearchHint => 'moteur, suspension, cloud…',
            self::FilterSubmit => 'Filtrer',
            self::StudyCountOne => '1 étude',
            self::StudyCountMany => '{n} études',
            self::StudyCountNone => 'Aucune étude ne correspond',
            self::FilterReset => 'Réinitialiser les filtres',
            self::PagePrevious => 'Précédente',
            self::PageNext => 'Suivante',
        };
    }

    /**
     * What the admin shows above the field.
     */
    public function label(): string
    {
        return match ($this) {
            self::StudyRead => 'Lien d’une carte d’étude',
            self::StudiesOne => 'Lien vers la seule étude',
            self::StudiesMany => 'Lien vers toutes les études',
            self::OthersAll => 'Lien vers toutes les solutions de l’éditeur',
            self::View => 'Lien d’une carte de solution ou d’industrie',
            self::Established => 'Titre de l’ancienneté de l’éditeur (« Ce qu’Optelya ajoute »)',
            self::ToolsSolution => 'Colonne des outils : solution',
            self::ToolsNeed => 'Colonne des outils : besoin',
            self::VideoPlay => 'Bouton de lecture de la vidéo',
            self::VideoTitle => 'Bouton de lecture d’une vidéo titrée',
            self::VideoSubtitles => 'Mention des sous-titres',
            self::VideoOnDemand => 'Mention sous la vidéo',
            self::VideoTranscript => 'Lien vers la transcription',
            self::Register => 'Bouton et lien « s’inscrire »',
            self::RegisterExternal => 'Bouton d’inscription chez l’organisateur',
            self::Organizer => 'Nom de l’organisateur, quand il n’est pas saisi',
            self::OtherEvents => 'Lien après l’inscription',
            self::AllEvents => 'Lien vers l’agenda',
            self::ViewEvent => 'Lien d’une carte d’événement',
            self::Full => 'Événement complet',
            self::PlaceOne => 'Places restantes : une',
            self::PlaceMany => 'Places restantes : plusieurs',
            self::FormUntil => 'Date limite, sous le formulaire',
            self::CardExternal => 'Carte : inscription chez l’organisateur',
            self::CardClosed => 'Carte : inscriptions closes',
            self::CardUntil => 'Carte : date limite',
            self::CardByDay => 'Carte : horaires variables',
            self::FactDate => 'Faits clés : date',
            self::FactDates => 'Faits clés : dates',
            self::FactHours => 'Faits clés et programme : horaires',
            self::FactParis => 'Faits clés : fuseau',
            self::FactByDay => 'Faits clés : horaires variables',
            self::FactPlace => 'Faits clés : lieu',
            self::FactPlaces => 'Faits clés : places',
            self::FactRegistration => 'Faits clés : inscriptions',
            self::FactExternal => 'Faits clés : inscription chez l’organisateur',
            self::FactUntil => 'Faits clés : date limite',
            self::FactUntilStart => 'Faits clés : sans date limite',
            self::FactClosed => 'Faits clés : inscriptions closes',
            self::FactEnded => 'Faits clés : événement terminé',
            self::ScheduleDay => 'Programme : colonne du jour',
            self::ScheduleProgram => 'Programme : colonne du contenu',
            self::FilterAll => 'Filtre : tout afficher',
            self::CountOne => 'Nombre de solutions : une',
            self::CountMany => 'Nombre de solutions : plusieurs',
            self::Compare => 'Lien vers les outils d’un éditeur',
            self::ProofStudies => 'Preuve d’une carte : nombre d’études',
            self::ProofStudiesLabel => 'Preuve d’une carte : suite',
            self::Discover => 'Lien d’une carte d’éditeur',
            self::YearCountOne => 'Tous les événements : un',
            self::YearCountMany => 'Tous les événements : plusieurs',
            self::Year => 'Tous les événements : filtre',
            self::FactSolutions => 'Faits clés : solutions',
            self::FactIndustry => 'Faits clés : industrie',
            self::FactSource => 'Faits clés : source',
            self::FactDocument => 'Faits clés : PDF',
            self::StudyPdf => 'Lien de téléchargement du PDF',
            self::StoryProblem => 'Titre de la carte du problème',
            self::StorySolution => 'Titre de la carte de la solution',
            self::StoryResult => 'Titre de la carte du résultat',
            self::AllStudies => 'Lien vers toutes les études (dès que leur liste existe)',
            self::FilterIndustry => 'Filtre : industrie',
            self::FilterSolution => 'Filtre : logiciel',
            self::FilterIssue => 'Filtre : enjeu',
            self::FilterSearch => 'Filtre : recherche',
            self::SearchHint => 'Filtre : exemple dans la recherche',
            self::FilterSubmit => 'Bouton des filtres (navigateur sans JavaScript)',
            self::StudyCountOne => 'Nombre d’études : une',
            self::StudyCountMany => 'Nombre d’études : plusieurs',
            self::StudyCountNone => 'Nombre d’études : aucune',
            self::FilterReset => 'Lien qui retire les filtres',
            self::PagePrevious => 'Pagination : page précédente',
            self::PageNext => 'Pagination : page suivante',
        };
    }

    /**
     * Suffixes of the field groups carrying the label (group_optelya_<page>).
     *
     * @return list<string>
     */
    public function pages(): array
    {
        return match ($this) {
            self::StudyRead => ['solution', 'vendor', 'industry', 'study', 'list_study'],
            self::StudiesOne => ['solution', 'vendor', 'industry'],
            self::StudiesMany => ['solution', 'vendor', 'industry'],
            self::OthersAll => ['solution'],
            self::View => ['solution', 'vendor', 'industry', 'list_solution', 'list_industry'],
            self::Established => ['solution', 'vendor'],
            self::ToolsSolution => ['vendor'],
            self::ToolsNeed => ['vendor'],
            self::VideoPlay => ['solution', 'vendor', 'industry', 'event'],
            self::VideoTitle => ['event'],
            self::VideoSubtitles => ['solution', 'vendor', 'industry', 'event'],
            self::VideoOnDemand => ['solution', 'vendor', 'industry', 'event'],
            self::VideoTranscript => ['solution', 'vendor', 'industry', 'event'],
            self::Register => ['event', 'list_event'],
            self::RegisterExternal => ['event'],
            self::Organizer => ['event', 'list_event'],
            self::OtherEvents => ['event'],
            self::AllEvents => ['event'],
            self::ViewEvent => ['event', 'list_event'],
            self::Full => ['event', 'list_event'],
            self::PlaceOne => ['event', 'list_event'],
            self::PlaceMany => ['event', 'list_event'],
            self::FormUntil => ['event'],
            self::CardExternal => ['event', 'list_event'],
            self::CardClosed => ['event', 'list_event'],
            self::CardUntil => ['event', 'list_event'],
            self::CardByDay => ['event', 'list_event'],
            self::FactDate => ['event'],
            self::FactDates => ['event'],
            self::FactHours => ['event'],
            self::FactParis => ['event'],
            self::FactByDay => ['event'],
            self::FactPlace => ['event'],
            self::FactPlaces => ['event'],
            self::FactRegistration => ['event'],
            self::FactExternal => ['event'],
            self::FactUntil => ['event'],
            self::FactUntilStart => ['event'],
            self::FactClosed => ['event'],
            self::FactEnded => ['event'],
            self::ScheduleDay => ['event'],
            self::ScheduleProgram => ['event'],
            self::FilterAll => ['list_solution', 'list_study'],
            self::CountOne => ['list_solution'],
            self::CountMany => ['list_solution'],
            self::Compare => ['list_solution'],
            self::ProofStudies => ['list_solution'],
            self::ProofStudiesLabel => ['list_solution'],
            self::Discover => ['list_solution'],
            self::YearCountOne => ['list_event'],
            self::YearCountMany => ['list_event'],
            self::Year => ['list_event'],
            self::FactSolutions => ['study'],
            self::FactIndustry => ['study'],
            self::FactSource => ['study'],
            self::FactDocument => ['study'],
            self::StudyPdf => ['study'],
            self::StoryProblem => ['study'],
            self::StorySolution => ['study'],
            self::StoryResult => ['study'],
            self::AllStudies => ['study'],
            self::FilterIndustry => ['list_study'],
            self::FilterSolution => ['list_study'],
            self::FilterIssue => ['list_study'],
            self::FilterSearch => ['list_study'],
            self::SearchHint => ['list_study'],
            self::FilterSubmit => ['list_study'],
            self::StudyCountOne => ['list_study'],
            self::StudyCountMany => ['list_study'],
            self::StudyCountNone => ['list_study'],
            self::FilterReset => ['list_study'],
            self::PagePrevious => ['list_study'],
            self::PageNext => ['list_study'],
        };
    }

    /**
     * The labels of a page.
     *
     * @return list<self>
     */
    public static function of(string $page): array
    {
        return array_values(array_filter(self::cases(), static fn(self $label): bool => in_array($page, $label->pages(), true)));
    }

    /**
     * Every default of a page, by name: what a new page starts with.
     *
     * @return array<string, string>
     */
    public static function defaults(string $page): array
    {
        return array_combine(array_map(static fn(self $label): string => $label->value, self::of($page)), array_map(static fn(self $label): string => $label->default(), self::of($page)));
    }

    /**
     * A label or an e-mail with its tokens replaced: ['n' => 3] fills « {n} ».
     * An unknown one is left as typed.
     *
     * @param array<string, string|int> $values
     */
    public static function fill(string $text, array $values): string
    {
        return strtr($text, array_combine(array_map(static fn(string $token): string => '{' . $token . '}', array_keys($values)), array_map('strval', array_values($values))));
    }
}
