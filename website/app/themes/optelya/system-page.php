<?php

/**
 * The 500 (template G9) or the maintenance page (G10), written to a file by
 * inc/system-pages.php and served while WordPress cannot run. Hence no
 * wp_head(), no script and no menu: every link would lead back to the
 * failing site. The 500 keeps the head of the 404; the maintenance page has
 * neither header nor link.
 *
 * @param OptelyaSystemPage $args['page']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$page = $args['page'] ?? OptelyaSystemPage::ServerError;
$isMaintenance = $page === OptelyaSystemPage::Maintenance;
$head = optelya_system_head(OptelyaSetting::ServerErrorHead);
$title = $isMaintenance ? optelya_option_text(OptelyaSetting::MaintenanceTitle) : (string) $head['title'];
$siteName = get_bloginfo('name');
$stylesheet = 'dist/main.css';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?php echo esc_html($title !== '' ? $title . ' – ' . $siteName : $siteName); ?></title>
    <link rel="stylesheet" href="<?php echo esc_url(add_query_arg('ver', optelya_asset_version($stylesheet), get_template_directory_uri() . '/' . $stylesheet)); ?>">
</head>
<body>
<?php if ($isMaintenance) : ?>
    <main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>" class="maintenance">
        <div class="maintenance__inner">
            <span class="brand"><?php echo esc_html($siteName); ?></span>
            <h1 class="maintenance__title"><?php echo esc_html($title); ?></h1>
            <p class="maintenance__text"><?php echo nl2br(esc_html(optelya_option_text(OptelyaSetting::MaintenanceText))); ?></p>
        </div>
    </main>
<?php else : ?>
    <?php get_template_part('components/skip-link'); ?>
    <header <?php echo optelya_header_attributes(); ?>>
        <div class="site-header__inner">
            <?php get_template_part('components/site-brand'); ?>
        </div>
    </header>
    <main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
        <?php get_template_part('components/hero', null, $head); ?>
    </main>
<?php endif; ?>
</body>
</html>
