<?php
/**
 * Escritorio: aviso de plugins necesarios y página "Apariencia → NodoPixel" con el estado
 * de la instalación.
 */

defined( 'ABSPATH' ) || exit;

/** Plugins que usa el tema: [nombre, archivo principal, slug en wordpress.org, para qué]. */
function np_required_plugins() {
	return array(
		array( 'Advanced Custom Fields', 'advanced-custom-fields/acf.php', 'advanced-custom-fields', 'editar textos e imágenes de cada página' ),
		array( 'Contact Form 7', 'contact-form-7/wp-contact-form-7.php', 'contact-form-7', 'el formulario de contacto (el tema lo crea solo) y Cloudflare Turnstile' ),
		array( 'SMTP2GO', 'smtp2go/wp-smtp2go.php', 'smtp2go', 'que los correos del formulario lleguen y no caigan en spam' ),
	);
}

/** ¿Está activo un plugin (aunque la carpeta tenga otro nombre)? */
function np_plugin_active( $file ) {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( is_plugin_active( $file ) ) {
		return true;
	}
	$checks = array(
		'advanced-custom-fields/acf.php'       => fn() => class_exists( 'ACF' ),
		'contact-form-7/wp-contact-form-7.php' => fn() => defined( 'WPCF7_VERSION' ),
		'smtp2go/wp-smtp2go.php'               => fn() => (bool) array_filter( (array) get_option( 'active_plugins', array() ), fn( $f ) => 0 === strpos( $f, 'smtp2go' ) ),
	);
	return isset( $checks[ $file ] ) ? (bool) $checks[ $file ]() : false;
}

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	$missing = array_filter( np_required_plugins(), fn( $p ) => ! np_plugin_active( $p[1] ) );
	if ( ! $missing ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>NodoPixel</strong> necesita estos plugins:</p><ul style="list-style:disc;padding-left:20px">';
	foreach ( $missing as $p ) {
		$url = admin_url( 'plugin-install.php?s=' . rawurlencode( $p[2] ) . '&tab=search&type=term' );
		printf( '<li><a href="%s"><strong>%s</strong></a>: %s.</li>', esc_url( $url ), esc_html( $p[0] ), esc_html( $p[3] ) );
	}
	echo '</ul></div>';
} );

/* Apariencia → NodoPixel: estado y reinstalación del contenido que falte */
add_action( 'admin_menu', function () {
	add_theme_page( 'NodoPixel', 'NodoPixel', 'manage_options', 'nodopixel', 'np_admin_page' );
} );

add_action( 'admin_post_np_reinstall', function () {
	check_admin_referer( 'np_reinstall' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sin permiso.' );
	}
	np_install();
	wp_safe_redirect( admin_url( 'themes.php?page=nodopixel&ok=1' ) );
	exit;
} );

function np_admin_page() {
	$pages = (array) get_option( 'np_pages', array() );
	$media = (array) get_option( 'np_media', array() );
	$form  = (int) get_option( 'np_cf7_form' );
	?>
	<div class="wrap">
		<h1>NodoPixel</h1>
		<?php if ( isset( $_GET['ok'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success"><p>Listo: se revisó la instalación y se creó lo que faltaba.</p></div>
		<?php endif; ?>

		<h2>Estado</h2>
		<table class="widefat striped" style="max-width:760px">
			<tbody>
				<?php foreach ( np_pages_def() as $slug => $def ) : ?>
					<tr>
						<td><?php echo esc_html( $def[0] ); ?></td>
						<td><?php echo ! empty( $pages[ $slug ] ) && get_post( $pages[ $slug ] ) ? '<a href="' . esc_url( get_edit_post_link( $pages[ $slug ] ) ) . '">Editar</a> · <a href="' . esc_url( get_permalink( $pages[ $slug ] ) ) . '" target="_blank">Ver</a>' : 'Falta'; ?></td>
					</tr>
				<?php endforeach; ?>
				<tr><td>Medios importados</td><td><?php echo (int) count( $media ) . ' / ' . (int) count( np_seed_media() ); ?></td></tr>
				<tr><td>Formulario de contacto</td><td><?php echo $form && get_post( $form ) ? '<a href="' . esc_url( admin_url( 'admin.php?page=wpcf7&post=' . $form . '&action=edit' ) ) . '">Editar formulario</a>' : 'Se crea al activar Contact Form 7'; ?></td></tr>
				<?php foreach ( np_required_plugins() as $p ) : ?>
					<tr><td><?php echo esc_html( $p[0] ); ?></td><td><?php echo np_plugin_active( $p[1] ) ? 'Activo' : 'Falta instalar y activar'; ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<h2>Pasos finales</h2>
		<ol style="max-width:760px">
			<li><strong>Correo público:</strong> Páginas → Inicio → pestaña <em>Ajustes generales</em>. Es el que se muestra en el sitio y en los datos para Google.</li>
			<li><strong>Destinatario de las consultas:</strong> Contacto → Contacto NodoPixel → pestaña <em>Correo</em> → <em>Para</em>. Es independiente del correo público.</li>
			<li><strong>SMTP2GO:</strong> Ajustes → SMTP2GO → pega tu API key y usa un remitente verificado de nodopixel.cl.</li>
			<li><strong>Cloudflare Turnstile:</strong> Contacto → Integración → Cloudflare Turnstile → pega la clave del sitio y la secreta (crea el widget en modo <em>Invisible</em> en Cloudflare).</li>
			<li><strong>Políticas:</strong> completa lo resaltado en amarillo en Privacidad y Cookies (razón social, RUT, correo, hosting y proveedor de correo).</li>
			<li><strong>Google:</strong> en Search Console, envía <code><?php echo esc_html( home_url( '/wp-sitemap.xml' ) ); ?></code>.</li>
		</ol>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="np_reinstall">
			<?php wp_nonce_field( 'np_reinstall' ); ?>
			<p><button class="button">Revisar instalación y crear lo que falte</button></p>
			<p class="description">No sobrescribe textos ni imágenes que ya hayas editado.</p>
		</form>
	</div>
	<?php
}
