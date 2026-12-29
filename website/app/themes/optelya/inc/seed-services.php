<?php

/**
 * TEMPORARY, 5.9.1 only: a draft « Services » page from the client's texts,
 * beside the page already created. Delete this file, its require
 * (functions.php) and its line in optelya_seed() at the next release.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

function optelya_seed_services_draft(): string
{
    $slug = 'services-proposition';

    if (! optelya_has_acf()) {
        return 'ACF absent : proposition de page Services non posée, elle sera rejouée.';
    }

    if (get_page_by_path($slug) !== null) {
        return 'Proposition de page Services déjà posée.';
    }

    $pageId = (int) wp_insert_post([
        'post_type' => 'page',
        'post_status' => 'draft',
        'post_title' => 'Services – proposition',
        'post_name' => $slug,
        'post_author' => (int) get_post_field('post_author', (int) get_option('page_on_front')),
    ]);

    update_field('field_optelya_page_flexible_head', [
        'title' => 'Services',
        'lead' => 'De la prise en main d’un logiciel à son utilisation sur un projet industriel, OPTELYA accompagne vos équipes.',
        'primary_link' => ['title' => 'Parler à un expert', 'url' => '#' . OptelyaSection::Contact->value, 'target' => ''],
    ], $pageId);
    update_field(OptelyaFlexibleBlock::FIELD_KEY, [
        ['acf_fc_layout' => OptelyaFlexibleBlock::Answers->value, 'heading' => ['title' => 'Nos services'], 'answers' => optelya_seed_titled_texts(OPTELYA_SERVICES)],
        ['acf_fc_layout' => OptelyaFlexibleBlock::Benefits->value, 'heading' => ['title' => 'Les études que vous pouvez nous confier'], 'benefits' => optelya_seed_titled_texts(OPTELYA_SERVICES_STUDIES)],
        ['acf_fc_layout' => OptelyaFlexibleBlock::Text->value, 'title' => 'Du cahier des charges aux recommandations', 'text' => OPTELYA_SERVICES_METHOD],
        ['acf_fc_layout' => OptelyaFlexibleBlock::Contact->value, 'contact' => ['title' => 'Parler à un expert'] + optelya_home_contact()],
    ], $pageId);

    return sprintf('Proposition de page Services posée en brouillon (page %d).', $pageId);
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

const OPTELYA_SERVICES = <<<'TEXT'
## Études sur cahier des charges

Quelles tolérances pouvez-vous élargir sans compromettre l’assemblage ? Quelle variante offre le meilleur compromis entre masse, coût et performance ?

OPTELYA réalise des études sur l’ensemble de ses domaines d’expertise. Vous pouvez nous confier une analyse ponctuelle ou une partie de votre projet, que vous disposiez ou non des logiciels nécessaires en interne.

## Assistance technique

Vous souhaitez lever une difficulté sur un modèle, vérifier vos paramètres de calcul ou mettre en place une méthode de travail ? Un spécialiste intervient pour travailler avec vos équipes sur un projet en cours.

Avant l’intervention, nous convenons ensemble des objectifs, des fichiers à préparer et du temps nécessaire. À l’issue de la séance, nous faisons le point sur les difficultés résolues et les actions à poursuivre.

## Maintenance logicielle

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
