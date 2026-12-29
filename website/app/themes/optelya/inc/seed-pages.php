<?php

/**
 * TEMPORARY, 5.9.0 only: legal pages and « Services » page, from the client's
 * texts. Delete this file, its require (functions.php) and its line in
 * optelya_seed() at the next release: the texts then live in the admin.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/** The policy as the 5.8.0 wrote it: nobody edited it, it can be replaced. */
const OPTELYA_FIRST_PRIVACY_TEXT_HASH = 'da570d09c7ba8b4795e7140191abf629';

/**
 * A page with blocks typed in the admin is never modified.
 */
function optelya_seed_pages(): string
{
    if (! optelya_has_acf()) {
        return 'ACF absent : pages légales et Services non posées, elles seront rejouées.';
    }

    $updated = 'Dernière mise à jour le 26 décembre 2026';
    $notice = optelya_seed_page(get_page_by_path('mentions-legales'), 'mentions-legales', 'publish', ['title' => 'Mentions légales', 'lead' => $updated], optelya_seed_text_blocks(OPTELYA_LEGAL_NOTICE));
    $policy = optelya_seed_page(
        get_post((int) get_option('wp_page_for_privacy_policy')) ?? get_page_by_path('politique-de-confidentialite'),
        'politique-de-confidentialite',
        'publish',
        ['title' => 'Politique de confidentialité', 'lead' => $updated],
        optelya_seed_text_blocks(OPTELYA_PRIVACY_POLICY),
    );
    $services = optelya_seed_page(optelya_seed_services_page(), 'services', 'draft', [
        'title' => 'Services',
        'lead' => 'De la prise en main d’un logiciel à son utilisation sur un projet industriel, OPTELYA accompagne vos équipes.',
        'primary_link' => ['title' => 'Parler à un expert', 'url' => '#' . OptelyaSection::Contact->value, 'target' => ''],
    ], [
        ['acf_fc_layout' => OptelyaFlexibleBlock::Answers->value, 'heading' => ['title' => 'Nos services'], 'answers' => optelya_seed_titled_texts(OPTELYA_SERVICES)],
        ['acf_fc_layout' => OptelyaFlexibleBlock::Benefits->value, 'heading' => ['title' => 'Les études que vous pouvez nous confier'], 'benefits' => optelya_seed_titled_texts(OPTELYA_SERVICES_STUDIES)],
        ['acf_fc_layout' => OptelyaFlexibleBlock::Text->value, 'title' => 'Du cahier des charges aux recommandations', 'text' => OPTELYA_SERVICES_METHOD],
        ['acf_fc_layout' => OptelyaFlexibleBlock::Contact->value, 'contact' => ['title' => 'Parler à un expert'] + optelya_home_contact()],
    ]);

    update_option('wp_page_for_privacy_policy', $policy['id']);

    return implode(' ', [$notice['log'], $policy['log'], $services['log'], optelya_seed_legal_links([$notice['id'], $policy['id']])]);
}

/**
 * The page the client already created, a draft having no slug yet.
 */
function optelya_seed_services_page(): ?WP_Post
{
    return get_page_by_path('services') ?? get_posts(['post_type' => 'page', 'title' => 'Services', 'post_status' => OptelyaPostType::ADMIN_STATUSES, 'numberposts' => 1])[0] ?? null;
}

/**
 * @param array<string, mixed>       $head
 * @param list<array<string, mixed>> $blocks
 * @return array{id: int, log: string}
 */
function optelya_seed_page(?WP_Post $page, string $slug, string $status, array $head, array $blocks): array
{
    $current = $page !== null ? optelya_rows(optelya_field(OptelyaFlexibleBlock::FIELD_KEY, $page->ID)) : [];
    $written = implode('', array_map(static fn(array $block): string => optelya_text($block['text'] ?? ''), $current));

    if ($page !== null && $current !== [] && md5($written) !== OPTELYA_FIRST_PRIVACY_TEXT_HASH) {
        return ['id' => $page->ID, 'log' => sprintf('« %s » déjà remplie, inchangée.', $page->post_title)];
    }

    $pageId = $page !== null ? $page->ID : (int) wp_insert_post([
        'post_type' => 'page',
        'post_status' => $status,
        'post_title' => $head['title'],
        'post_name' => $slug,
        'post_author' => (int) get_post_field('post_author', (int) get_option('page_on_front')),
    ]);

    if ($page !== null && $status === 'publish' && $page->post_status !== 'publish') {
        wp_update_post(['ID' => $pageId, 'post_status' => 'publish']);
    }

    update_field('field_optelya_page_flexible_head', $head, $pageId);
    update_field(OptelyaFlexibleBlock::FIELD_KEY, $blocks, $pageId);

    return ['id' => $pageId, 'log' => sprintf('« %s » remplie (%s).', $head['title'], get_post_status($pageId))];
}

