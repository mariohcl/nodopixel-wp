<?php
/**
 * Instalación al activar el tema.
 *
 * 1. Crea las páginas (Inicio, Nosotros, Contacto, Gracias, Privacidad, Cookies) y define la portada.
 * 2. Carga el contenido inicial en los campos (el texto del prototipo).
 * 3. Crea los menús, activa enlaces permanentes "/nombre-de-pagina/" y crea el formulario de CF7.
 * 4. Importa imágenes y video a la biblioteca de medios con texto alternativo, título y leyenda.
 *    Esto se hace por partes (desde el escritorio) para no superar el tiempo del servidor.
 *
 * Todo es idempotente: si algo ya existe, no se duplica ni se sobrescribe lo editado.
 */

defined( 'ABSPATH' ) || exit;

require_once NP_DIR . '/inc/legal-content.php';

/** Páginas del tema: slug => [título, plantilla]. */
function np_pages_def() {
	return array(
		'inicio'     => array( 'Inicio', '' ),
		'nosotros'   => array( 'Nosotros', 'template-nosotros.php' ),
		'servicios'  => array( 'Servicios', 'template-servicios.php' ),
		'proceso'    => array( 'Proceso', 'template-proceso.php' ),
		'contacto'   => array( 'Contacto', 'template-contacto.php' ),
		'gracias'    => array( 'Gracias', 'template-gracias.php' ),
		'privacidad' => array( 'Política de privacidad', 'template-legal.php' ),
		'cookies'    => array( 'Política de cookies', 'template-legal.php' ),
	);
}

/** Prefijos de campos por página (para cargar el contenido inicial). */
function np_fields_for( $slug ) {
	$prefix = array(
		'inicio'   => array( 'gen_', 'hero_', 'intro_', 'foto_', 'serv_', 'sect_', 'proc_', 'enf_', 'cierre_' ),
		'nosotros' => array( 'nos_' ),
		'servicios' => array( 'ser_' ),
		'proceso'  => array( 'pro_' ),
		'contacto' => array( 'con_' ),
		'gracias'  => array( 'gra_' ),
	);
	$out = array();
	foreach ( np_defaults() as $key => $value ) {
		foreach ( $prefix[ $slug ] ?? array() as $p ) {
			if ( 0 === strpos( $key, $p ) ) {
				$out[ $key ] = $value;
			}
		}
	}
	return $out;
}

/* Al activar el tema */
add_action( 'after_switch_theme', 'np_install' );

function np_install() {
	np_install_pages();
	np_install_clean_defaults();
	np_install_menus();
	np_install_settings();
	if ( function_exists( 'np_cf7_install' ) ) {
		np_cf7_install();
	}
	update_option( 'np_install_media_pending', 1 );
	update_option( 'np_installed', NP_VERSION );
	update_option( 'np_version', NP_VERSION );
	flush_rewrite_rules();
}

/**
 * Contenido de ejemplo de una instalación nueva ("Hola, mundo" y "Página de ejemplo"):
 * va a la papelera (se puede recuperar) solo si nadie lo ha editado.
 */
function np_install_clean_defaults() {
	foreach ( array( 1 => 'post', 2 => 'page' ) as $id => $type ) {
		$p = get_post( $id );
		if ( $p && $type === $p->post_type && 'publish' === $p->post_status && $p->post_date === $p->post_modified ) {
			wp_trash_post( $id );
		}
	}
}

