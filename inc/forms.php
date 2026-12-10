<?php
/**
 * Contact Form 7: el tema crea el formulario de contacto (campos, correo, mensajes),
 * lo muestra en la página Contacto y redirige a Gracias al enviarse.
 * Turnstile: se activa en Contacto → Integración → Cloudflare Turnstile (modo invisible).
 */

defined( 'ABSPATH' ) || exit;

/* CF7 sin <p> ni <br> automáticos: el formulario ya trae su estructura */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/* CSS y JS de CF7 solo en la página de contacto (el resto del sitio queda más liviano) */
add_filter( 'wpcf7_load_js', fn() => 'contacto' === np_template() );
add_filter( 'wpcf7_load_css', '__return_false' ); // el tema trae sus propios estilos para el formulario
add_action( 'wp_enqueue_scripts', function () {
	if ( 'contacto' === np_template() && function_exists( 'wpcf7_enqueue_scripts' ) ) {
		wpcf7_enqueue_scripts();
	}
}, 30 );

/* El correo llega a la dirección de "Ajustes generales" (si está completa) */
add_filter( 'wpcf7_mail_components', function ( $components, $form, $mail ) {
	$to = sanitize_email( np_get( 'gen_correo' ) );
	if ( $to && 'mail' === $mail->name() && (int) $form->id() === (int) get_option( 'np_cf7_form' ) ) {
		$components['recipient'] = $to;
	}
	return $components;
}, 10, 3 );

/** Plantilla del formulario (mismo marcado del prototipo → mismos estilos). */
function np_cf7_template() {
	$privacidad = esc_url( np_page_url( 'privacidad' ) );
	return <<<CF7
<div class="np-form__grid">
  <div class="np-field">
    <label class="np-field__label" for="np-nombre">Nombre <span class="np-field__req" aria-hidden="true">*</span></label>
    [text* nombre id:np-nombre class:np-input autocomplete:name]
  </div>
  <div class="np-field">
    <label class="np-field__label" for="np-empresa">Empresa <span class="np-field__req" aria-hidden="true">*</span></label>
    [text* empresa id:np-empresa class:np-input autocomplete:organization]
  </div>
  <div class="np-field">
    <label class="np-field__label" for="np-correo">Correo <span class="np-field__req" aria-hidden="true">*</span></label>
    [email* correo id:np-correo class:np-input autocomplete:email]
  </div>
  <div class="np-field">
    <label class="np-field__label" for="np-telefono">Teléfono <span class="np-field__opt">(opcional)</span></label>
    [tel telefono id:np-telefono class:np-input autocomplete:tel placeholder "+56 9"]
  </div>
  <fieldset class="np-field np-field--full np-field--chips">
    <legend class="np-field__label">¿Qué necesitas? <span class="np-field__req" aria-hidden="true">*</span></legend>
    [radio tipo class:np-chips use_label_element "Sitio corporativo" "Renovación de sitio" "Catálogo con cotización" "Tienda online" "Aún no lo sé"]
  </fieldset>
  <div class="np-field np-field--full">
    <label class="np-field__label" for="np-sitio">Sitio web actual <span class="np-field__opt">(opcional)</span></label>
    [text sitio id:np-sitio class:np-input autocomplete:url placeholder "tuempresa.cl"]
  </div>
  <fieldset class="np-field np-field--full np-field--chips">
    <legend class="np-field__label">¿Para cuándo lo necesitas? <span class="np-field__req" aria-hidden="true">*</span></legend>
    [radio plazo class:np-chips use_label_element "Lo antes posible" "En 1 a 3 meses" "Estoy evaluando opciones"]
  </fieldset>
  <div class="np-field np-field--full">
    <label class="np-field__label" for="np-mensaje">Cuéntanos de tu empresa y lo que buscas <span class="np-field__req" aria-hidden="true">*</span></label>
    [textarea* mensaje id:np-mensaje class:np-input class:np-input--area x4]
  </div>
</div>

[turnstile appearance:interaction-only size:flexible language:es]

<div class="np-form__foot">
  <div class="np-form__checks">
    [acceptance acepto class:np-check] Acepto la <a href="{$privacidad}" target="_blank">política de privacidad</a> y que NodoPixel use mis datos para responder esta consulta. <span class="np-field__req" aria-hidden="true">*</span> [/acceptance]
    [acceptance novedades optional class:np-check] Quiero recibir novedades, promociones y contenidos de NodoPixel por correo. Puedo darme de baja cuando quiera. [/acceptance]
  </div>
  <button type="submit" class="np-btn-solid wpcf7-submit">
    <span class="np-btn-solid__text"><span data-text="Enviar mensaje">Enviar mensaje</span></span>
    <span class="np-dot" aria-hidden="true"></span>
  </button>
</div>
CF7;
}