/**
 * Both pages must be reachable from every page: links in the footer.
 *
 * @param list<int> $pageIds
 */
function optelya_seed_legal_links(array $pageIds): string
{
    $menuId = optelya_menu_id(OptelyaMenuLocation::Legal);

    if ($menuId === 0) {
        $name = 'Informations légales';
        $created = wp_get_nav_menu_object($name) ?: wp_create_nav_menu($name);
        $menuId = is_int($created) ? $created : (int) ($created->term_id ?? 0);
        set_theme_mod('nav_menu_locations', [OptelyaMenuLocation::Legal->value => $menuId] + get_nav_menu_locations());
    }

    $linked = array_map(static fn(object $item): int => (int) $item->object_id, array_filter(wp_get_nav_menu_items($menuId) ?: [], static fn(object $item): bool => $item->object === 'page'));

    foreach (array_diff($pageIds, $linked) as $pageId) {
        wp_update_nav_menu_item($menuId, 0, [
            'menu-item-type' => 'post_type',
            'menu-item-object' => 'page',
            'menu-item-object-id' => $pageId,
            'menu-item-status' => 'publish',
        ]);
    }

    return 'Liens légaux en pied de page.';
}

/**
 * @return list<array{title: string, text: string}> One per « ## title ».
 */
function optelya_seed_titled_texts(string $text): array
{
    return array_map(static function (string $section): array {
        [$title, $body] = explode("\n", $section, 2);

        return ['title' => trim($title), 'text' => trim($body)];
    }, array_slice((array) preg_split('/^## /m', $text), 1));
}

/**
 * @return list<array<string, string>>
 */
function optelya_seed_text_blocks(string $text): array
{
    return array_map(static fn(array $section): array => ['acf_fc_layout' => OptelyaFlexibleBlock::Text->value] + $section, optelya_seed_titled_texts($text));
}

const OPTELYA_LEGAL_NOTICE = <<<'TEXT'
## 1. Éditeur du site

Conformément aux dispositions de la loi n° 2004-575 du 21 juin 2004 pour la confiance dans l’économie numérique (LCEN), il est précisé aux utilisateurs du site www.optelya.fr l’identité des différents intervenants dans le cadre de sa réalisation et de son suivi.

OPTELYA
Société par actions simplifiée unipersonnelle (SASU) au capital social de 5 000 €.

- Siège social : Parc Innolin – 3 rue du Golf – 33700 Mérignac – France
- SIREN : 132 352 824
- SIRET : 132 352 824 00016
- RCS : Bordeaux 132 352 824
- TVA intracommunautaire : FR42132352824
- Code APE : 46.51Z
- Courriel : contact@optelya.fr
- Site internet : www.optelya.fr

Directrice de la publication : Madame Marie Marchal, Présidente d’OPTELYA.

## 2. Hébergement du site

Le site internet est hébergé par la société suivante.

IONOS SARL
7 place de la Gare
57200 Sarreguemines – France

Téléphone : 09 70 80 89 11
Site internet : www.ionos.fr

## 3. Objet du site

Le site internet d’OPTELYA a pour vocation de présenter ses activités, ses solutions logicielles et ses services dédiés à l’ingénierie numérique et à l’innovation industrielle.

Il présente notamment des solutions dans les domaines suivants.

- Simulation numérique et analyse multiphysique.
- Optimisation et automatisation des processus d’ingénierie.
- Intelligence artificielle appliquée à l’ingénierie.
- Analyse et gestion des variations dimensionnelles et géométriques.
- Model-Based Definition (MBD) et Model-Based Enterprise (MBE).
- Interopérabilité et validation des données CAO.
- Maillage et simulation en mécanique des fluides.
- Dynamique multicorps et calcul de structures.
- Vérification de la conformité aux normes industrielles.

