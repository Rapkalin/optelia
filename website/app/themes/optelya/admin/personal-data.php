<?php

/**
 * Contact → Données personnelles: one line per contact request and per
 * registration, the latest first. See inc/personal-data.php.
 *
 * @param list<array{id: int, form: string, name: string, email: string, page: string, url: string, received: DateTimeImmutable, erased: ?DateTimeImmutable}> $args['rows']
 * @param int    $args['total']
 * @param string $args['search']
 * @param int    $args['page']
 * @param int    $args['pages']
 * @param bool   $args['erased']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$rows = (array) ($args['rows'] ?? []);
$search = (string) ($args['search'] ?? '');
$screenUrl = admin_url('admin.php?page=' . OptelyaAdminScreen::PERSONAL_DATA_PAGE);
$dateFormat = __('d/m/Y', 'optelya');
?>
<div class="wrap">
    <h1 class="wp-heading-inline"><?php esc_html_e('Données personnelles', 'optelya'); ?></h1>
    <hr class="wp-header-end">

    <?php if (! empty($args['erased'])) : ?>
        <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Données effacées.', 'optelya'); ?></p></div>
    <?php endif; ?>

    <p>
        <?php printf(
            /* translators: %d: months */
            esc_html__('Ce que les formulaires du site conservent : qui a écrit ou s’est inscrit, et depuis quelle page. Une demande de contact est effacée %d mois après son envoi (son message reste dans l’e-mail reçu), une inscription 3 mois après la fin de l’événement. « Effacer » supprime aussitôt une ligne, à la demande de la personne ; une inscription effacée rend sa place.', 'optelya'),
            (int) OptelyaPersonalData::MONTHS_KEPT,
        ); ?>
    </p>

    <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>" class="search-form">
        <input type="hidden" name="page" value="<?php echo esc_attr(OptelyaAdminScreen::PERSONAL_DATA_PAGE); ?>">
        <p class="search-box">
            <label class="screen-reader-text" for="optelya-personal-data-search"><?php esc_html_e('Chercher un nom, un e-mail ou une page', 'optelya'); ?></label>
            <input type="search" id="optelya-personal-data-search" name="s" value="<?php echo esc_attr($search); ?>">
            <button type="submit" class="button"><?php esc_html_e('Chercher', 'optelya'); ?></button>
        </p>
    </form>

    <p>
        <?php printf(
            /* translators: %d: number of lines */
            esc_html(_n('%d ligne', '%d lignes', (int) ($args['total'] ?? 0), 'optelya')),
            (int) ($args['total'] ?? 0),
        ); ?>
        <?php if ($search !== '') : ?>
            — <a href="<?php echo esc_url($screenUrl); ?>"><?php esc_html_e('tout afficher', 'optelya'); ?></a>
        <?php endif; ?>
    </p>

    <table class="widefat striped">
        <thead>
            <tr>
                <th scope="col"><?php esc_html_e('Formulaire', 'optelya'); ?></th>
                <th scope="col"><?php esc_html_e('Nom et prénom', 'optelya'); ?></th>
                <th scope="col"><?php esc_html_e('E-mail', 'optelya'); ?></th>
                <th scope="col"><?php esc_html_e('Page du formulaire', 'optelya'); ?></th>
                <th scope="col"><?php esc_html_e('Adresse du formulaire', 'optelya'); ?></th>
                <th scope="col"><?php esc_html_e('Reçu le', 'optelya'); ?></th>
                <th scope="col"><?php esc_html_e('Effacé le', 'optelya'); ?></th>
                <th scope="col"><span class="screen-reader-text"><?php esc_html_e('Action', 'optelya'); ?></span></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []) : ?>
                <tr><td colspan="8"><?php esc_html_e('Aucune donnée.', 'optelya'); ?></td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row) : ?>
                <tr>
                    <td><?php echo esc_html($row['form']); ?></td>
                    <td><?php echo esc_html($row['name']); ?></td>
                    <td><a href="<?php echo esc_url('mailto:' . $row['email']); ?>"><?php echo esc_html($row['email']); ?></a></td>
                    <td><?php echo esc_html($row['page'] !== '' ? $row['page'] : '—'); ?></td>
                    <td><a href="<?php echo esc_url($row['url']); ?>"><?php echo esc_html(wp_parse_url($row['url'], PHP_URL_PATH) ?: $row['url']); ?></a></td>
                    <td><?php echo esc_html(wp_date($dateFormat, $row['received']->getTimestamp())); ?></td>
                    <td><?php echo esc_html($row['erased'] !== null ? wp_date($dateFormat, $row['erased']->getTimestamp()) : '—'); ?></td>
                    <td>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm(<?php echo esc_attr(wp_json_encode(__('Effacer définitivement ces données ?', 'optelya'))); ?>);">
                            <input type="hidden" name="action" value="<?php echo esc_attr(OPTELYA_ERASE_ACTION); ?>">
                            <input type="hidden" name="id" value="<?php echo esc_attr((string) $row['id']); ?>">
                            <?php wp_nonce_field(OPTELYA_ERASE_ACTION . '_' . $row['id']); ?>
                            <button type="submit" class="button-link button-link-delete" aria-label="<?php echo esc_attr(sprintf(
                                /* translators: %s: e-mail address */
                                __('Effacer les données de %s', 'optelya'),
                                $row['email'],
                            )); ?>"><?php esc_html_e('Effacer', 'optelya'); ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ((int) ($args['pages'] ?? 1) > 1) : ?>
        <p class="tablenav-pages">
            <?php echo wp_kses_post((string) paginate_links([
                'base' => add_query_arg('paged', '%#%', $search !== '' ? add_query_arg('s', rawurlencode($search), $screenUrl) : $screenUrl),
                'format' => '',
                'current' => (int) ($args['page'] ?? 1),
                'total' => (int) ($args['pages'] ?? 1),
            ])); ?>
        </p>
    <?php endif; ?>
</div>
