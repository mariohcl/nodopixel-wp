<?php
/**
 * Campos editables con ACF (versión gratuita, definidos en PHP: no hay nada que importar).
 *
 * Como ACF gratis no trae repetidores, las listas tienen un número fijo de elementos
 * (4 servicios, 4 sectores, 5 etapas…), igual que el diseño.
 * Cada campo muestra como ayuda el texto por defecto del tema.
 */

defined( 'ABSPATH' ) || exit;

/** Campo de ACF con la clave estable field_np_{nombre}. */
function np_f( $name, $label, $type = 'text', $extra = array() ) {
	$defaults = np_defaults();
	$field    = array(
		'key'   => 'field_np_' . $name,
		'name'  => $name,
		'label' => $label,
		'type'  => $type,
	);
	if ( in_array( $type, array( 'text', 'textarea', 'email', 'url' ), true ) && ! empty( $defaults[ $name ] ) ) {
		$field['placeholder'] = $defaults[ $name ];
	}
	if ( in_array( $type, array( 'image', 'file' ), true ) ) {
		$field['return_format'] = 'id';
		$field['preview_size']  = 'medium';
		$field['library']       = 'all';
	}
	if ( 'textarea' === $type ) {
		$field['rows']      = 3;
		$field['new_lines'] = '';
	}
	return array_merge( $field, $extra );
}

