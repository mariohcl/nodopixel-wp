<?php
/**
 * Actualización del tema en un sitio ya instalado (al subir una versión nueva).
 *
 * Se ejecuta una sola vez por versión, al entrar al escritorio:
 * - Crea las páginas nuevas (Servicios y Proceso) con su contenido inicial.
 * - Cambia los textos que siguen igual al contenido anterior del tema. Si los editaste, no se tocan.
 * - Importa los medios nuevos y pone la foto nueva del inicio (si seguía la anterior).
 * - Ajusta los menús: Servicios y Proceso pasan a sus páginas y sale "Ejemplos".
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', 'np_maybe_upgrade' );

function np_maybe_upgrade() {
	$installed = get_option( 'np_version' ) ?: get_option( 'np_installed' );
	if ( ! $installed || version_compare( $installed, NP_VERSION, '>=' ) ) {
		return;
	}
	if ( version_compare( $installed, '1.1.0', '<' ) ) {
		np_upgrade_110();
	}
	update_option( 'np_version', NP_VERSION );
}

/** Textos anteriores del tema → textos nuevos (solo se cambian si nadie los editó). */
function np_upgrade_110_texts() {
	$d = np_defaults();
	return array(
		'inicio'   => array(
			'gen_footer_texto' => 'Diseñamos **sitios corporativos**, renovamos **sitios existentes** y creamos **tiendas online** para tu empresa. ¿Creamos o renovamos tu web?',
			'gen_footer_lema'  => 'Diseño y desarrollo en Chile',
			'gen_menu_lema'    => 'Diseño web, Chile',
			'hero_h1_sr'       => 'Diseño y desarrollo web en Chile',
			'hero_barra_1'     => 'DISEÑO WEB EN CHILE',
			'hero_barra_2'     => 'Diseñamos y desarrollamos sitios web',
			'intro_meta'       => '2026©',
			'intro_texto'      => 'Partimos por entender tu empresa y lo que necesitas comunicar. Creamos o renovamos tu web, ordenamos la información y definimos contigo las funciones que requiere.',
			'intro_link_texto' => 'Conoce cómo trabajamos',
			'intro_link_url'   => '#proceso',
			'serv_btn_texto'   => 'Hablemos de tu web',
			'serv_btn_url'     => '/contacto/',
			'sect_label'       => 'Sectores',
		),
		'nosotros' => array(
			'nos_idea_texto'    => 'Unimos diseño y desarrollo para crear sitios con identidad, contenidos claros y una estructura pensada para mostrar productos, explicar servicios y facilitar nuevas consultas.',
			'nos_idea_link_url' => '/#proceso',
		),
		'contacto' => array(
			'con_directo' => '¿Prefieres escribir directo?',
		),
		'gracias'  => array(
			'gra_btn2_url' => '/#servicios',
		),
	);
}

function np_upgrade_110() {
	// 1 · Páginas nuevas y campos nuevos (solo los vacíos)
	np_install_pages();
	$ids = (array) get_option( 'np_pages', array() );

	// 2 · Textos que siguen como venían en el tema
	$d = np_defaults();
	foreach ( np_upgrade_110_texts() as $slug => $fields ) {
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		foreach ( $fields as $key => $old ) {
			if ( (string) get_post_meta( $ids[ $slug ], $key, true ) === $old && isset( $d[ $key ] ) ) {
				update_post_meta( $ids[ $slug ], $key, wp_slash( $d[ $key ] ) );
				update_post_meta( $ids[ $slug ], '_' . $key, 'field_np_' . $key );
			}
		}
	}

	// 3 · Medios nuevos (son pocos: se importan aquí mismo) y foto nueva después del intro
	$map  = (array) get_option( 'np_media', array() );
	$seed = np_seed_media();
	foreach ( array( 'inicio-equipo.webp', 'servicio-renovacion.webp' ) as $file ) {
		if ( isset( $seed[ $file ] ) ) {
			np_import_one( $file, $seed[ $file ] );
		}
	}
	$map = (array) get_option( 'np_media', array() );
	if ( ! empty( $ids['inicio'] ) && ! empty( $map['inicio-equipo.webp'] ) ) {
		$actual = (int) get_post_meta( $ids['inicio'], 'foto_imagen', true );
		if ( ! $actual || ( ! empty( $map['inicio-foto.webp'] ) && (int) $map['inicio-foto.webp'] === $actual ) ) {
			update_post_meta( $ids['inicio'], 'foto_imagen', (int) $map['inicio-equipo.webp'] );
			update_post_meta( $ids['inicio'], '_foto_imagen', 'field_np_foto_imagen' );
		}
	}
	np_assign_media_fields();

	// 4 · Menús
	np_upgrade_110_menus( $ids );

	// 5 · Descripción del sitio
	if ( 'Diseño y desarrollo web en Chile' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Diseño y desarrollo web B2B' );
	}

	flush_rewrite_rules();
}

/** Servicios y Proceso pasan a sus páginas; sale "Ejemplos" (#proyectos). */
function np_upgrade_110_menus( $ids ) {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$to_page   = array(
		'#servicios' => 'servicios',
		'#proceso'   => 'proceso',
	);
	foreach ( array( 'principal', 'footer' ) as $loc ) {
		if ( empty( $locations[ $loc ] ) ) {
			continue;
		}
		$menu_id = (int) $locations[ $loc ];
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			if ( 'custom' !== $item->type ) {
				continue;
			}
			$hash = (string) wp_parse_url( $item->url, PHP_URL_FRAGMENT );
			if ( 'proyectos' === $hash ) {
				wp_delete_post( $item->ID, true );
				continue;
			}
			$slug = $to_page[ '#' . $hash ] ?? '';
			if ( $slug && ! empty( $ids[ $slug ] ) ) {
				wp_update_nav_menu_item( $menu_id, $item->ID, array(
					'menu-item-title'     => $item->title,
					'menu-item-position'  => $item->menu_order,
					'menu-item-type'      => 'post_type',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => (int) $ids[ $slug ],
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => (int) $item->menu_item_parent,
				) );
			}
		}
	}
}