/** Correo que recibe NodoPixel y respuesta automática a quien escribe. */
function np_cf7_mail() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = preg_replace( '/^www\./', '', (string) $host );
	$from = '[_site_title] <noreply@' . $host . '>';

	$mail = array(
		'active'             => true,
		'subject'            => 'Nuevo contacto: [empresa] · [tipo]',
		'sender'             => $from,
		'recipient'          => '[_site_admin_email]',
		'body'               => "Nombre:   [nombre]\nEmpresa:  [empresa]\nCorreo:   [correo]\nTeléfono: [telefono]\n\nNecesita: [tipo]\nPlazo:    [plazo]\nSitio:    [sitio]\nAcepta recibir novedades: [novedades]\n\nMensaje:\n[mensaje]\n\n--\nEnviado desde [_url] el [_date] a las [_time].",
		'additional_headers' => 'Reply-To: [nombre] <[correo]>',
		'attachments'        => '',
		'use_html'           => false,
		'exclude_blank'      => false,
	);
	$mail_2 = array(
		'active'             => true,
		'subject'            => 'Recibimos tu mensaje · NodoPixel',
		'sender'             => $from,
		'recipient'          => '[correo]',
		'body'               => "Hola [nombre]:\n\nGracias por escribirnos. Recibimos tu mensaje sobre [tipo] y te responderemos pronto.\n\nSi necesitas agregar algo, responde este correo.\n\nNodoPixel\n[_site_url]",
		'additional_headers' => 'Reply-To: [_site_admin_email]',
		'attachments'        => '',
		'use_html'           => false,
		'exclude_blank'      => false,
	);
	return array( $mail, $mail_2 );
}

/** Mensajes en el tono del sitio. */
function np_cf7_messages() {
	return array(
		'mail_sent_ok'             => 'Gracias, recibimos tu mensaje.',
		'mail_sent_ng'             => 'No pudimos enviar tu mensaje. Inténtalo de nuevo en unos minutos.',
		'validation_error'         => 'Revisa los campos marcados.',
		'spam'                     => 'No pudimos enviar tu mensaje. Inténtalo de nuevo en unos minutos.',
		'accept_terms'             => 'Necesitamos tu autorización para responderte.',
		'invalid_required'         => 'Completa este campo.',
		'invalid_too_long'         => 'Este texto es demasiado largo.',
		'invalid_too_short'        => 'Este texto es demasiado corto.',
		'upload_failed'            => 'No pudimos subir el archivo.',
		'invalid_email'            => 'Revisa el correo, parece incompleto.',
		'invalid_url'              => 'Revisa la dirección.',
		'invalid_tel'              => 'Revisa el teléfono.',
	);
}

/**
 * Crea el formulario (una sola vez). Devuelve su ID.
 */
function np_cf7_install() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return 0;
	}
	$id = (int) get_option( 'np_cf7_form' );
	if ( $id && get_post( $id ) ) {
		return $id;
	}

	$form = WPCF7_ContactForm::get_template( array( 'title' => 'Contacto NodoPixel' ) );
	list( $mail, $mail_2 ) = np_cf7_mail();
	$form->set_properties( array(
		'form'     => np_cf7_template(),
		'mail'     => $mail,
		'mail_2'   => $mail_2,
		'messages' => array_merge( (array) $form->prop( 'messages' ), np_cf7_messages() ),
		// El botón queda siempre activo: si falta aceptar la política, se avisa junto a la casilla.
		'additional_settings' => 'acceptance_as_validation: on',
	) );
	$id = (int) $form->save();
	if ( $id ) {
		update_option( 'np_cf7_form', $id );
	}
	return $id;
}

/* Si CF7 se activa después del tema, el formulario se crea en ese momento */
add_action( 'admin_init', function () {
	if ( class_exists( 'WPCF7_ContactForm' ) && ! get_option( 'np_cf7_form' ) ) {
		np_cf7_install();
	}
} );

/** Imprime el formulario en la página de contacto. */
function np_contact_form() {
	$id = (int) get_option( 'np_cf7_form' );
	if ( ! $id || ! shortcode_exists( 'contact-form-7' ) ) {
		if ( current_user_can( 'activate_plugins' ) ) {
			echo '<p class="np-contact__alt">Para mostrar el formulario, activa el plugin <strong>Contact Form 7</strong>. El tema crea el formulario automáticamente.</p>';
		}
		return;
	}
	printf(
		'<div class="np-form-wrap" data-redirect="%s">%s</div>',
		esc_url( np_page_url( 'gracias' ) ),
		do_shortcode( sprintf( '[contact-form-7 id="%d" html_class="np-form"]', $id ) )
	);
}

/**
 * CF7 pone la clase de [acceptance] en el <input>; el diseño la espera en el contenedor
 * (igual que en el prototipo), así que se copia ahí.
 */
add_filter( 'wpcf7_form_elements', function ( $html ) {
	return str_replace( 'class="wpcf7-form-control wpcf7-acceptance', 'class="wpcf7-form-control np-check wpcf7-acceptance', $html );
} );