/** 1 · Páginas y contenido inicial. */
function np_install_pages() {
	$ids   = (array) get_option( 'np_pages', array() );
	$legal = np_legal_content();

	foreach ( np_pages_def() as $slug => $def ) {
		$id = isset( $ids[ $slug ] ) ? (int) $ids[ $slug ] : 0;
		if ( ! $id || ! get_post( $id ) || 'trash' === get_post_status( $id ) ) {
			$existing = get_page_by_path( $slug );
			$id       = $existing ? $existing->ID : 0;
		}
		if ( ! $id ) {
			$postarr = array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def[0],
				'post_name'    => $slug,
				'post_content' => '',
			);
			if ( isset( $legal[ $slug ] ) ) {
				$postarr['post_excerpt'] = $legal[ $slug ]['excerpt'];
				$postarr['post_content'] = $legal[ $slug ]['content'];
			}
			$id = wp_insert_post( wp_slash( $postarr ) );
		}
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$ids[ $slug ] = (int) $id;
		if ( $def[1] ) {
			update_post_meta( $id, '_wp_page_template', $def[1] );
		}
	}
	update_option( 'np_pages', $ids );

	// Enlaces dentro de las páginas legales
	foreach ( array( 'privacidad', 'cookies' ) as $slug ) {
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		$post = get_post( $ids[ $slug ] );
		if ( $post && false !== strpos( $post->post_content, '{privacidad}' ) || $post && false !== strpos( $post->post_content, '{cookies}' ) ) {
			wp_update_post( wp_slash( array(
				'ID'           => $post->ID,
				'post_content' => str_replace(
					array( '{privacidad}', '{cookies}' ),
					array( get_permalink( $ids['privacidad'] ), get_permalink( $ids['cookies'] ) ),
					$post->post_content
				),
			) ) );
		}
	}

	// Portada
	if ( ! empty( $ids['inicio'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['inicio'] );
	}

	// Contenido inicial en los campos (solo si están vacíos: nunca pisa lo editado)
	foreach ( array( 'inicio', 'nosotros', 'servicios', 'proceso', 'contacto', 'gracias' ) as $slug ) {
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		foreach ( np_fields_for( $slug ) as $key => $value ) {
			if ( preg_match( '/\.(webp|jpe?g|png|mp4|webm)$/', (string) $value ) ) {
				continue; // las imágenes se asignan al importar los medios
			}
			np_seed_field( $ids[ $slug ], $key, $value );
		}
	}
}

/** Guarda un campo como lo hace ACF (valor + referencia a la clave del campo). */
function np_seed_field( $post_id, $key, $value ) {
	if ( '' !== (string) get_post_meta( $post_id, $key, true ) ) {
		return;
	}
	update_post_meta( $post_id, $key, wp_slash( $value ) );
	update_post_meta( $post_id, '_' . $key, 'field_np_' . $key );
}

/** 2 · Menús. */
function np_install_menus() {
	$ids       = (array) get_option( 'np_pages', array() );
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$home      = home_url( '/' );

	$menus = array(
		'principal' => array( 'Menú principal', array(
			array( 'Inicio', 'custom', $home . '#inicio' ),
			array( 'Nosotros', 'page', 'nosotros' ),
			array( 'Servicios', 'page', 'servicios' ),
			array( 'Proceso', 'page', 'proceso' ),
			array( 'Contacto', 'page', 'contacto' ),
		) ),
		'footer'    => array( 'Footer', array(
			array( 'Nosotros', 'page', 'nosotros' ),
			array( 'Servicios', 'page', 'servicios' ),
			array( 'Proceso', 'page', 'proceso' ),
			array( 'Contacto', 'page', 'contacto' ),
			array( 'Inicio', 'custom', $home . '#inicio' ),
		) ),
		'legal'     => array( 'Legal', array(
			array( 'Privacidad', 'page', 'privacidad' ),
			array( 'Cookies', 'page', 'cookies' ),
		) ),
	);

	foreach ( $menus as $location => $def ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue; // ya hay un menú asignado: no se toca
		}
		$menu    = wp_get_nav_menu_object( $def[0] );
		$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $def[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $menu || ! wp_get_nav_menu_items( $menu_id ) ) {
			foreach ( $def[1] as $pos => $item ) {
				$args = array(
					'menu-item-title'    => $item[0],
					'menu-item-status'   => 'publish',
					'menu-item-position' => $pos + 1,
				);
				if ( 'page' === $item[1] && ! empty( $ids[ $item[2] ] ) ) {
					$args['menu-item-type']      = 'post_type';
					$args['menu-item-object']    = 'page';
					$args['menu-item-object-id'] = $ids[ $item[2] ];
				} else {
					$args['menu-item-type'] = 'custom';
					$args['menu-item-url']  = 'page' === $item[1] ? $home . $item[2] . '/' : $item[2];
				}
				wp_update_nav_menu_item( $menu_id, 0, $args );
			}
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/** 3 · Ajustes del sitio. */
function np_install_settings() {
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	$desc = get_option( 'blogdescription' );
	if ( ! $desc || in_array( $desc, array( 'Just another WordPress site', 'Otro sitio realizado con WordPress' ), true ) ) {
		update_option( 'blogdescription', 'Diseño y desarrollo web B2B' );
	}
	if ( in_array( get_option( 'timezone_string' ), array( '', 'UTC' ), true ) && ! get_option( 'gmt_offset' ) ) {
		update_option( 'timezone_string', 'America/Santiago' );
	}
	update_option( 'date_format', 'j \d\e F \d\e Y' );
	update_option( 'wp_attachment_pages_enabled', 0 );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'blog_public', 1 );
}

/* ---------------------------------------------------------------
 * 4 · Medios: importación por partes desde el escritorio (AJAX)
 * ------------------------------------------------------------- */

/** Importa un archivo de /seed (si no estaba). Devuelve el ID del adjunto. */
function np_import_one( $file, $meta ) {
	$map = (array) get_option( 'np_media', array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	$path = NP_DIR . '/seed/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$upload = wp_upload_bits( 'nodopixel-' . $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => $meta[1],
		'post_excerpt'   => '',            // leyenda: vacía (el diseño no la muestra)
		'post_content'   => $meta[0],      // descripción
		'post_status'    => 'inherit',
	), $upload['file'] );
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	if ( wp_attachment_is_image( $id ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $meta[0] ) );
	}
	$map[ $file ] = (int) $id;
	update_option( 'np_media', $map );
	return (int) $id;
}

