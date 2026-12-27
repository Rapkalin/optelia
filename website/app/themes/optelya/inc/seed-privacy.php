<?php

/**
 * TEMPORARY, 5.8.0 only: first text of the privacy policy. Delete this file,
 * its require (functions.php) and its line in optelya_seed() at the next
 * release: the text then lives in the admin.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Only fills a page without any block: a text typed in the admin always wins.
 */
function optelya_seed_privacy_page(): string
{
    if (! optelya_has_acf()) {
        return 'ACF absent : politique de confidentialité non posée, elle sera rejouée.';
    }

    $page = get_post((int) get_option('wp_page_for_privacy_policy')) ?? get_page_by_path('privacy-policy');

    if (! $page instanceof WP_Post || $page->post_type !== 'page') {
        return 'Politique de confidentialité : page introuvable, rien posé.';
    }

    if (optelya_rows(optelya_field(OptelyaFlexibleBlock::FIELD_KEY, $page->ID)) !== []) {
        return 'Politique de confidentialité déjà remplie.';
    }

    if ($page->post_name === 'privacy-policy') {
        wp_update_post(['ID' => $page->ID, 'post_title' => 'Politique de confidentialité', 'post_name' => 'politique-de-confidentialite']);
    }

    update_field('field_optelya_page_flexible_head', [
        'title' => 'Politique de confidentialité',
        'lead' => 'Quelles données ce site recueille, pourquoi, pour combien de temps, et comment exercer vos droits.',
        'primary_link' => ['title' => 'Exercer mes droits', 'url' => (string) get_permalink(optelya_contact_page_id(OptelyaContactPage::Contact)), 'target' => ''],
    ], $page->ID);
    update_field(OptelyaFlexibleBlock::FIELD_KEY, array_map(static fn(array $block): array => [
        'acf_fc_layout' => OptelyaFlexibleBlock::Text->value,
        'title' => $block[0],
        'text' => $block[1],
    ], optelya_seed_privacy_texts()), $page->ID);
    update_option('wp_page_for_privacy_policy', $page->ID);

    return 'Politique de confidentialité remplie.' . optelya_seed_privacy_link($page->ID);
}

/**
 * The policy must be reachable from every page: a link in the footer.
 */
function optelya_seed_privacy_link(int $pageId): string
{
    $menuId = optelya_menu_id(OptelyaMenuLocation::Legal);

    if ($menuId === 0) {
        return ' Aucun menu « mentions » en pied de page : lien à ajouter à la main.';
    }

    foreach (wp_get_nav_menu_items($menuId) ?: [] as $item) {
        if ($item->object === 'page' && (int) $item->object_id === $pageId) {
            return '';
        }
    }

    wp_update_nav_menu_item($menuId, 0, [
        'menu-item-type' => 'post_type',
        'menu-item-object' => 'page',
        'menu-item-object-id' => $pageId,
        'menu-item-status' => 'publish',
    ]);

    return ' Lien ajouté au menu du pied de page.';
}

/**
 * @return list<array{string, string}> Title and text of each block.
 */
function optelya_seed_privacy_texts(): array
{
    return [
        ['Qui est responsable de vos données ?', "Optelya, 3 rue du Golf, 33701 Mérignac, France.\n\nPour toute question sur vos données, écrivez-nous par le formulaire de la page Contact ou par courrier à cette adresse."],
        ['Quelles données, et pourquoi ?', "Demande de contact : nom, e-mail, société et, si vous les indiquez, téléphone et projet. Elles servent à vous répondre. Base légale : notre intérêt légitime à traiter les demandes reçues.\n\nInscription à un événement : les informations saisies dans le formulaire. Elles servent à gérer votre inscription et à vous envoyer sa confirmation et un rappel. Base légale : l’exécution de votre demande.\n\nMesure d’audience : pages vues, provenance et type d’appareil, avec Google Analytics, uniquement si vous l’acceptez. Base légale : votre consentement.\n\nSécurité : une empreinte de votre adresse IP, gardée une heure, limite les envois abusifs de formulaires. Base légale : notre intérêt légitime à protéger le site."],
        ['Combien de temps sont-elles conservées ?', "Demande de contact : trois mois sur le site. L’e-mail que nous recevons est conservé trois ans au maximum après notre dernier échange.\n\nInscription à un événement : trois mois après la fin de l’événement.\n\nMesure d’audience : 14 mois au maximum."],
        ['Qui y a accès ?', "L’équipe d’Optelya, notre hébergeur IONOS et, si vous acceptez la mesure d’audience, Google. Google peut traiter ces données aux États-Unis, dans le cadre du Data Privacy Framework.\n\nVos données ne sont jamais vendues."],
        ['Cookies', "Un cookie retient votre choix pendant six mois.\n\nLes cookies de Google Analytics (_ga et _ga_ suivi d’un identifiant) ne sont déposés qu’avec votre accord, pour 13 mois au maximum.\n\nVous pouvez changer d’avis à tout moment avec « Gérer mes cookies », en bas de chaque page."],
        ['Vos droits', "Vous pouvez demander l’accès à vos données, leur rectification, leur effacement, leur limitation ou leur portabilité, vous opposer à leur utilisation et retirer votre consentement. Nous répondons sous un mois.\n\nSi la réponse ne vous convient pas, vous pouvez saisir la CNIL, sur cnil.fr."],
    ];
}
