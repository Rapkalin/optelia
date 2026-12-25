<?php

/**
 * Contact block (target of every "talk to an expert" link): intro, steps and
 * the form, handled by inc/contact.php — or, on an event page, the
 * registration form (inc/registrations.php). It works without JavaScript;
 * after a failure the page comes back with what was typed.
 *
 * @param OptelyaForm  $args['form']    Default: the contact form.
 * @param string       $args['title']
 * @param string       $args['lead']
 * @param list<string> $args['steps']
 * @param string       $args['notice']
 * @param string       $args['consent'] Label of the box « may Optelya contact you again? »; none when empty.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// A hyphenated word stays whole (« Parlons-en » never ends a line on « Parlons- »): word joiner after the hyphen.
// French punctuation never starts a line (« cas ? »): no-break space before it.
$title = (string) preg_replace(['/(?<=\p{L})-(?=\p{L})/u', '/ (?=[?!:;])/u'], ["-\u{2060}", "\u{00A0}"], (string) ($args['title'] ?? ''));
$lead = (string) ($args['lead'] ?? '');
$steps = (array) ($args['steps'] ?? []);
$notice = (string) ($args['notice'] ?? '');
$form = $args['form'] ?? OptelyaForm::Contact;
$form = $form instanceof OptelyaForm ? $form : OptelyaForm::Contact;
$consent = (string) ($args['consent'] ?? '');
$consentId = 'contact-consent';
$state = optelya_contact_state();
$outcome = $state['outcome'];
?>
<section id="<?php echo esc_attr(OptelyaSection::Contact->value); ?>" class="section section--contact">
    <div class="contact">
        <div class="contact__intro">
            <?php if ($title !== '') : ?>
                <h2 class="section-title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if ($lead !== '') : ?>
                <p class="contact__lead"><?php echo esc_html($lead); ?></p>
            <?php endif; ?>
            <?php if ($steps !== []) : ?>
                <ol class="contact__steps">
                    <?php foreach ($steps as $index => $step) : ?>
                        <li class="contact__step">
                            <span class="contact__step-number"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                            <span><?php echo esc_html((string) $step); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>

        <form class="card contact-form" method="post" action="#<?php echo esc_attr(OptelyaContactForm::STATUS_ANCHOR); ?>" aria-label="<?php echo esc_attr($form->label()); ?>">
            <?php if ($outcome !== null) : ?>
                <p class="contact-form__status contact-form__status--<?php echo $outcome->isSuccess() ? 'success' : 'error'; ?>" role="<?php echo $outcome->isSuccess() ? 'status' : 'alert'; ?>" id="<?php echo esc_attr(OptelyaContactForm::STATUS_ANCHOR); ?>" tabindex="-1">
                    <?php echo esc_html($outcome->message()); ?>
                </p>
            <?php endif; ?>

            <p class="contact-form__legend"><?php esc_html_e('Tous les champs sont obligatoires, sauf mention « (facultatif) ».', 'optelya'); ?></p>

            <?php foreach ($form->fields() as $field) : ?>
                <?php
                $inputId = 'contact-' . $field->value;
                $errorId = $inputId . '-error';
                $isInvalid = in_array($field, $state['invalid'], true);
                ?>
                <div class="contact-form__field">
                    <label class="contact-form__label" for="<?php echo esc_attr($inputId); ?>">
                        <?php echo esc_html($field->label()); ?>
                        <?php if (! $field->isRequired()) : ?>
                            <span class="contact-form__optional"><?php esc_html_e('(facultatif)', 'optelya'); ?></span>
                        <?php endif; ?>
                    </label>
                    <input
                        class="contact-form__input"
                        id="<?php echo esc_attr($inputId); ?>"
                        name="<?php echo esc_attr($field->inputName()); ?>"
                        type="<?php echo esc_attr($field->inputType()); ?>"
                        autocomplete="<?php echo esc_attr($field->autocomplete()); ?>"
                        maxlength="<?php echo esc_attr((string) $field->maxLength()); ?>"
                        value="<?php echo esc_attr($state['values'][$field->value] ?? ''); ?>"
                        <?php if ($field->isRequired()) : ?>required<?php endif; ?>
                        <?php if ($isInvalid) : ?>aria-invalid="true" aria-describedby="<?php echo esc_attr($errorId); ?>"<?php endif; ?>
                    >
                    <?php if ($isInvalid) : ?>
                        <span class="contact-form__error" id="<?php echo esc_attr($errorId); ?>"><?php echo esc_html($field->errorMessage($state['values'][$field->value] ?? '')); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if ($consent !== '') : ?>
                <div class="contact-form__check">
                    <input id="<?php echo esc_attr($consentId); ?>" name="<?php echo esc_attr(OptelyaContactForm::CONSENT); ?>" type="checkbox" value="1" <?php checked(($state['values']['consent'] ?? '') === '1'); ?>>
                    <label for="<?php echo esc_attr($consentId); ?>">
                        <?php echo esc_html($consent); ?>
                        <span class="contact-form__optional"><?php esc_html_e('(facultatif)', 'optelya'); ?></span>
                    </label>
                </div>
            <?php endif; ?>

            <div class="contact-form__trap" aria-hidden="true">
                <label for="contact-<?php echo esc_attr(OptelyaContactForm::HONEYPOT); ?>"><?php esc_html_e('Ne pas remplir ce champ', 'optelya'); ?></label>
                <input id="contact-<?php echo esc_attr(OptelyaContactForm::HONEYPOT); ?>" name="<?php echo esc_attr(OptelyaContactForm::HONEYPOT); ?>" type="text" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="<?php echo esc_attr(OptelyaContactForm::ACTION_FIELD); ?>" value="<?php echo esc_attr($form->value); ?>">
            <input type="hidden" name="<?php echo esc_attr(OptelyaContactForm::TOKEN); ?>" value="<?php echo esc_attr(optelya_contact_token()); ?>">

            <button class="button button--large contact-form__submit" type="submit"><?php echo esc_html($form->submit()); ?></button>
            <?php if ($notice !== '') : ?>
                <p class="contact-form__notice"><?php echo esc_html($notice); ?></p>
            <?php endif; ?>
        </form>
    </div>
</section>
