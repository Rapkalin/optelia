<?php

/**
 * Site header: logo (or the site name without one), navigation from the
 * "En-tête" menu, button from the site settings (Settings → Configuration).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$cta = optelya_contact_link();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>"><?php esc_html_e('Aller au contenu', 'optelya'); ?></a>

<header <?php echo optelya_header_attributes(); ?> data-site-header>
    <div class="site-header__inner">
        <?php get_template_part('components/site-brand'); ?>

        <?php /* Shown only when scripts run (assets/styles/partials/_header.scss). */ ?>
        <button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
            <span class="site-header__toggle-bars" aria-hidden="true"></span>
            <span class="visually-hidden"><?php esc_html_e('Menu', 'optelya'); ?></span>
        </button>

        <nav id="site-nav" class="site-header__nav" aria-label="<?php esc_attr_e('Navigation principale', 'optelya'); ?>">
            <?php /* The button again, at the top of the folded menu on small screens: the bar keeps room for a 55px logo. Only one of the two is displayed. */ ?>
            <?php get_template_part('components/link', null, ['link' => $cta, 'class' => 'button button--small site-header__menu-cta']); ?>
            <?php get_template_part('components/menu-links', null, ['location' => OptelyaMenuLocation::Header, 'class' => 'site-header__menu', 'submenus' => true]); ?>
        </nav>

        <?php get_template_part('components/link', null, ['link' => $cta, 'class' => 'button button--small site-header__cta']); ?>
    </div>
</header>