Le site propose également des contenus techniques, des études de cas, des publications, des brochures, des webinaires et des ressources documentaires destinés principalement aux professionnels de l’industrie, de la recherche et de l’enseignement.

## 4. Propriété intellectuelle

L’ensemble des éléments composant le site internet d’OPTELYA, notamment les textes, photographies, illustrations, graphismes, logos, vidéos, animations, documents techniques, études de cas, ainsi que la structure générale du site, sont protégés par les dispositions du Code de la propriété intellectuelle, dans la mesure où ils remplissent les conditions légales de protection.

Ces éléments appartiennent à OPTELYA ou à leurs propriétaires respectifs.

Toute reproduction, représentation, modification, adaptation, publication, transmission ou exploitation, totale ou partielle, de ces éléments, quel que soit le moyen ou le procédé utilisé, est interdite sans autorisation écrite préalable du titulaire des droits, sous réserve des exceptions prévues par la législation applicable.

Le téléchargement des documents mis à disposition sur le site n’entraîne aucun transfert de droits de propriété intellectuelle au bénéfice de l’utilisateur.

## 5. Marques et solutions logicielles de tiers

Les marques, noms commerciaux, logos, logiciels et technologies présentés sur ce site demeurent la propriété exclusive de leurs titulaires respectifs.

Sont notamment concernés les éditeurs et marques suivants.

- Sigmetrix
- Noesis Solutions
- Capvidia
- FunctionBay
- GridPro
- SDC Verifier

Cette liste est non exhaustive.

Les noms de produits, interfaces logicielles, captures d’écran, résultats de simulation, documentations techniques et autres contenus provenant de ces éditeurs restent soumis aux droits de propriété intellectuelle et aux conditions d’utilisation de leurs titulaires respectifs.

Leur présence sur le site d’OPTELYA ne confère à l’utilisateur aucun droit de propriété, de licence ou d’exploitation sur ces éléments.

## 6. Informations techniques et résultats de simulation

Les informations techniques diffusées sur ce site sont fournies à titre informatif et peuvent être modifiées à tout moment, notamment en fonction de l’évolution des solutions logicielles, des technologies et des normes industrielles.

Les performances, résultats de simulation, gains de productivité, réductions de coûts ou améliorations de performances présentés dans les études de cas et les publications correspondent à des contextes d’utilisation spécifiques.

Ils ne constituent pas une garantie de résultats identiques dans d’autres conditions d’utilisation.

Certaines illustrations, représentations graphiques et visualisations numériques peuvent avoir été réalisées ou enrichies à des fins pédagogiques ou illustratives, notamment à l’aide d’outils d’intelligence artificielle. Elles ne constituent pas nécessairement des résultats issus de calculs numériques validés expérimentalement.

Il appartient à chaque utilisateur de vérifier l’adéquation des solutions présentées à ses besoins, à ses contraintes techniques et aux exigences réglementaires et normatives applicables à son activité.

Les informations publiées sur ce site ne sauraient se substituer à une étude d’ingénierie, à une expertise technique ou à une validation industrielle spécifique.

## 7. Limitation de responsabilité

OPTELYA s’efforce de fournir sur son site des informations fiables, précises et régulièrement actualisées.

Toutefois, malgré le soin apporté à leur élaboration et à leur mise à jour, OPTELYA ne peut garantir l’exhaustivité ou l’absence d’erreurs dans les informations diffusées.

Dans les limites autorisées par la législation applicable, OPTELYA ne saurait être tenue responsable des conséquences résultant d’une mauvaise interprétation ou d’une utilisation inappropriée des informations et ressources disponibles sur le site.

OPTELYA se réserve le droit de modifier, suspendre ou interrompre temporairement l’accès à tout ou partie du site, notamment pour des raisons de maintenance, de sécurité ou d’évolution technique.

Les informations commerciales présentées sur le site sont communiquées à titre indicatif. Les engagements contractuels d’OPTELYA sont définis dans les offres commerciales, devis, contrats et conditions générales applicables.

## 8. Liens hypertextes

Le site d’OPTELYA peut contenir des liens hypertextes permettant d’accéder à des sites internet tiers, notamment ceux de ses partenaires, éditeurs de logiciels, organismes professionnels et institutions.

OPTELYA n’exerce aucun contrôle permanent sur ces sites et ne saurait être tenue responsable de leur contenu, de leur disponibilité ou de leurs pratiques en matière de protection des données personnelles.