/** Asigna los medios importados a los campos de imagen que estén vacíos. */
function np_assign_media_fields() {
	$ids = (array) get_option( 'np_pages', array() );
	$map = (array) get_option( 'np_media', array() );
	foreach ( array( 'inicio', 'nosotros', 'servicios' ) as $slug ) {
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		foreach ( np_fields_for( $slug ) as $key => $value ) {
			if ( isset( $map[ $value ] ) ) {
				np_seed_field( $ids[ $slug ], $key, (int) $map[ $value ] );
			}
		}
	}
}

/** Un paso de la importación: procesa archivos hasta ~15 s. */
function np_import_step() {
	@set_time_limit( 120 ); // phpcs:ignore
	$start = microtime( true );
	$all   = np_seed_media();
	$map   = (array) get_option( 'np_media', array() );
	foreach ( $all as $file => $meta ) {
		if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
			continue;
		}
		np_import_one( $file, $meta );
		$map = (array) get_option( 'np_media', array() );
		if ( microtime( true ) - $start > 15 ) {
			break;
		}
	}
	$done = count( array_filter( array_keys( $all ), fn( $f ) => ! empty( $map[ $f ] ) ) );
	if ( $done >= count( $all ) ) {
		np_assign_media_fields();
		delete_option( 'np_install_media_pending' );
	}
	return array( 'done' => $done, 'total' => count( $all ) );
}

add_action( 'wp_ajax_np_import_step', function () {
	check_ajax_referer( 'np_import', 'nonce' );
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_send_json_error( 'Sin permiso.' );
	}
	wp_send_json_success( np_import_step() );
} );

/* Aviso en el escritorio con la barra de importación (avanza sola) */
add_action( 'admin_notices', function () {
	if ( ! get_option( 'np_install_media_pending' ) || ! current_user_can( 'upload_files' ) ) {
		return;
	}
	$total = count( np_seed_media() );
	?>
	<div class="notice notice-info" id="np-import">
		<p><strong>NodoPixel:</strong> importando imágenes y video a la biblioteca de medios (con su texto alternativo)…
		<span id="np-import-n">0</span> / <?php echo (int) $total; ?>. No cierres esta pestaña.</p>
		<p><progress id="np-import-bar" max="<?php echo (int) $total; ?>" value="0" style="width:320px"></progress></p>
	</div>
	<script>
	(function () {
		var n = document.getElementById('np-import-n'), bar = document.getElementById('np-import-bar'), box = document.getElementById('np-import');
		function step() {
			var body = new FormData();
			body.append('action', 'np_import_step');
			body.append('nonce', <?php echo wp_json_encode( wp_create_nonce( 'np_import' ) ); ?>);
			fetch(ajaxurl, { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (r) {
					if (!r.success) { box.querySelector('p').textContent = 'NodoPixel: no se pudo importar (' + r.data + ').'; return; }
					n.textContent = r.data.done; bar.value = r.data.done;
					if (r.data.done < r.data.total) { step(); }
					else { box.className = 'notice notice-success'; box.innerHTML = '<p><strong>NodoPixel:</strong> listo. Las páginas, el menú, los medios y el formulario están instalados. <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">Ver el sitio</a></p>'; }
				})
				.catch(function () { setTimeout(step, 3000); });
		}
		step();
	})();
	</script>
	<?php
} );