/** Pestaña de ACF. */
function np_tab( $label ) {
	return array(
		'key'       => 'field_np_tab_' . sanitize_key( $label ),
		'label'     => $label,
		'name'      => '',
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/** Mensaje de ayuda dentro del formulario. */
function np_msg( $key, $text ) {
	return array(
		'key'     => 'field_np_msg_' . $key,
		'label'   => '',
		'name'    => '',
		'type'    => 'message',
		'message' => $text,
		'esc_html' => 0,
	);
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$em  = 'Usa *asteriscos* para pintar una palabra con el degradado de la marca.';
	$url = 'Ej: /contacto/ (página del sitio), #servicios (sección de la portada) o una dirección completa.';
	$hide = array( 'the_content', 'excerpt', 'discussion', 'comments', 'author', 'format', 'categories', 'tags', 'send-trackbacks' );

	/* ============================ INICIO ============================ */
	$f   = array();
	$f[] = np_tab( 'Hero' );
	$f[] = np_f( 'hero_titulo_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'hero_titulo_2', 'Título · línea 2 (después del punto violeta)', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'hero_h1_sr', 'Descripción del título para Google (no se ve)', 'text', array( 'instructions' => 'Completa el H1 para buscadores y lectores de pantalla.' ) );
	$f[] = np_f( 'hero_bajada', 'Bajada', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'hero_bajada_color', 'Bajada · parte con degradado', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'hero_btn1_texto', 'Botón principal · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'hero_btn1_url', 'Botón principal · enlace', 'text', array( 'wrapper' => array( 'width' => 50 ), 'instructions' => $url ) );
	$f[] = np_f( 'hero_btn2_texto', 'Enlace secundario · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'hero_btn2_url', 'Enlace secundario · enlace', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'hero_barra_1', 'Barra inferior · izquierda', 'text', array( 'wrapper' => array( 'width' => 33 ) ) );
	$f[] = np_f( 'hero_barra_2', 'Barra inferior · centro', 'text', array( 'wrapper' => array( 'width' => 34 ) ) );
	$f[] = np_f( 'hero_barra_3', 'Barra inferior · derecha', 'text', array( 'wrapper' => array( 'width' => 33 ) ) );
	$f[] = np_msg( 'trail', '<strong>Imágenes que siguen al cursor</strong> (7). Ideal: WebP de unos 900 px de ancho.' );
	for ( $i = 1; $i <= 7; $i++ ) {
		$f[] = np_f( "hero_trail_{$i}", "Imagen {$i}", 'image', array( 'wrapper' => array( 'width' => 14 ) ) );
	}

	$f[] = np_tab( 'Intro y foto' );
	$f[] = np_f( 'intro_meta', 'Texto lateral', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'intro_titulo', 'Título (se ilumina con el scroll)', 'textarea' );
	$f[] = np_f( 'intro_texto', 'Texto', 'textarea' );
	$f[] = np_f( 'intro_link_texto', 'Enlace · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'intro_link_url', 'Enlace · destino', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'intro_link2_texto', 'Segundo enlace · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'intro_link2_url', 'Segundo enlace · destino', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'foto_imagen', 'Foto grande (a pantalla completa)', 'image', array( 'instructions' => 'Ideal: 2400 px de ancho. El texto alternativo se edita en la biblioteca de medios.' ) );

	$f[] = np_tab( 'Servicios' );
	$f[] = np_f( 'serv_label', 'Etiqueta de la sección', 'text', array( 'wrapper' => array( 'width' => 34 ) ) );
	$f[] = np_f( 'serv_btn_texto', 'Botón · texto', 'text', array( 'wrapper' => array( 'width' => 33 ) ) );
	$f[] = np_f( 'serv_btn_url', 'Botón · enlace', 'text', array( 'wrapper' => array( 'width' => 33 ) ) );
	$f[] = np_f( 'serv_link_texto', 'Enlace secundario · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'serv_link_url', 'Enlace secundario · destino', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	for ( $i = 1; $i <= 4; $i++ ) {
		$f[] = np_msg( "serv{$i}", "<strong>Servicio {$i}</strong>" );
		$f[] = np_f( "serv_{$i}_titulo", 'Nombre', 'text', array( 'wrapper' => array( 'width' => 40 ) ) );
		$f[] = np_f( "serv_{$i}_etiquetas", 'Etiquetas (separadas por coma)', 'text', array( 'wrapper' => array( 'width' => 60 ) ) );
		$f[] = np_f( "serv_{$i}_descripcion", 'Descripción (una línea por renglón)', 'textarea', array( 'wrapper' => array( 'width' => 70 ) ) );
		$f[] = np_f( "serv_{$i}_imagen", 'Imagen', 'image', array( 'wrapper' => array( 'width' => 30 ) ) );
	}

	$f[] = np_tab( 'Sectores' );
	$f[] = np_f( 'sect_label', 'Etiqueta de la sección', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'sect_titulo', 'Título', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	for ( $i = 1; $i <= 4; $i++ ) {
		$f[] = np_msg( "sect{$i}", "<strong>Tarjeta {$i}</strong>" );
		$f[] = np_f( "sect_{$i}_nombre", 'Sector', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
		$f[] = np_f( "sect_{$i}_frase", 'Frase', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
		$f[] = np_f( "sect_{$i}_etiquetas", 'Etiquetas (separadas por coma)', 'text', array( 'wrapper' => array( 'width' => 40 ) ) );
		$f[] = np_f( "sect_{$i}_servicio", 'Servicio (arriba a la derecha)', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
		$f[] = np_f( "sect_{$i}_imagen", 'Foto', 'image', array( 'wrapper' => array( 'width' => 30 ) ) );
	}

	$f[] = np_tab( 'Proceso' );
	$f[] = np_f( 'proc_label', 'Etiqueta de la sección', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'proc_titulo', 'Título', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'proc_link_texto', 'Enlace · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'proc_link_url', 'Enlace · destino', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_msg( 'proc_pagina', 'Nombre, texto y foto de cada etapa se usan también en la página Proceso. El detalle (qué hacemos / qué necesitamos de ti) se edita en Páginas → Proceso.' );
	for ( $i = 1; $i <= 5; $i++ ) {
		$f[] = np_msg( "proc{$i}", "<strong>Etapa {$i}</strong>" );
		$f[] = np_f( "proc_{$i}_titulo", 'Nombre', 'text', array( 'wrapper' => array( 'width' => 25 ) ) );
		$f[] = np_f( "proc_{$i}_texto", 'Texto', 'textarea', array( 'wrapper' => array( 'width' => 50 ) ) );
		$f[] = np_f( "proc_{$i}_imagen", 'Foto', 'image', array( 'wrapper' => array( 'width' => 25 ) ) );
	}

	$f[] = np_tab( 'Enfoque' );
	$f[] = np_msg( 'enf', 'Frase que se rellena al hacer scroll, con 4 fotos pequeñas entre medio: <em>texto 1 · foto 1 · texto 2 · foto 2 · texto 3 · foto 3 · texto 4 · foto 4 · texto 5</em>.' );
	for ( $i = 1; $i <= 5; $i++ ) {
		$f[] = np_f( "enf_texto_{$i}", "Texto {$i}", 'text', array( 'wrapper' => array( 'width' => $i <= 4 ? 70 : 100 ) ) );
		if ( $i <= 4 ) {
			$f[] = np_f( "enf_img_{$i}", "Foto {$i}", 'image', array( 'wrapper' => array( 'width' => 30 ) ) );
		}
	}

	$f[] = np_tab( 'Cierre (video)' );
	$f[] = np_f( 'cierre_linea_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'cierre_linea_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 50 ), 'instructions' => $em ) );
	$f[] = np_f( 'cierre_texto', 'Texto (opcional)', 'text' );
	$f[] = np_f( 'cierre_btn_texto', 'Botón · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'cierre_btn_url', 'Botón · enlace', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'cierre_video', 'Video (MP4, se usa también en Nosotros y Gracias)', 'file', array( 'mime_types' => 'mp4,webm', 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Ideal: 1080p, sin audio, 10 a 20 segundos y menos de 4 MB.' ) );
	$f[] = np_f( 'cierre_poster', 'Imagen mientras carga el video', 'image', array( 'wrapper' => array( 'width' => 50 ) ) );

	$f[] = np_tab( 'Ajustes generales' );
	$f[] = np_msg( 'gen', 'Estos datos se usan en <strong>todo el sitio</strong>: menú, footer, página de contacto y datos para Google.' );
	$f[] = np_f( 'gen_correo', 'Correo de contacto', 'email', array( 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Correo público: se muestra en el sitio (protegido contra robots) y en los datos para Google. Las consultas del formulario llegan a la dirección de Contacto → Contacto NodoPixel → Correo → Para.' ) );
	$f[] = np_f( 'gen_telefono', 'Teléfono (se muestra en el menú y en Contacto)', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'gen_whatsapp', 'WhatsApp (con código de país)', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'gen_footer_texto', 'Texto del footer', 'textarea', array( 'instructions' => 'Usa **dos asteriscos** para destacar en negrita.' ) );
	$f[] = np_f( 'gen_footer_firma', 'Footer · frase junto al año', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'gen_footer_lema', 'Footer · texto inferior', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'gen_menu_lema', 'Menú · texto inferior', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );

	acf_add_local_field_group( array(
		'key'            => 'group_np_inicio',
		'title'          => 'Contenido de la portada',
		'fields'         => $f,
		'location'       => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
		'hide_on_screen' => $hide,
		'style'          => 'seamless',
		'menu_order'     => 0,
	) );

	/* ============================ NOSOTROS ============================ */
	$f   = array();
	$f[] = np_tab( 'Cabecera' );
	$f[] = np_f( 'nos_head_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'nos_head_titulo_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 35 ) ) );
	$f[] = np_f( 'nos_head_titulo_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 35 ), 'instructions' => $em ) );
	$f[] = np_f( 'nos_head_bajada', 'Bajada (una línea por renglón)', 'textarea' );

	$f[] = np_tab( 'La idea' );
	$f[] = np_f( 'nos_idea_meta', 'Texto lateral', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'nos_idea_titulo', 'Título (se ilumina con el scroll)', 'textarea' );
	$f[] = np_f( 'nos_idea_texto', 'Texto', 'textarea' );
	$f[] = np_f( 'nos_idea_link_texto', 'Enlace · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'nos_idea_link_url', 'Enlace · destino', 'text', array( 'wrapper' => array( 'width' => 50 ), 'instructions' => $url ) );
	$f[] = np_f( 'nos_foto', 'Foto grande', 'image' );

	$f[] = np_tab( 'Trato directo' );
	$f[] = np_f( 'nos_dir_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'nos_dir_titulo', 'Título', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'nos_dir_texto', 'Texto', 'text' );
	$f[] = np_f( 'nos_dir_habitual', 'Ruta habitual · nombre', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'nos_dir_habitual_sub', 'Ruta habitual · detalle', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'nos_dir_nodos', 'Ruta habitual · pasos (uno por renglón)', 'textarea', array( 'rows' => 6 ) );
	$f[] = np_f( 'nos_dir_directo', 'Ruta directa · nombre', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'nos_dir_directo_sub', 'Ruta directa · detalle', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'nos_dir_inicio', 'Ruta directa · inicio', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'nos_dir_fin', 'Ruta directa · final', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		$f[] = np_f( "nos_dir_nota_{$i}_titulo", "Nota {$i} · título", 'text', array( 'wrapper' => array( 'width' => 40 ) ) );
		$f[] = np_f( "nos_dir_nota_{$i}_texto", "Nota {$i} · texto", 'text', array( 'wrapper' => array( 'width' => 60 ) ) );
	}

	$f[] = np_tab( 'Después de publicar' );
	$f[] = np_f( 'nos_adm_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'nos_adm_titulo', 'Título', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'nos_adm_texto', 'Texto', 'textarea' );
	for ( $i = 1; $i <= 4; $i++ ) {
		$f[] = np_f( "nos_adm_tab_{$i}", "Pestaña {$i}", 'text', array( 'wrapper' => array( 'width' => 25 ) ) );
	}
	$f[] = np_msg( 'adm', 'Fotos del navegador de ejemplo (el sitio ficticio que se va editando).' );
	$f[] = np_f( 'nos_adm_img_portada', 'Portada del sitio de ejemplo', 'image', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_f( 'nos_adm_img_seccion_1', 'Nueva sección · foto 1', 'image', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_f( 'nos_adm_img_seccion_2', 'Nueva sección · foto 2', 'image', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_f( 'nos_adm_img_seccion_3', 'Nueva sección · foto 3', 'image', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_f( 'nos_adm_img_antes', 'Versión actual', 'image', array( 'wrapper' => array( 'width' => 33 ) ) );
	$f[] = np_f( 'nos_adm_img_despues', 'Nueva versión', 'image', array( 'wrapper' => array( 'width' => 33 ) ) );
	$f[] = np_f( 'nos_adm_img_contacto', 'Ficha de contacto', 'image', array( 'wrapper' => array( 'width' => 34 ) ) );
	$f[] = np_f( 'nos_adm_cierre', 'Frase final', 'text' );

	$f[] = np_tab( 'Por qué existimos' );
	$f[] = np_f( 'nos_gap_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'nos_gap_lead', 'Frase superior', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'nos_gap_a', 'Palabra izquierda', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'nos_gap_b', 'Palabra derecha', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'nos_gap_texto', 'Texto final', 'textarea' );

	$f[] = np_tab( 'Cierre' );
	$f[] = np_f( 'nos_cierre_linea_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'nos_cierre_linea_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 50 ), 'instructions' => $em ) );
	$f[] = np_f( 'nos_cierre_texto', 'Texto', 'text' );
	$f[] = np_f( 'nos_cierre_btn_texto', 'Botón · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'nos_cierre_btn_url', 'Botón · enlace', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );

	acf_add_local_field_group( array(
		'key'            => 'group_np_nosotros',
		'title'          => 'Contenido de Nosotros',
		'fields'         => $f,
		'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-nosotros.php' ) ) ),
		'hide_on_screen' => $hide,
		'style'          => 'seamless',
	) );

	/* ============================ SERVICIOS ============================ */
	$br  = 'Usa *asteriscos* para el degradado y | para cortar la línea solo en celular.';
	$f   = array();
	$f[] = np_tab( 'Cabecera' );
	$f[] = np_f( 'ser_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'ser_titulo_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 35 ) ) );
	$f[] = np_f( 'ser_titulo_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 35 ), 'instructions' => $br ) );
	$f[] = np_f( 'ser_bajada', 'Bajada', 'textarea' );
	$f[] = np_tab( 'Servicios' );
	$f[] = np_f( 'ser_offer_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'ser_offer_intro', 'Introducción', 'text', array( 'wrapper' => array( 'width' => 70 ) ) );
	$f[] = np_f( 'ser_k1', 'Título de la lista', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'ser_k2', 'Título de "ideal si"', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		$f[] = np_msg( "ser{$i}", "<strong>Servicio {$i}</strong>" );
		$f[] = np_f( "ser_{$i}_nombre", 'Nombre', 'text', array( 'wrapper' => array( 'width' => 35 ) ) );
		$f[] = np_f( "ser_{$i}_corto", 'Frase corta (cabecera)', 'text', array( 'wrapper' => array( 'width' => 65 ) ) );
		$f[] = np_f( "ser_{$i}_lead", 'Descripción', 'textarea', array( 'wrapper' => array( 'width' => 70 ) ) );
		$f[] = np_f( "ser_{$i}_imagen", 'Foto', 'image', array( 'wrapper' => array( 'width' => 30 ) ) );
		$f[] = np_f( "ser_{$i}_incluye", 'Qué incluye (uno por línea)', 'textarea', array( 'wrapper' => array( 'width' => 60 ), 'rows' => 4 ) );
		$f[] = np_f( "ser_{$i}_ideal", 'Ideal si', 'textarea', array( 'wrapper' => array( 'width' => 40 ) ) );
	}
	$f[] = np_tab( 'Forma de crear' );
	$f[] = np_msg( 'ser_forma', 'Los 4 elementos de "Nuestra forma de crear" son los mismos de la portada (pestaña Servicios).' );
	$f[] = np_f( 'ser_forma_btn_texto', 'Botón · texto', 'text', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_f( 'ser_forma_btn_url', 'Botón · enlace', 'text', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_f( 'ser_forma_link_texto', 'Enlace · texto', 'text', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_f( 'ser_forma_link_url', 'Enlace · destino', 'text', array( 'wrapper' => array( 'width' => 25 ) ) );
	$f[] = np_tab( 'En todos los sitios' );
	$f[] = np_f( 'ser_base_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'ser_base_titulo', 'Título', 'text', array( 'wrapper' => array( 'width' => 70 ), 'instructions' => $em ) );
	for ( $i = 1; $i <= 6; $i++ ) {
		$f[] = np_f( "ser_base_{$i}_titulo", "Punto {$i} · título", 'text', array( 'wrapper' => array( 'width' => 35 ) ) );
		$f[] = np_f( "ser_base_{$i}_texto", "Punto {$i} · texto", 'text', array( 'wrapper' => array( 'width' => 65 ) ) );
	}
	$f[] = np_tab( 'Cierre' );
	$f[] = np_f( 'ser_cierre_linea_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'ser_cierre_linea_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 50 ), 'instructions' => $br ) );
	$f[] = np_f( 'ser_cierre_texto', 'Texto', 'text' );
	$f[] = np_f( 'ser_cierre_btn_texto', 'Botón · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'ser_cierre_btn_url', 'Botón · enlace', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );

	acf_add_local_field_group( array(
		'key'            => 'group_np_servicios',
		'title'          => 'Contenido de Servicios',
		'fields'         => $f,
		'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-servicios.php' ) ) ),
		'hide_on_screen' => $hide,
		'style'          => 'seamless',
	) );

	/* ============================ PROCESO ============================ */
	$f   = array();
	$f[] = np_tab( 'Cabecera' );
	$f[] = np_msg( 'pro_info', 'Nombre, texto y foto de cada etapa se editan en la portada (pestaña Proceso), así el home y esta página siempre coinciden.' );
	$f[] = np_f( 'pro_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'pro_titulo_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 35 ) ) );
	$f[] = np_f( 'pro_titulo_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 35 ), 'instructions' => $br ) );
	$f[] = np_f( 'pro_bajada', 'Bajada', 'textarea' );
	$f[] = np_tab( 'Etapas' );
	$f[] = np_f( 'pro_rail', 'Texto del riel', 'text', array( 'wrapper' => array( 'width' => 34 ) ) );
	$f[] = np_f( 'pro_k1', 'Título de la primera lista', 'text', array( 'wrapper' => array( 'width' => 33 ) ) );
	$f[] = np_f( 'pro_k2', 'Título de la segunda lista', 'text', array( 'wrapper' => array( 'width' => 33 ) ) );
	for ( $i = 1; $i <= 5; $i++ ) {
		$f[] = np_msg( "pro{$i}", "<strong>Etapa {$i}</strong>" );
		$f[] = np_f( "pro_{$i}_hacemos", 'Qué hacemos (uno por línea)', 'textarea', array( 'wrapper' => array( 'width' => 50 ), 'rows' => 3 ) );
		$f[] = np_f( "pro_{$i}_necesitamos", 'Qué necesitamos de ti (uno por línea)', 'textarea', array( 'wrapper' => array( 'width' => 50 ), 'rows' => 3 ) );
	}
	$f[] = np_tab( 'Y después' );
	$f[] = np_f( 'pro_next_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) );
	$f[] = np_f( 'pro_next_titulo', 'Título', 'text', array( 'wrapper' => array( 'width' => 70 ), 'instructions' => $em ) );
	$f[] = np_f( 'pro_next_texto', 'Texto', 'textarea' );
	$f[] = np_f( 'pro_next_link_texto', 'Enlace · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'pro_next_link_url', 'Enlace · destino', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_tab( 'Cierre' );
	$f[] = np_f( 'pro_cierre_linea_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'pro_cierre_linea_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 50 ), 'instructions' => $br ) );
	$f[] = np_f( 'pro_cierre_texto', 'Texto', 'text' );
	$f[] = np_f( 'pro_cierre_btn_texto', 'Botón · texto', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );
	$f[] = np_f( 'pro_cierre_btn_url', 'Botón · enlace', 'text', array( 'wrapper' => array( 'width' => 50 ) ) );

	acf_add_local_field_group( array(
		'key'            => 'group_np_proceso',
		'title'          => 'Contenido de Proceso',
		'fields'         => $f,
		'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-proceso.php' ) ) ),
		'hide_on_screen' => $hide,
		'style'          => 'seamless',
	) );

	/* ============================ CONTACTO ============================ */
	acf_add_local_field_group( array(
		'key'            => 'group_np_contacto',
		'title'          => 'Contenido de Contacto',
		'fields'         => array(
			np_f( 'con_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) ),
			np_f( 'con_titulo_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 35 ) ) ),
			np_f( 'con_titulo_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 35 ), 'instructions' => $em ) ),
			np_f( 'con_bajada', 'Bajada', 'textarea' ),
			np_f( 'con_directo', 'Frase antes del correo y WhatsApp', 'text', array( 'instructions' => 'El correo y el WhatsApp se toman de Inicio → Ajustes generales.' ) ),
			np_msg( 'form', 'Los campos del formulario, el correo que recibes y la respuesta automática se editan en <strong>Contacto → Formularios de contacto</strong>.' ),
		),
		'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-contacto.php' ) ) ),
		'hide_on_screen' => $hide,
		'style'          => 'seamless',
	) );

	/* ============================ GRACIAS ============================ */
	acf_add_local_field_group( array(
		'key'            => 'group_np_gracias',
		'title'          => 'Contenido de Gracias',
		'fields'         => array(
			np_f( 'gra_label', 'Etiqueta', 'text', array( 'wrapper' => array( 'width' => 30 ) ) ),
			np_f( 'gra_titulo_1', 'Título · línea 1', 'text', array( 'wrapper' => array( 'width' => 35 ) ) ),
			np_f( 'gra_titulo_2', 'Título · línea 2', 'text', array( 'wrapper' => array( 'width' => 35 ), 'instructions' => $em ) ),
			np_f( 'gra_texto', 'Texto', 'textarea' ),
			np_f( 'gra_btn1_texto', 'Botón · texto', 'text', array( 'wrapper' => array( 'width' => 25 ) ) ),
			np_f( 'gra_btn1_url', 'Botón · enlace', 'text', array( 'wrapper' => array( 'width' => 25 ) ) ),
			np_f( 'gra_btn2_texto', 'Enlace · texto', 'text', array( 'wrapper' => array( 'width' => 25 ) ) ),
			np_f( 'gra_btn2_url', 'Enlace · destino', 'text', array( 'wrapper' => array( 'width' => 25 ) ) ),
		),
		'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-gracias.php' ) ) ),
		'hide_on_screen' => $hide,
		'style'          => 'seamless',
	) );

	/* ============================ SEO (todas las páginas) ============================ */
	acf_add_local_field_group( array(
		'key'        => 'group_np_seo',
		'title'      => 'SEO de esta página',
		'fields'     => array(
			np_msg( 'seo', 'Si los dejas vacíos, el tema usa un título y una descripción pensados para esta página.' ),
			np_f( 'seo_titulo', 'Título en Google', 'text', array( 'maxlength' => 65, 'instructions' => 'Hasta 60 caracteres. Ej: Contacto | NodoPixel' ) ),
			np_f( 'seo_descripcion', 'Descripción en Google', 'textarea', array( 'maxlength' => 165, 'rows' => 2, 'instructions' => 'Entre 120 y 160 caracteres: qué encontrará la persona en esta página.' ) ),
			np_f( 'seo_imagen', 'Imagen al compartir (WhatsApp, LinkedIn…)', 'image', array( 'instructions' => '1200 × 630 px. Si la dejas vacía se usa la imagen general de NodoPixel.' ) ),
			np_f( 'seo_noindex', 'Ocultar esta página de Google', 'true_false', array( 'ui' => 1 ) ),
		),
		'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ),
		'position'   => 'normal',
		'menu_order' => 99,
		'style'      => 'default',
	) );
} );

/* El editor de bloques no hace falta en las páginas armadas con campos */
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	if ( 'page' !== $post->post_type ) {
		return $use;
	}
	$tpl = get_page_template_slug( $post );
	if ( (int) get_option( 'page_on_front' ) === (int) $post->ID || in_array( $tpl, array( 'template-nosotros.php', 'template-servicios.php', 'template-proceso.php', 'template-contacto.php', 'template-gracias.php' ), true ) ) {
		return false;
	}
	return $use;
}, 10, 2 );