L’utilisateur est invité à consulter les conditions d’utilisation et les politiques de confidentialité propres à ces sites.

## 9. Protection des données personnelles

OPTELYA accorde une importance particulière à la protection des données personnelles de ses utilisateurs, clients, prospects et partenaires.

Les données personnelles collectées par l’intermédiaire du site sont traitées conformément au Règlement général sur la protection des données (RGPD – Règlement UE 2016/679) et à la loi Informatique et Libertés du 6 janvier 1978 modifiée.

Ces données peuvent notamment être utilisées pour les finalités suivantes.

- Traitement des demandes de renseignements.
- Organisation de démonstrations logicielles.
- Gestion des demandes de téléchargement de ressources techniques.
- Inscription à des événements, formations et webinaires.
- Gestion de la relation commerciale.
- Communication d’informations techniques et commerciales dans le respect de la réglementation applicable.

Selon les conditions prévues par la réglementation, les utilisateurs disposent notamment de droits d’accès, de rectification, d’effacement, d’opposition, de limitation du traitement et de portabilité de leurs données personnelles.

Pour exercer ces droits, les utilisateurs peuvent contacter OPTELYA à l’adresse suivante.

contact@optelya.fr

Ou par courrier postal à l’adresse suivante.

OPTELYA – Protection des données personnelles
Parc Innolin – 3 rue du Golf
33700 Mérignac – France

Les utilisateurs disposent également du droit d’introduire une réclamation auprès de la Commission nationale de l’informatique et des libertés (CNIL).

www.cnil.fr

Pour davantage d’informations, veuillez consulter notre Politique de confidentialité.

## 10. Cookies et autres traceurs

Lors de la consultation du site, des cookies et autres traceurs peuvent être utilisés afin d’assurer son bon fonctionnement, d’améliorer l’expérience utilisateur et de mesurer son audience.

Les cookies strictement nécessaires au fonctionnement du site peuvent être déposés sans consentement préalable.

Les autres cookies soumis à consentement ne sont déposés qu’après acceptation de l’utilisateur.

L’utilisateur peut à tout moment modifier ses préférences ou retirer son consentement depuis le module de gestion des cookies accessible sur le site.

Pour davantage d’informations, veuillez consulter la partie « Cookies et données de navigation » de notre Politique de confidentialité.

## 11. Droit applicable

Les présentes mentions légales sont régies par le droit français.

En cas de différend relatif à l’utilisation du site internet, une solution amiable sera recherchée préalablement à toute procédure judiciaire.

À défaut d’accord amiable, le litige sera porté devant les juridictions compétentes conformément aux règles de droit applicables.

## 12. Modification des mentions légales

OPTELYA se réserve le droit de modifier les présentes mentions légales à tout moment afin de tenir compte des évolutions législatives, réglementaires, technologiques ou organisationnelles.

L’utilisateur est invité à les consulter régulièrement.
TEXT;

const OPTELYA_PRIVACY_POLICY = <<<'TEXT'
## 1. Notre engagement

Chez OPTELYA, nous accordons une importance particulière à la confidentialité de vos informations et à la protection de vos données personnelles.

La présente politique de confidentialité vous informe sur la manière dont nous collectons et utilisons vos données lorsque vous consultez notre site internet, prenez contact avec nos experts ou vous inscrivez à l'un de nos événements.

OPTELYA s'engage à respecter les dispositions du Règlement général sur la protection des données (RGPD) et de la loi Informatique et Libertés modifiée.

## 2. Responsable du traitement

Le responsable du traitement des données personnelles collectées sur ce site est la société OPTELYA.

OPTELYA
Parc Innolin – 3 rue du Golf
33700 Mérignac – France
RCS Bordeaux 132 352 824

Courriel : contact@optelya.fr

## 3. Données personnelles collectées

Dans le cadre de l'utilisation de notre site internet, nous collectons les informations que vous nous communiquez volontairement au moyen de nos formulaires.

Demande de contact

Lorsque vous souhaitez échanger avec un expert OPTELYA, les informations suivantes vous sont demandées.

- Nom et prénom.
- Adresse électronique professionnelle.
- Société.
- Numéro de téléphone (facultatif).
- Description succincte de votre projet (facultatif).

Inscription à un événement ou à un webinaire

Lors de votre inscription, les informations suivantes peuvent être collectées.

