<?php
/**
 * Helpers: leer campos (con su valor por defecto), imágenes, textos y enlaces.
 *
 * Los campos se guardan como post meta "plano" (así los guarda ACF), por eso el sitio
 * se ve completo aunque ACF esté desactivado: ACF solo aporta la pantalla de edición.
 */

defined( 'ABSPATH' ) || exit;

/** ID de la página que guarda los ajustes generales (la portada). */
function np_front_id() {
	return (int) get_option( 'page_on_front' );
}

/**
 * Valor de un campo. Si está vacío, devuelve el texto por defecto del tema.
 *
 * @param string   $key     Nombre del campo (ej: 'hero_titulo_1').
 * @param int|null $post_id Página; por defecto la actual (los 'gen_' siempre leen la portada).
 */
function np_get( $key, $post_id = null ) {
	if ( 0 === strpos( $key, 'gen_' ) ) {
		$post_id = np_front_id();
	}
	if ( null === $post_id ) {
		$post_id = get_queried_object_id();
	}
	$value = $post_id ? get_post_meta( $post_id, $key, true ) : '';
	if ( '' === $value || null === $value || false === $value ) {
		$defaults = np_defaults();
		$value    = $defaults[ $key ] ?? '';
	}
	return $value;
}

/** Imprime un campo de texto escapado. */
function np_e( $key, $post_id = null ) {
	echo esc_html( np_get( $key, $post_id ) );
}

/**
 * Texto con énfasis: *palabra* se muestra con el degradado de la marca (<em>).
 * Todo lo demás se escapa.
 */
function np_em( $text ) {
	$text = esc_html( $text );
	$text = preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', $text );
	// "|" = salto de línea solo en celular (para que los titulares grandes no dejen palabras sueltas)
	return preg_replace( '/\s*\|\s*/u', '<br class="np-br-m"> ', $text );
}

/** Año del sitio (nunca antes de 2027). */
function np_year() {
	return max( 2027, (int) wp_date( 'Y' ) );
}

/** Divide un textarea en líneas (sin vacías). */
function np_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/** Divide una lista separada por comas. */
function np_list( $text ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $text ) ), 'strlen' ) );
}

/**
 * Enlace de un campo: "/contacto/" → URL del sitio; "#seccion" se deja tal cual en la portada
 * y apunta a la portada desde otras páginas; URLs completas se respetan.
 */
function np_url( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return home_url( '/' );
	}
	if ( 0 === strpos( $value, '#' ) ) {
		return is_front_page() ? $value : home_url( '/' . $value );
	}
	if ( 0 === strpos( $value, '/#' ) && is_front_page() ) {
		return substr( $value, 1 );
	}
	if ( '/' === $value ) {
		return home_url( '/' );
	}
	// "/contacto/" → enlace real de la página del tema (aunque luego cambie su dirección)
	if ( preg_match( '#^/([a-z0-9-]+)/?(\#[a-z0-9-]+)?$#', $value, $m ) ) {
		$ids = get_option( 'np_pages', array() );
		if ( ! empty( $ids[ $m[1] ] ) && get_post_status( $ids[ $m[1] ] ) ) {
			return get_permalink( $ids[ $m[1] ] ) . ( $m[2] ?? '' );
		}
	}
	if ( 0 === strpos( $value, '/' ) ) {
		return home_url( $value );
	}
	return $value;
}

/** URL de una página del tema según su plantilla (contacto, gracias, nosotros...). */
function np_page_url( $slug ) {
	$ids = get_option( 'np_pages', array() );
	if ( ! empty( $ids[ $slug ] ) && get_post_status( $ids[ $slug ] ) ) {
		return get_permalink( $ids[ $slug ] );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * ID de adjunto de un campo de imagen o archivo. Si el campo está vacío usa el medio
 * importado al activar el tema (el valor por defecto es el nombre del archivo semilla).
 */
function np_media_id( $key, $post_id = null ) {
	$value = np_get( $key, $post_id );
	if ( is_numeric( $value ) ) {
		return (int) $value;
	}
	if ( is_array( $value ) && isset( $value['ID'] ) ) {
		return (int) $value['ID'];
	}
	$map = get_option( 'np_media', array() );
	return isset( $map[ $value ] ) ? (int) $map[ $value ] : 0;
}

/**
 * Imagen responsiva desde la biblioteca de medios (srcset, sizes, alt de la biblioteca,
 * carga diferida). $attr se suma a los atributos de WordPress.
 */
function np_img( $key, $size = 'large', $attr = array(), $post_id = null ) {
	$id = np_media_id( $key, $post_id );
	if ( ! $id ) {
		return '';
	}
	$attr = wp_parse_args( $attr, array( 'decoding' => 'async' ) );
	return wp_get_attachment_image( $id, $size, false, $attr );
}

/** URL de una imagen en un tamaño dado. */
function np_img_url( $key, $size = 'large', $post_id = null ) {
	$id = np_media_id( $key, $post_id );
	return $id ? (string) wp_get_attachment_image_url( $id, $size ) : '';
}

/** Ruta pública de un archivo del tema. */
function np_asset( $path ) {
	return NP_URI . '/assets/' . ltrim( $path, '/' );
}

/** Imprime un SVG del tema en línea (solo archivos de /parts). */
function np_part( $name, $args = array() ) {
	get_template_part( 'parts/' . $name, null, $args );
}

/** Plantilla de la página actual (slug corto: inicio, nosotros, contacto, gracias, legal). */
function np_template() {
	if ( is_404() ) {
		return '404';
	}
	if ( is_front_page() ) {
		return 'inicio';
	}
	if ( is_page() ) {
		$tpl = get_page_template_slug( get_queried_object_id() );
		if ( preg_match( '/template-([a-z]+)\.php$/', (string) $tpl, $m ) ) {
			return $m[1];
		}
		return 'pagina';
	}
	return 'otro';
}

/** Las páginas que parten con fondo oscuro (el header empieza en blanco). */
function np_starts_dark() {
	return in_array( np_template(), array( 'inicio', 'nosotros', 'servicios', 'gracias', '404' ), true );
}

/** Fecha en español ("9 de diciembre de 2026"), sin depender del idioma instalado en WordPress. */
function np_fecha( $ts ) {
	$m = array( 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );
	return wp_date( 'j', $ts ) . ' de ' . $m[ (int) wp_date( 'n', $ts ) - 1 ] . ' de ' . wp_date( 'Y', $ts );
}
