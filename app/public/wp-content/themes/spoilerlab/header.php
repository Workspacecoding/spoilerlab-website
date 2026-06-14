<?php
/**
 * Theme header.
 *
 * @package SpoilerLab
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container header-inner">
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span class="brand-mark">SL</span>
                    <span><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>
        </div>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu">選單</button>
        <nav class="main-navigation" aria-label="<?php esc_attr_e('主選單', 'spoilerlab'); ?>">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id' => 'primary-menu',
                    'menu_class' => 'primary-menu',
                    'container' => false,
                    'depth' => 1,
                ));
            } else {
                spoilerlab_default_menu();
            }
            ?>
        </nav>
    </div>
</header>
