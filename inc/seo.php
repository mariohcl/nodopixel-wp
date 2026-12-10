<?php
/**
 * SEO sin plugins: título, descripción, robots, Open Graph, Twitter, datos estructurados
 * (JSON-LD) y sitemap nativo de WordPress depurado.
 *
 * Si algún día se instala Yoast o Rank Math, este módulo se apaga solo para no duplicar.
 */

defined( 'ABSPATH' ) || exit;

/** ¿Hay un plugin de SEO activo? */
function np_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'SEOPress' );
}

/** Clave de SEO por defecto de la página actual (inicio, nosotros, contacto, gracias, privacidad, cookies). */
function np_seo_key() {
	$tpl = np_template();
	if ( in_array( $tpl, array( 'inicio', 'nosotros', 'servicios', 'proceso', 'contacto', 'gracias', '404' ), true ) ) {
		return $tpl;
	}
	if ( is_page() ) {
		$id  = get_queried_object_id();
		$ids = array_flip( array_map( 'intval', (array) get_option( 'np_pages', array() ) ) );
		return $ids[ $id ] ?? '';
	}
	return '';
}

/** Título SEO de la página actual. */
function np_seo_title() {
	if ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), 'seo_titulo', true );
		if ( $custom ) {
			return $custom;
		}
	}
	$d   = np_seo_defaults();
	$key = np_seo_key();
	if ( $key && isset( $d[ $key ] ) ) {
		return $d[ $key ][0];
	}
	return '';
}

/** Descripción SEO de la página actual. */
function np_seo_description() {
	if ( is_singular() ) {
		$id     = get_queried_object_id();
		$custom = get_post_meta( $id, 'seo_descripcion', true );
		if ( $custom ) {
			return $custom;
		}
	}
	$d   = np_seo_defaults();
	$key = np_seo_key();
	if ( $key && isset( $d[ $key ] ) ) {
		return $d[ $key ][1];
	}
	if ( is_singular() && has_excerpt() ) {
		return wp_strip_all_tags( get_the_excerpt() );
	}
	return $d['inicio'][1];
}

/** Imagen para compartir (1200 × 630). */
function np_seo_image() {
	if ( is_singular() ) {
		$id = (int) get_post_meta( get_queried_object_id(), 'seo_imagen', true );
		if ( $id ) {
			$src = wp_get_attachment_image_src( $id, 'full' );
			if ( $src ) {
				return array( $src[0], $src[1], $src[2], get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			}
		}
	}
	return array( np_asset( 'img/og-nodopixel.jpg' ), 1200, 630, 'NodoPixel — Diseño y desarrollo web para empresas' );
}

/** URL canónica de la página actual. */
function np_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) wp_get_canonical_url( get_queried_object_id() );
	}
	return home_url( add_query_arg( array() ) );
}

/* Idioma del sitio: español de Chile, aunque WordPress esté en otro idioma */
add_filter( 'language_attributes', function ( $output ) {
	return preg_replace( '/lang="[^"]*"/', 'lang="es-CL"', $output );
} );

