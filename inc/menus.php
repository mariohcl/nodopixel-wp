<?php
/**
 * Menús: el menú grande (con número y animación por línea) y los enlaces simples del footer.
 * En la portada, los enlaces "/#seccion" se convierten en "#seccion" para que el scroll sea suave.
 */

defined( 'ABSPATH' ) || exit;

/** URL de un ítem de menú, ajustada a la página actual. */
function np_menu_href( $url ) {
	$home = trailingslashit( home_url( '/' ) );
	if ( is_front_page() && 0 === strpos( $url, $home . '#' ) ) {
		return substr( $url, strlen( $home ) );
	}
	if ( is_front_page() && 0 === strpos( $url, '/#' ) ) {
		return substr( $url, 1 );
	}
	return $url;
}

/** Walker del menú grande: <a class="np-menu__link"><span class="np-menu__n">01</span>… */
class NP_Walker_Big extends Walker_Nav_Menu {
	private $count = 0;

	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}
		++$this->count;
		$current = in_array( 'current-menu-item', (array) $item->classes, true ) ? ' aria-current="page"' : '';
		$output .= sprintf(
			'<li><a class="np-menu__link" href="%1$s"%2$s><span class="np-menu__n">%3$02d</span><span class="np-ln"><span>%4$s</span></span></a>',
			esc_url( np_menu_href( $item->url ) ),
			$current,
			$this->count,
			esc_html( $item->title )
		);
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= "</li>\n";
		}
	}
}

/** Walker simple: <li><a href>Título</a></li> (footer). */
class NP_Walker_Simple extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}
		$output .= sprintf( '<li><a href="%s">%s</a>', esc_url( np_menu_href( $item->url ) ), esc_html( $item->title ) );
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= "</li>\n";
		}
	}
}

/** Enlaces por defecto (si aún no hay un menú asignado). */
function np_default_menu_items( $location ) {
	$items = array(
		'principal' => array(
			array( 'Inicio', home_url( '/#inicio' ) ),
			array( 'Nosotros', np_page_url( 'nosotros' ) ),
			array( 'Servicios', np_page_url( 'servicios' ) ),
			array( 'Proceso', np_page_url( 'proceso' ) ),
			array( 'Contacto', np_page_url( 'contacto' ) ),
		),
		'footer'    => array(
			array( 'Nosotros', np_page_url( 'nosotros' ) ),
			array( 'Servicios', np_page_url( 'servicios' ) ),
			array( 'Proceso', np_page_url( 'proceso' ) ),
			array( 'Contacto', np_page_url( 'contacto' ) ),
			array( 'Inicio', home_url( '/#inicio' ) ),
		),
		'legal'     => array(
			array( 'Privacidad', np_page_url( 'privacidad' ) ),
			array( 'Cookies', np_page_url( 'cookies' ) ),
		),
	);
	return $items[ $location ] ?? array();
}

/**
 * Imprime los <li> de un menú (sin <ul>): usa el menú de WordPress si está asignado,
 * o los enlaces por defecto.
 */
function np_menu_items( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array(
			'theme_location' => $location,
			'container'      => false,
			'items_wrap'     => '%3$s',
			'depth'          => 1,
			'walker'         => 'principal' === $location ? new NP_Walker_Big() : new NP_Walker_Simple(),
			'fallback_cb'    => false,
		) );
		return;
	}
	foreach ( np_default_menu_items( $location ) as $i => $it ) {
		if ( 'principal' === $location ) {
			printf(
				'<li><a class="np-menu__link" href="%1$s"><span class="np-menu__n">%2$02d</span><span class="np-ln"><span>%3$s</span></span></a></li>' . "\n",
				esc_url( np_menu_href( $it[1] ) ),
				$i + 1,
				esc_html( $it[0] )
			);
		} else {
			printf( '<li><a href="%s">%s</a></li>' . "\n", esc_url( np_menu_href( $it[1] ) ), esc_html( $it[0] ) );
		}
	}
}

/** Enlaces legales en línea ("Privacidad · Cookies"). */
function np_legal_links() {
	$links = array();
	if ( has_nav_menu( 'legal' ) ) {
		$locations = get_nav_menu_locations();
		foreach ( (array) wp_get_nav_menu_items( $locations['legal'] ) as $it ) {
			if ( empty( $it->menu_item_parent ) ) {
				$links[] = sprintf( '<a href="%s">%s</a>', esc_url( $it->url ), esc_html( $it->title ) );
			}
		}
	} else {
		foreach ( np_default_menu_items( 'legal' ) as $it ) {
			$links[] = sprintf( '<a href="%s">%s</a>', esc_url( $it[1] ), esc_html( $it[0] ) );
		}
	}
	echo implode( ' · ', $links ); // phpcs:ignore WordPress.Security.EscapeOutput
}
