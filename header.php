<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>
<a class="skip" href="#continut">Sari la conținut</a>

<header class="site-head<?php echo is_front_page() ? ' site-head--over' : ''; ?>">
    <a class="site-head__logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Mediterraneo, prima pagină">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/img/logo.webp')); ?>" width="638" height="185" alt="Mediterraneo, Club de Vacanță">
    </a>

    <nav class="site-nav" id="meniu" aria-label="Meniu principal">
        <ul>
            <?php foreach (mtr_nav_items() as $label => $href) : ?>
                <li><a class="link" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a></li>
            <?php endforeach; ?>
        </ul>
        <a class="button button--small" href="<?php echo esc_url(mtr_book_href()); ?>">Rezervă</a>
    </nav>

    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="meniu">
        <span class="menu-toggle__open">Meniu</span><span class="menu-toggle__close">Închide</span>
    </button>
</header>

<a class="book-float button" href="<?php echo esc_url(mtr_book_href()); ?>">Rezervă</a>
