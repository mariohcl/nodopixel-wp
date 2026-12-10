<?php
/**
 * Cabecera: <head>, preloader, header fijo, menú grande y botón "volver arriba".
 * Todo el contenido va dentro de #smooth-wrapper / #smooth-content (GSAP ScrollSmoother).
 */
defined( 'ABSPATH' ) || exit;

$np_correo = np_get( 'gen_correo' );
$np_tel    = trim( (string) np_get( 'gen_telefono' ) );
$np_wsp    = preg_replace( '/\D+/', '', (string) np_get( 'gen_whatsapp' ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<a class="np-skip" href="#contenido">Saltar al contenido</a>

	<!-- Preloader -->
	<div class="np-pre" id="np-pre" aria-hidden="true">
		<div class="np-pre__inner">
			<div class="np-pre__mark">
				<?php np_part( 'logo-mark', array( 'id' => 'pre' ) ); ?>
			</div>
			<div class="np-pre__bar"><span class="np-pre__fill"></span></div>
			<span class="np-pre__pct">0</span>
		</div>
	</div>

	<!-- Header -->
	<header class="np-header<?php echo np_starts_dark() ? ' is-on-dark' : ''; ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="np-header__logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — inicio">
			<span class="np-logo-mark"><?php np_part( 'logo-mark', array( 'id' => 'hdr' ) ); ?></span>
			<span class="np-logo-word">
				<img class="np-logo-word--light" src="<?php echo esc_url( np_asset( 'img/wordmark-nodopixel-light.svg' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="241" height="121">
				<img class="np-logo-word--dark" src="<?php echo esc_url( np_asset( 'img/wordmark-nodopixel-dark.svg' ) ); ?>" alt="" aria-hidden="true" width="241" height="121">
			</span>
		</a>

		<div class="np-header__actions">
			<a href="<?php echo esc_url( np_page_url( 'contacto' ) ); ?>" class="np-btn-pill">Conversemos</a>
			<button class="np-burger" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="np-menu">
				<span class="np-burger__lines"><i></i><i></i></span>
			</button>
		</div>
	</header>

	<!-- Menú (ola de pixeles) -->
	<div class="np-menu" id="np-menu" role="dialog" aria-modal="true" aria-label="Menú" hidden>
		<div class="np-menu__pixels" aria-hidden="true"></div>

		<div class="np-menu__panel">
			<nav class="np-menu__nav" aria-label="Principal">
				<p class="np-menu__label"><span class="np-dot" aria-hidden="true"></span> Menú</p>
				<ul class="np-menu__links">
					<?php np_menu_items( 'principal' ); ?>
				</ul>
			</nav>

			<aside class="np-menu__side">
				<div class="np-menu__block">
					<p class="np-menu__label">Conversemos</p>
					<?php if ( $np_tel ) : ?>
						<a class="np-menu__big" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $np_tel ) ); ?>"><?php echo esc_html( $np_tel ); ?></a>
					<?php elseif ( $np_correo ) : ?>
						<a class="np-menu__big" href="<?php echo esc_url( 'mailto:' . antispambot( $np_correo ) ); ?>"><?php echo esc_html( antispambot( $np_correo ) ); ?></a>
					<?php else : ?>
						<a class="np-menu__big" href="<?php echo esc_url( np_page_url( 'contacto' ) ); ?>">Escríbenos</a>
					<?php endif; ?>
					<?php if ( $np_wsp ) : ?>
						<a class="np-menu__line" href="<?php echo esc_url( 'https://wa.me/' . $np_wsp ); ?>" target="_blank" rel="noopener">Escríbenos por WhatsApp</a>
					<?php elseif ( $np_tel && $np_correo ) : ?>
						<a class="np-menu__line" href="<?php echo esc_url( 'mailto:' . antispambot( $np_correo ) ); ?>"><?php echo esc_html( antispambot( $np_correo ) ); ?></a>
					<?php endif; ?>
				</div>
				<div class="np-menu__block">
					<p class="np-menu__label">Explora</p>
					<a class="np-menu__line" href="<?php echo esc_url( np_page_url( 'servicios' ) ); ?>">Servicios</a>
					<a class="np-menu__line" href="<?php echo esc_url( np_page_url( 'nosotros' ) ); ?>">Nosotros</a>
					<a class="np-menu__line" href="<?php echo esc_url( np_page_url( 'proceso' ) ); ?>">Proceso</a>
				</div>
				<div class="np-menu__block np-menu__foot">
					<span><?php np_e( 'gen_menu_lema' ); ?></span>
					<span><?php echo esc_html( np_year() ); ?> © <?php bloginfo( 'name' ); ?></span>
				</div>
			</aside>
		</div>
	</div>

	<!-- Volver arriba (progreso en pixeles) -->
	<button class="np-totop" type="button" aria-label="Volver arriba">
		<span class="np-totop__pix" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
		<svg class="np-totop__arrow" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 13V3M3.5 7.5 8 3l4.5 4.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/></svg>
		<span class="np-totop__label">Arriba</span>
	</button>

	<div id="smooth-wrapper">
	<div id="smooth-content">

	<main id="contenido">