- Nom et prénom.
- Adresse électronique professionnelle.
- Société.
- Fonction professionnelle (facultatif).
- Autorisation de recevoir des communications ultérieures (facultatif).

Les champs obligatoires sont nécessaires au traitement de votre demande ou de votre inscription.

La consultation de nos pages et le téléchargement libre des documentations techniques ne nécessitent aucune communication préalable de vos coordonnées personnelles.

## 4. Utilisation de vos données

Les informations recueillies sont utilisées afin de :

- Répondre à vos demandes de renseignements.
- Vous mettre en relation avec un expert OPTELYA.
- Comprendre vos besoins et vous proposer des solutions adaptées.
- Organiser une présentation ou une démonstration de nos solutions.
- Gérer votre inscription à nos événements et webinaires.
- Vous adresser les confirmations et rappels associés.
- Vous informer de nos prochains événements lorsque vous avez accepté de recevoir ces communications.

Ces traitements reposent, selon leur finalité, sur notre intérêt légitime à répondre aux sollicitations professionnelles, sur l'exécution de mesures précontractuelles ou sur votre consentement.

Vous pouvez retirer votre consentement à tout moment.

## 5. Confidentialité et destinataires des données

Les informations recueillies sont destinées aux personnes habilitées au sein d'OPTELYA chargées du traitement de votre demande.

Elles peuvent également être accessibles à nos prestataires techniques dans le cadre des services nécessaires au fonctionnement du site et à la gestion de nos échanges.

Lorsque votre demande nécessite l'intervention d'un éditeur de logiciels partenaire, certaines informations strictement nécessaires peuvent lui être communiquées dans le respect de la réglementation applicable.

OPTELYA veille à préserver la confidentialité des informations professionnelles et techniques que vous lui communiquez.

Vos données personnelles ne sont ni vendues ni louées à des tiers.

## 6. Durée de conservation

Vos données personnelles sont conservées pendant une durée proportionnée aux objectifs pour lesquels elles ont été collectées.

- Demandes de contact — Pendant la durée nécessaire au traitement et au suivi de votre demande.
- Prospection commerciale — Jusqu'à trois ans après la collecte de vos données ou votre dernier contact avec OPTELYA à votre initiative.
- Inscriptions aux événements et webinaires — Trois mois après la tenue de l'événement.
- Communications complémentaires acceptées — Jusqu'au retrait de votre consentement, dans la limite de la durée de conservation applicable à la prospection.

À l'expiration de ces délais, les données sont supprimées ou anonymisées, sauf obligation légale de conservation ou nécessité de défendre des droits en justice.

## 7. Sécurité des données

OPTELYA met en œuvre des mesures techniques et organisationnelles adaptées afin de préserver la confidentialité, l'intégrité et la sécurité de vos données personnelles.

Notre objectif est de prévenir tout accès non autorisé, toute divulgation, altération ou perte des informations qui nous sont confiées.

## 8. Cookies et données de navigation

Lors de votre navigation sur notre site, certaines données techniques peuvent être traitées afin d'assurer son fonctionnement et sa sécurité.

Lorsque des cookies ou traceurs soumis à consentement sont utilisés, votre accord préalable est requis. Vous pouvez alors accepter, refuser ou modifier vos préférences à tout moment.

Avec votre accord, Google Analytics mesure les pages vues, leur provenance et le type d’appareil. Ces données sont conservées 14 mois au maximum. Google peut les traiter aux États-Unis, dans le cadre du Data Privacy Framework.

Un cookie retient votre choix pendant six mois. Les cookies de Google Analytics (_ga et _ga_ suivi d’un identifiant) ne sont déposés qu’avec votre accord, pour 13 mois au maximum. Vous pouvez changer d’avis à tout moment avec « Gérer mes cookies », en bas de chaque page.

## 9. Vos droits

Conformément à la réglementation applicable, vous disposez, selon les conditions prévues par le RGPD, des droits suivants.

- Droit d'accès à vos données personnelles.
- Droit de rectification.
- Droit à l'effacement.
- Droit à la limitation du traitement.
- Droit d'opposition, notamment à la prospection commerciale.
- Droit à la portabilité de vos données.
- Droit de retirer votre consentement à tout moment.

Pour exercer vos droits, vous pouvez nous contacter par courrier électronique à l'adresse suivante.

contact@optelya.fr

Ou par courrier postal.

