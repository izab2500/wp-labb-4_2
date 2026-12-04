
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

        <ul id="primary-menu">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Hem</a></li>
            <li><a href="<?php echo esc_url(home_url('/om-oss/')); ?>">Om oss</a></li>
            <li><a href="<?php echo esc_url(home_url('/tjanster/')); ?>">Tjänster</a></li>
            <li><a href="<?php echo esc_url(home_url('/nyheter/')); ?>">Nyheter</a></li>
            <li><a href="<?php echo esc_url(home_url('/kontakt/')); ?>">Kontakt</a></li>
        </ul>

    </nav>

</header>
