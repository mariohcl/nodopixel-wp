<?php
/**
 * Texto inicial de las páginas legales (bloques de WordPress, editables).
 * {privacidad} y {cookies} se reemplazan por los enlaces reales al instalar.
 * Lo resaltado en amarillo (mark.np-pending) son datos que faltan completar.
 */
defined( 'ABSPATH' ) || exit;

function np_legal_content() {
	return array(
		'privacidad' => array(
			'excerpt' => 'En NodoPixel solo pedimos los datos que necesitamos para responder tu consulta. Aquí te contamos cuáles son, para qué los usamos y cómo puedes ejercer tus derechos.',
			'content' => <<<'NPHTML'
<!-- wp:heading -->
<h2 class="wp-block-heading">1. Quién es responsable</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>El responsable del tratamiento de tus datos es NodoPixel (<mark class="np-pending">razón social y RUT por confirmar</mark>), titular del sitio <strong>nodopixel.cl</strong>. El dominio <strong>nodopixel.tech</strong> también nos pertenece y redirige a este sitio.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Para cualquier consulta sobre privacidad escríbenos a <mark class="np-pending">correo de contacto por confirmar</mark>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">2. Qué datos recogemos</h2>
<!-- /wp:heading -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Los que tú nos entregas</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Cuando completas el formulario de contacto:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Nombre, empresa y correo.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Teléfono y sitio web actual, si decides incluirlos.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Lo que necesitas, el plazo y tu mensaje.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Tus autorizaciones: la de responder tu consulta y, si la marcas, la de recibir novedades.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Los que se generan al visitar el sitio</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Datos técnicos de seguridad que procesa Cloudflare Turnstile al proteger el formulario (ver punto 4).</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Registros técnicos del servidor (dirección IP, fecha y hora, navegador), que el hosting genera para el funcionamiento y la seguridad del sitio.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>No usamos herramientas de publicidad ni de analítica que te sigan entre sitios. No pedimos datos sensibles; te pedimos no incluirlos en tu mensaje.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">3. Para qué los usamos</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><strong>Responder tu consulta</strong> y, si corresponde, preparar y enviarte una propuesta. Lo hacemos porque tú nos lo pides y lo autorizas al enviar el formulario.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Enviarte novedades, promociones y contenidos</strong> de NodoPixel, solo si marcaste esa casilla. Es opcional y puedes retirar tu autorización cuando quieras, con el enlace incluido en cada correo o escribiéndonos.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Proteger el sitio</strong> contra envíos automáticos, spam y abusos.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>No vendemos ni arrendamos tus datos, y no los usamos para fines distintos a los indicados aquí.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">4. Protección contra bots (Cloudflare Turnstile)</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Para evitar el spam, el formulario está protegido con <strong>Cloudflare Turnstile</strong>, un servicio de Cloudflare, Inc. que usamos en <strong>modo invisible</strong>: funciona en segundo plano y no tienes que resolver ningún desafío ni marcar ninguna casilla.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Para distinguir a una persona de un programa automatizado, Turnstile procesa señales técnicas de tu navegador, como la dirección IP, la huella TLS, el encabezado User-Agent y la clave y el origen del sitio. Según Cloudflare, estas señales son estrictamente necesarias para detectar y bloquear bots, y no se usan para identificarte, perfilarte ni mostrarte publicidad.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Cloudflare procesa estas señales por encargo nuestro para proteger el sitio y, además, como responsable propio para mejorar la detección de bots de Turnstile. Puedes leer los detalles en el <a href="https://www.cloudflare.com/turnstile-privacy-policy/" target="_blank" rel="noopener">anexo de privacidad de Turnstile</a> y en la <a href="https://www.cloudflare.com/privacypolicy/" target="_blank" rel="noopener">política de privacidad de Cloudflare</a>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">5. Con quién los compartimos</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Solo con proveedores que necesitamos para que el sitio funcione, y únicamente para esas tareas:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><strong>Cloudflare:</strong> seguridad (Turnstile), DNS y entrega de algunos archivos del sitio.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Hosting:</strong> <mark class="np-pending">proveedor por confirmar</mark>, donde se aloja el sitio.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Correo:</strong> <mark class="np-pending">proveedor por confirmar</mark>, para recibir tu mensaje y responderte, y para enviar novedades si las aceptaste.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>Algunos de estos proveedores procesan datos fuera de Chile, por ejemplo en Estados Unidos. Trabajamos con proveedores que ofrecen medidas de seguridad y protección de datos adecuadas. También podríamos entregar datos si una ley o una autoridad competente lo exige.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">6. Cuánto tiempo los guardamos</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><strong>Consultas:</strong> hasta 24 meses desde nuestro último contacto. Si trabajamos juntos, el tiempo que dure la relación y lo que exija la ley.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Novedades:</strong> hasta que retires tu autorización.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Registros técnicos y de seguridad:</strong> el tiempo que definan el hosting y Cloudflare para operar y proteger el sitio.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">7. Tus derechos</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Según la Ley N° 19.628 sobre protección de la vida privada, puedes pedir <strong>acceder</strong> a tus datos, <strong>rectificarlos</strong>, <strong>eliminarlos</strong> u <strong>oponerte</strong> a su uso. También puedes retirar en cualquier momento tu autorización para recibir novedades. Cuando entre en vigencia la Ley N° 21.719, también podrás ejercer los demás derechos que ella reconoce, como la portabilidad.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Para ejercerlos, escríbenos a <mark class="np-pending">correo de contacto por confirmar</mark> indicando tu nombre, el correo que usaste y lo que necesitas. Te responderemos dentro de los plazos que fija la ley.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">8. Seguridad</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>El sitio funciona con conexión cifrada (HTTPS) y solo las personas de NodoPixel que necesitan responder tu consulta tienen acceso a tus datos. Aun así, ningún sistema en internet es completamente infalible.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Este sitio no está dirigido a menores de 18 años.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">9. Cambios a esta política</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Podemos actualizar esta política cuando cambien nuestros servicios o la ley. La fecha de la última actualización siempre estará al inicio de esta página. Para saber qué cookies y almacenamiento usa el sitio, revisa la <a href="{cookies}">política de cookies</a>.</p>
<!-- /wp:paragraph -->
NPHTML
		),
		'cookies' => array(
			'excerpt' => 'Este sitio no usa cookies de publicidad ni de analítica. Solo usa lo estrictamente necesario para funcionar y protegerse de bots.',
			'content' => <<<'NPHTML'
<!-- wp:heading -->
<h2 class="wp-block-heading">1. Qué son las cookies</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Las cookies son pequeños archivos que un sitio guarda en tu navegador. Otras tecnologías parecidas, como el almacenamiento de sesión (<em>sessionStorage</em>), cumplen funciones similares y también las incluimos aquí.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">2. Qué usamos</h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table><thead><tr><th>Nombre</th><th>Quién</th><th>Para qué</th><th>Duración</th><th>Tipo</th></tr></thead><tbody><tr><td><code>np-pre</code></td><td>NodoPixel</td><td>Recordar que ya viste la animación de carga, para no repetirla en cada página.</td><td>Hasta cerrar la pestaña</td><td>Almacenamiento de sesión · necesario</td></tr><tr><td><code>np-nav</code></td><td>NodoPixel</td><td>Mostrar la transición al pasar de una página a otra.</td><td>Se borra al cargar la página siguiente</td><td>Almacenamiento de sesión · necesario</td></tr><tr><td>Turnstile</td><td>Cloudflare</td><td>Verificar en segundo plano (modo invisible) que quien envía el formulario es una persona y no un bot.</td><td>Según Cloudflare</td><td>Seguridad · necesario</td></tr><tr><td>Cookies de seguridad de Cloudflare<br>(por ejemplo <code>__cf_bm</code>, <code>cf_clearance</code>)</td><td>Cloudflare</td><td>Proteger el sitio de tráfico automatizado. Solo se crean si la protección de Cloudflare lo requiere.</td><td>Según Cloudflare</td><td>Seguridad · necesario</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p>Más información sobre Turnstile en la <a href="{privacidad}#turnstile">política de privacidad</a> y en la <a href="https://www.cloudflare.com/turnstile-privacy-policy/" target="_blank" rel="noopener">documentación de Cloudflare</a>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">3. Por qué no te pedimos aceptar cookies</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Todo lo que aparece en la tabla es necesario para que el sitio funcione o esté protegido, por eso no mostramos un aviso para aceptarlas. Si en el futuro sumamos herramientas de analítica o publicidad, te pediremos tu autorización antes de activarlas y actualizaremos esta página.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">4. Cómo gestionarlas</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Puedes ver, bloquear o borrar las cookies y el almacenamiento desde la configuración de tu navegador. Si bloqueas las de seguridad, es posible que el formulario de contacto no se pueda enviar.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">5. Contacto</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Si tienes dudas, escríbenos a <mark class="np-pending">correo de contacto por confirmar</mark> o revisa nuestra <a href="{privacidad}">política de privacidad</a>.</p>
<!-- /wp:paragraph -->
NPHTML
		),
	);
}