OPTELYA – Protection des données personnelles
Parc Innolin – 3 rue du Golf
33700 Mérignac – France

Nous répondrons à votre demande dans les meilleurs délais et, en principe, dans un délai maximal d'un mois.

Vous disposez également du droit d'introduire une réclamation auprès de la Commission nationale de l'informatique et des libertés (CNIL).

www.cnil.fr

## 10. Modification de la politique de confidentialité

OPTELYA peut être amenée à faire évoluer la présente politique de confidentialité afin de tenir compte des évolutions réglementaires, technologiques ou fonctionnelles de son site internet.

La date de dernière mise à jour figure en haut de cette page.
TEXT;

const OPTELYA_SERVICES = <<<'TEXT'
## Études d’ingénierie

Quelles tolérances pouvez-vous élargir sans compromettre l’assemblage ? Quelle variante offre le meilleur compromis entre masse, coût et performance ?

OPTELYA réalise des études sur l’ensemble de ses domaines d’expertise. Vous pouvez nous confier une analyse ponctuelle ou une partie de votre projet, que vous disposiez ou non des logiciels nécessaires en interne.

## Études techniques sur cahier des charges

Vous souhaitez lever une difficulté sur un modèle, vérifier vos paramètres de calcul ou mettre en place une méthode de travail ? Un spécialiste intervient pour travailler avec vos équipes sur un projet en cours.

Avant l’intervention, nous convenons ensemble des objectifs, des fichiers à préparer et du temps nécessaire. À l’issue de la séance, nous faisons le point sur les difficultés résolues et les actions à poursuivre.

## Maintenance des logiciels

Selon les conditions prévues par chaque éditeur, le contrat de maintenance vous donne accès aux nouvelles versions du logiciel et à une assistance de l’éditeur à l’utilisation par téléphone, par courriel ou par partage d’écran.

Mises à jour et licences. Nous vous indiquons comment télécharger les nouvelles versions et vous accompagnons dans les démarches auprès de l’éditeur lorsqu’une mise à jour nécessite un nouveau code d’activation ou fichier de licence.

Diagnostic et suivi des anomalies. Nous examinons avec vous les conditions dans lesquelles le problème apparaît et cherchons à le reproduire. Si une anomalie logicielle est identifiée, nous transmettons le dossier à l’éditeur et assurons le suivi de la demande. Lorsque c’est possible, nous proposons une solution de contournement en attendant le correctif.

## Formations en ligne

Selon la solution utilisée et le niveau des participants, nous vous orientons vers un parcours adapté à vos objectifs, de la découverte des fonctions essentielles à l’approfondissement d’une méthode de travail.

Pour certaines solutions, une formation dans vos locaux peut être étudiée sur demande, en fonction du programme et de la disponibilité des intervenants.
TEXT;

const OPTELYA_SERVICES_STUDIES = <<<'TEXT'
## Tolérancement et assemblage

Nous analysons les chaînes de cotes et l’effet des variations de fabrication sur les jeux, les alignements et le fonctionnement du produit. Nous identifions les cotes qui ont le plus d’influence sur le résultat.

## Données CAO 3D et qualité

Nous comparons les modèles avant et après conversion pour détecter les écarts de géométrie et vérifier que les cotes, les tolérances et les annotations restent exploitables en fabrication et en contrôle.

## Simulation mécanique

Nous étudions le mouvement des mécanismes, les contacts entre pièces et les efforts transmis en fonctionnement afin de comparer plusieurs choix de conception.

## Maillage et simulation des écoulements

Nous préparons des maillages structurés adaptés à la géométrie étudiée et affinons les zones où les variations de vitesse ou de pression exigent davantage de précision.

## Calcul de structures

Nous exploitons les résultats de calcul pour vérifier la résistance, la stabilité ou la tenue en fatigue des structures au regard des critères normatifs retenus pour le projet.

## Optimisation et automatisation

Nous automatisons les calculs répétitifs, évaluons l’influence des paramètres de conception et comparons les variantes selon vos objectifs de performance, de masse ou de coût.
TEXT;

const OPTELYA_SERVICES_METHOD = <<<'TEXT'
Nous définissons ensemble la question à trancher, les données disponibles, les critères de validation et les livrables attendus. À l’issue de l’étude, nous présentons les hypothèses, les résultats et leurs limites, puis les actions que nous vous recommandons.
TEXT;
