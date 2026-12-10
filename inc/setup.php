<?php
/**
 * Soportes del tema, carga de CSS/JS, limpieza del <head> y velocidad.
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------
 * Soportes y menús
 * ------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'principal' => 'Menú principal (menú grande)',
		'footer'    => 'Menú del footer',
		'legal'     => 'Enlaces legales (footer)',
	) );
} );

/* Ancho máximo para los "sizes" de las imágenes grandes (fotos a pantalla completa). */
add_filter( 'max_srcset_image_width', fn() => 2560 );

/* ---------------------------------------------------------------
 * CSS y JS
 * ------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', function () {
	$v = fn( $rel ) => (string) @filemtime( NP_DIR . '/assets/' . $rel );

	wp_enqueue_style( 'nodopixel', np_asset( 'css/main.css' ), array(), $v( 'css/main.css' ) );

	// GSAP (licencia estándar gratuita) alojado en el tema: sin terceros y en caché del sitio.
	$args = array( 'in_footer' => true, 'strategy' => 'defer' );
	wp_register_script( 'gsap', np_asset( 'vendor/gsap/gsap.min.js' ), array(), '3.13.0', $args );
	wp_register_script( 'gsap-scrolltrigger', np_asset( 'vendor/gsap/ScrollTrigger.min.js' ), array( 'gsap' ), '3.13.0', $args );
	wp_register_script( 'gsap-scrollsmoother', np_asset( 'vendor/gsap/ScrollSmoother.min.js' ), array( 'gsap', 'gsap-scrolltrigger' ), '3.13.0', $args );
	wp_enqueue_script( 'nodopixel', np_asset( 'js/main.js' ), array( 'gsap', 'gsap-scrolltrigger', 'gsap-scrollsmoother' ), $v( 'js/main.js' ), $args );

	// El sitio no usa bloques en el front (solo texto en las páginas legales, con estilos propios).
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

/* Estilos globales de theme.json y de soportes de bloque: este tema no los usa */
add_action( 'init', function () {
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
} );

/* Fuente principal precargada (evita el salto de tipografía) */
add_action( 'wp_head', function () {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( np_asset( 'fonts/zalando-sans-latin-wght-normal.woff2' ) ) );
}, 2 );

/* Preloader: decide antes de pintar (completo una vez por sesión; corto al venir de otra página) */
add_action( 'wp_head', function () {
	?>
<noscript><style>.np-pre{display:none!important}.np-line__inner,.np-ln>span{transform:none!important}.np-hero__bottom,.np-hero__cta{opacity:1!important;transform:none!important}.np-pcap:not(.is-active),.np-services__content:not(.is-active){display:none}</style></noscript>
<script>(function(){var d=document.documentElement,s=false,n=false;try{s=sessionStorage.getItem('np-pre')==='1';n=sessionStorage.getItem('np-nav')==='1';sessionStorage.removeItem('np-nav')}catch(e){}var r=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;if(r)d.classList.add('np-pre-skip');else if(n)d.classList.add('np-preloading','np-pre-quick');else d.classList.add(s?'np-pre-skip':'np-preloading')})();</script>
	<?php
}, 3 );

/* Íconos si no se ha definido un "Icono del sitio" en Apariencia → Personalizar */
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url( np_asset( 'img/favicon/favicon-32.png' ) ) );
	printf( '<link rel="icon" href="%s" sizes="192x192">' . "\n", esc_url( np_asset( 'img/favicon/favicon-192.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( np_asset( 'img/favicon/apple-touch-icon.png' ) ) );
}, 4 );
add_action( 'wp_head', fn() => print( '<meta name="theme-color" content="#00093c">' . "\n" ), 4 );

/* ---------------------------------------------------------------
 * Limpieza del <head> (menos peticiones y nada que delate versiones)
 * ------------------------------------------------------------- */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );

	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
} );
add_filter( 'the_generator', '__return_empty_string' );

/* Si algún bloque llega a usarse, WordPress carga solo el CSS de ese bloque */
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/* El sitio no tiene comentarios */
add_action( 'init', function () {
	remove_post_type_support( 'page', 'comments' );
	remove_post_type_support( 'post', 'comments' );
} );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/* ---------------------------------------------------------------
 * Clases del <body> por plantilla (las usa el CSS del prototipo)
 * ------------------------------------------------------------- */
add_filter( 'body_class', function ( $classes ) {
	$map = array(
		'nosotros' => array( 'np-page' ),
		'servicios' => array( 'np-page' ),
		'proceso'  => array( 'np-page', 'np-page--light' ),
		'404'      => array( 'np-page', 'np-page--404' ),
		'contacto' => array( 'np-page', 'np-page--contact' ),
		'gracias'  => array( 'np-page', 'np-page--thanks' ),
		'legal'    => array( 'np-page', 'np-page--legal' ),
		'pagina'   => array( 'np-page', 'np-page--legal' ),
		'otro'     => array( 'np-page', 'np-page--legal' ),
	);
	$tpl = np_template();
	return isset( $map[ $tpl ] ) ? array_merge( $classes, $map[ $tpl ] ) : $classes;
} );

/* ---------------------------------------------------------------
 * Imágenes: WebP de buena calidad y sin escalar dos veces
 * ------------------------------------------------------------- */
add_filter( 'wp_editor_set_quality', function ( $quality, $mime ) {
	return 'image/webp' === $mime ? 80 : $quality;
}, 10, 2 );
