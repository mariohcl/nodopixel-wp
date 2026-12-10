<?php
/**
 * NodoPixel · functions.php
 *
 * Todo el tema está separado por responsabilidad en /inc:
 *   helpers.php    lectura de campos con valores por defecto, imágenes, textos
 *   defaults.php   contenido inicial de cada página (el mismo del prototipo)
 *   setup.php      soportes, menús, carga de CSS/JS, limpieza y velocidad
 *   acf.php        campos editables (ACF gratuito, definidos en PHP)
 *   seo.php        title, description, Open Graph, JSON-LD, robots, sitemap
 *   forms.php      Contact Form 7: plantilla, correo, mensajes, Turnstile
 *   menus.php      walker del menú grande y del footer
 *   installer.php  al activar: medios, páginas, menús y formulario
 *   admin.php      avisos de plugins requeridos y ayudas en el escritorio
 */

defined( 'ABSPATH' ) || exit;

define( 'NP_VERSION', '1.1.0' );
define( 'NP_DIR', get_template_directory() );
define( 'NP_URI', get_template_directory_uri() );

foreach ( array( 'helpers', 'defaults', 'setup', 'acf', 'seo', 'forms', 'menus', 'installer', 'upgrade', 'admin' ) as $np_file ) {
	require_once NP_DIR . '/inc/' . $np_file . '.php';
}
