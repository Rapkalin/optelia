<?php

/**
 * Page of the personal link of each registration e-mail
 * (inc/registration-cancel.php): the event, two boxes and « Confirmer »,
 * then what was done — or why the link opens nothing.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$event = optelya_current_event();
$state = optelya_cancel_state();
$registration = $state['registration'];
$head = optelya_page_head(OptelyaCatalogSetting::CancelHead);
$heading = $state['heading'] !== null ? optelya_heading($state['heading']) : null;
$refused = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$checks = [
    OPTELYA_CANCEL_EVENT_FIELD => ['label' => optelya_catalog_text(OptelyaCatalogSetting::CancelEvent), 'checked' => ! $refused],
    OPTELYA_CANCEL_ALL_FIELD => ['label' => optelya_catalog_text(OptelyaCatalogSetting::CancelAll), 'checked' => false],
];
$errorId = 'cancel-error';
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, [
        'breadcrumb' => [optelya_breadcrumb_home(), optelya_breadcrumb_list(OptelyaPostType::Event), ['label' => __('Annuler mon inscription', 'optelya'), 'url' => '']],
        'eyebrow' => $head['eyebrow'],
        'title' => $head['title'] !== '' ? $head['title'] : __('Annuler mon inscription', 'optelya'),
        'lead' => $heading === null ? $head['lead'] : '',
    ]); ?>

    <section class="section">
        <div class="section__inner">
            <?php if ($heading !== null || $registration === null) : ?>
                <div class="cancel-form" id="<?php echo esc_attr(OptelyaContactForm::STATUS_ANCHOR); ?>" role="status">
                    <?php get_template_part('components/empty-state', null, ['title' => $heading['title'] ?? '', 'text' => $heading['intro'] ?? '']); ?>
                </div>
                <p>
                    <?php get_template_part('components/link', null, [
                        'link' => ['label' => __('Voir les autres événements', 'optelya'), 'url' => optelya_list_url(OptelyaPostType::Event), 'target' => ''],
                        'class' => 'button button--large',
                    ]); ?>
                </p>
            <?php else : ?>
                <form class="card contact-form cancel-form" method="post" action="<?php echo esc_url(optelya_registration_cancel_url($registration->ID)); ?>" aria-label="<?php esc_attr_e('Annuler mon inscription', 'optelya'); ?>" <?php echo $refused ? 'aria-describedby="' . esc_attr($errorId) . '"' : ''; ?>>
                    <p class="cancel-form__event">
                        <strong><?php echo esc_html($event['title']); ?></strong><br>
                        <?php echo esc_html(mb_ucfirst(optelya_registration_date($event))); ?>
                    </p>

                    <?php if ($refused) : ?>
                        <p class="contact-form__status contact-form__status--error" id="<?php echo esc_attr($errorId); ?>" role="alert"><?php esc_html_e('Cochez au moins une case.', 'optelya'); ?></p>
                    <?php endif; ?>

                    <?php foreach ($checks as $name => $check) : ?>
                        <div class="contact-form__check">
                            <input id="<?php echo esc_attr($name); ?>" name="<?php echo esc_attr($name); ?>" type="checkbox" value="1" <?php checked($check['checked']); ?>>
                            <label for="<?php echo esc_attr($name); ?>"><?php echo esc_html($check['label']); ?></label>
                        </div>
                    <?php endforeach; ?>

                    <input type="hidden" name="<?php echo esc_attr(OptelyaContactForm::ACTION_FIELD); ?>" value="<?php echo esc_attr(OPTELYA_CANCEL_ACTION); ?>">
                    <button class="button button--large contact-form__submit" type="submit"><?php esc_html_e('Confirmer', 'optelya'); ?></button>
                </form>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
get_footer();