if ( ! np_seo_plugin_active() ) {

	/* <title> */
	add_filter( 'pre_get_document_title', function ( $title ) {
		$t = np_seo_title();
		return $t ? $t : $title;
	} );
	add_filter( 'document_title_separator', fn() => '|' );

	/* robots: Gracias y las páginas marcadas como ocultas no se indexan */
	add_filter( 'wp_robots', function ( $robots ) {
		$noindex = 'gracias' === np_template()
			|| ( is_singular() && get_post_meta( get_queried_object_id(), 'seo_noindex', true ) )
			|| is_404() || is_search();
		if ( $noindex ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
			unset( $robots['max-image-preview'] );
		} else {
			$robots['max-snippet']       = '-1';
			$robots['max-video-preview'] = '-1';
		}
		return $robots;
	} );

	/* description + Open Graph + Twitter */
	add_action( 'wp_head', function () {
		$title = wp_get_document_title();
		$desc  = np_seo_description();
		$url   = np_seo_url();
		$img   = np_seo_image();

		$tags = array(
			array( 'name', 'description', $desc ),
			array( 'property', 'og:type', 'website' ),
			array( 'property', 'og:locale', 'es_CL' ),
			array( 'property', 'og:site_name', get_bloginfo( 'name' ) ),
			array( 'property', 'og:title', $title ),
			array( 'property', 'og:description', $desc ),
			array( 'property', 'og:url', $url ),
			array( 'property', 'og:image', $img[0] ),
			array( 'property', 'og:image:width', $img[1] ),
			array( 'property', 'og:image:height', $img[2] ),
			array( 'property', 'og:image:alt', $img[3] ),
			array( 'name', 'twitter:card', 'summary_large_image' ),
			array( 'name', 'twitter:title', $title ),
			array( 'name', 'twitter:description', $desc ),
			array( 'name', 'twitter:image', $img[0] ),
		);
		echo "\n<!-- SEO · NodoPixel -->\n";
		foreach ( $tags as $t ) {
			if ( '' !== (string) $t[2] ) {
				printf( '<meta %s="%s" content="%s">' . "\n", $t[0], esc_attr( $t[1] ), esc_attr( $t[2] ) );
			}
		}
	}, 5 );

	/* Datos estructurados (schema.org) */
	add_action( 'wp_head', 'np_seo_jsonld', 30 );
}

/** JSON-LD: organización (servicio profesional), sitio, página y migas. */
function np_seo_jsonld() {
	$home   = home_url( '/' );
	$org_id = $home . '#organizacion';
	$site   = $home . '#sitio';
	$url    = np_seo_url();
	$img    = np_seo_image();
	$correo = sanitize_email( np_get( 'gen_correo' ) );
	$wsp    = preg_replace( '/[^\d+]/', '', (string) ( np_get( 'gen_telefono' ) ?: np_get( 'gen_whatsapp' ) ) );

	$org = array(
		'@type'       => 'ProfessionalService',
		'@id'         => $org_id,
		'name'        => get_bloginfo( 'name' ),
		'url'         => $home,
		'logo'        => array(
			'@type'  => 'ImageObject',
			'url'    => np_asset( 'img/favicon/favicon-192.png' ),
			'width'  => 192,
			'height' => 192,
		),
		'image'       => np_asset( 'img/og-nodopixel.jpg' ),
		'description' => np_seo_defaults()['inicio'][1],
		'slogan'      => 'Primero la idea. Después, le damos forma en píxeles.',
		'areaServed'  => array( '@type' => 'Country', 'name' => 'Chile' ),
		'knowsLanguage' => 'es',
		'knowsAbout'  => array( 'Diseño web B2B', 'Diseño web', 'Desarrollo web', 'Rediseño de sitios web', 'Tiendas online', 'WordPress', 'WooCommerce' ),
		'hasOfferCatalog' => array(
			'@type'           => 'OfferCatalog',
			'name'            => 'Servicios de diseño y desarrollo web',
			'itemListElement' => array_map(
				fn( $s ) => array(
					'@type'       => 'Offer',
					'itemOffered' => array(
						'@type'       => 'Service',
						'name'        => $s[0],
						'serviceType' => $s[1],
						'description' => $s[2],
						'areaServed'  => array( '@type' => 'Country', 'name' => 'Chile' ),
					),
				),
				array(
					array( 'Sitios corporativos', 'Diseño y desarrollo de sitio web corporativo', 'Presentamos tu empresa con un diseño claro que facilite el primer contacto.' ),
					array( 'Renovación de sitios', 'Rediseño de sitio web', 'Revisamos tu sitio actual y renovamos su diseño para que responda a lo que hoy necesitas.' ),
					array( 'Tiendas online', 'Desarrollo de tienda online', 'Creamos tu tienda online para mostrar tus productos y recibir pedidos por la web.' ),
				)
			),
		),
	);
	if ( $correo ) {
		$org['email'] = $correo;
	}
	if ( $wsp ) {
		$org['telephone'] = $wsp;
	}
	if ( $correo || $wsp ) {
		$org['contactPoint'] = array_filter( array(
			'@type'             => 'ContactPoint',
			'contactType'       => 'sales',
			'email'             => $correo ?: null,
			'telephone'         => $wsp ?: null,
			'areaServed'        => 'CL',
			'availableLanguage' => 'es',
		) );
	}

	$graph = array(
		$org,
		array(
			'@type'      => 'WebSite',
			'@id'        => $site,
			'url'        => $home,
			'name'       => get_bloginfo( 'name' ),
			'inLanguage' => 'es-CL',
			'publisher'  => array( '@id' => $org_id ),
		),
	);

	if ( is_singular() || is_front_page() ) {
		$types = array(
			'inicio'   => 'WebPage',
			'nosotros' => 'AboutPage',
			'contacto' => 'ContactPage',
		);
		$page = array(
			'@type'              => $types[ np_template() ] ?? 'WebPage',
			'@id'                => $url . '#pagina',
			'url'                => $url,
			'name'               => wp_get_document_title(),
			'description'        => np_seo_description(),
			'inLanguage'         => 'es-CL',
			'isPartOf'           => array( '@id' => $site ),
			'about'              => array( '@id' => $org_id ),
			'primaryImageOfPage' => array( '@type' => 'ImageObject', 'url' => $img[0], 'width' => $img[1], 'height' => $img[2] ),
		);
		if ( is_singular() ) {
			$page['datePublished'] = get_the_date( 'c' );
			$page['dateModified']  = get_the_modified_date( 'c' );
		}
		if ( ! is_front_page() ) {
			$page['breadcrumb'] = array( '@id' => $url . '#migas' );
			$graph[]            = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#migas',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $home ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => get_the_title( get_queried_object_id() ), 'item' => $url ),
				),
			);
		}
		$graph[] = $page;
	}

	echo "<script type=\"application/ld+json\">\n" . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . "\n</script>\n";
}

