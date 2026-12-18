<?php

/**
 * Contact page (template G8): its head, then the contact form. Texts on the
 * page itself (inc/contact-pages.php).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$pageId = (int) get_queried_object_id();
?>

<main id="<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>">
    <?php get_template_part('components/hero', null, optelya_hero_head((array) optelya_field('head', $pageId), 'optelya_local_link') + ['breadcrumb' => optelya_contact_breadcrumb(OptelyaContactPage::Contact)]); ?>
    <?php get_template_part('components/contact-block', null, optelya_contact_of(optelya_field('contact', $pageId), '')); ?>
</main>

<?php
get_footer();
