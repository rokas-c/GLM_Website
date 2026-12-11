<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container site-header__inner">
		<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
			Gedimino<br>Lituanistinė<br>Mokykla
		</a>

		<nav class="desktop-nav" aria-label="Pagrindinė navigacija">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'glm_starter_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<a class="header-contact" href="<?php echo esc_url( glm_starter_page_url( 'susisiekti' ) ); ?>">
			Susisiekti
		</a>

		<details class="mobile-nav">
			<summary>Meniu</summary>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'mobile-menu',
					'fallback_cb'    => 'glm_starter_mobile_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</details>
	</div>
</header>

<main>