/* ---------------------------------------------------------------
 * Sitemap nativo (/wp-sitemap.xml): solo lo que vale la pena indexar
 * ------------------------------------------------------------- */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

add_filter( 'wp_sitemaps_taxonomies', function ( $taxonomies ) {
	// El sitio aún no tiene blog: sin categorías ni etiquetas vacías en el sitemap.
	return wp_count_posts( 'post' )->publish ? $taxonomies : array();
} );

add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['attachment'] );
	if ( ! wp_count_posts( 'post' )->publish ) {
		unset( $types['post'] );
	}
	return $types;
} );

add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	if ( 'page' !== $post_type ) {
		return $args;
	}
	$exclude = get_posts( array(
		'post_type'      => 'page',
		'fields'         => 'ids',
		'posts_per_page' => -1,
		'meta_key'       => 'seo_noindex', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	$ids = get_option( 'np_pages', array() );
	if ( ! empty( $ids['gracias'] ) ) {
		$exclude[] = (int) $ids['gracias'];
	}
	$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $exclude );
	return $args;
}, 10, 2 );

/* Las páginas de adjuntos no aportan: redirigen al archivo */
add_action( 'template_redirect', function () {
	if ( is_attachment() ) {
		$url = wp_get_attachment_url( get_queried_object_id() );
		if ( $url ) {
			wp_safe_redirect( $url, 301 );
			exit;
		}
	}
} );

/* Texto alternativo automático al subir una imagen (a partir del nombre del archivo), si queda vacío */
add_action( 'add_attachment', function ( $id ) {
	if ( ! wp_attachment_is_image( $id ) || get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
		return;
	}
	$title = get_the_title( $id );
	$alt   = ucfirst( trim( preg_replace( '/[-_]+/', ' ', preg_replace( '/\.\w+$/', '', $title ) ) ) );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $alt ) );
	}
} );
