
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
    rel="icon"
    type="image/svg+xml"
    href="<?php echo esc_url(get_theme_file_uri('/assets/icons/favicon.svg')); ?>"
>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
        <img
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/logo.svg'); ?>"
            alt="IRONFORM – Startsida"
        >
    </a>

    <nav class="main-navigation" aria-label="Huvudnavigation">

        <button
            class="menu-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="primary-menu"
            aria-label="Öppna menyn"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_id'        => 'primary-menu',
                'fallback_cb'    => false,
            )
        );
        ?>

    </nav>

</header>
