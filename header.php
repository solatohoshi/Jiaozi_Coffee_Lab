<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<!-- Dynamic site description (used as default meta description) -->
    <meta name="description" content="<?php bloginfo('description'); ?>">
	
	
    <?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <nav class="site-nav">
        <div class="logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php 
                if (has_custom_logo()) {
                    the_custom_logo(); // dynamic logo from customizer
                }  ?>
                <p>JIAOZI COFFEE LAB</p>
            </a>
        </div>

        <button class="menu-toggle" aria-label="Toggle navigation">☰</button>

        <?php
        wp_nav_menu(array(
            'theme_location'  => 'primary',
            'container'       => 'div',
            'container_class' => 'menu',
            'menu_class'      => '',
            'fallback_cb'     => false,
        ));
        ?>

        <?php
$email = get_theme_mod('contact_button_email', 'bai9010@outlook.com');
$button_text = get_theme_mod('contact_button_text', 'Contact Me');
?>

<a class="contact-btn" href="mailto:<?php echo esc_attr($email); ?>">
    <?php echo esc_html($button_text); ?>
</a>
    </nav>
</header>