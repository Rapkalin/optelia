<?php

/**
 * Page not found (template G9). Texts in Settings → Configuration, tab
 * « Pages d'erreur »; a card per list shown (optelya_not_found_cards()).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$name = __('Page introuvable', 'optelya');
$head = optelya_system_head(OptelyaSetting::NotFoundHead);
// The page still has a title without its settings (ACF missing, not seeded).
$head['title'] = $head['title'] !== '' ? $head['title'] : $name;
$cards = optelya_not_found_cards();
// The lead announces the cards (« Ces pages devraient vous aider. »): none, no lead.
$head['lead'] = $cards !== [] ? $head['lead'] : '';
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, $head + ['breadcrumb' => [optelya_breadcrumb_home(), ['label' => $name, 'url' => '']]]); ?>

    <?php if ($cards !== []) : ?>
        <section class="section">
            <div class="section__inner">
                <h2 class="visually-hidden"><?php esc_html_e('Pages du site', 'optelya'); ?></h2>
                <?php get_template_part('components/card-grid', null, ['cards' => $cards, 'keep_width' => true]); ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php
get_footer();
