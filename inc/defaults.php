<?php
/**
 * Contenido inicial del sitio (el del prototipo aprobado).
 *
 * - np_seed_media(): archivos de /seed que se importan a la biblioteca de medios, con su
 *   texto alternativo, título y leyenda (lo que Google lee de cada imagen).
 * - np_defaults(): texto por defecto de cada campo. Si un campo editable queda vacío,
 *   el sitio muestra este texto. Las imágenes usan el nombre del archivo semilla.
 * - np_seo_defaults(): título y descripción de cada plantilla.
 */

defined( 'ABSPATH' ) || exit;

/** Medios que se importan al activar el tema. */
function np_seed_media() {
	return array(
		// Hero: imágenes del rastro del cursor.
		'trail-01.webp' => array( 'Escritorio con computador y notebook mostrando código de un sitio web', 'Rastro del hero 01' ),
		'trail-02.webp' => array( 'Manos que sostienen un cubo violeta sobre fondo amarillo, ilustración creativa', 'Rastro del hero 02' ),
		'trail-03.webp' => array( 'Grupo de personas mirando sus celulares en círculo, vista desde abajo', 'Rastro del hero 03' ),
		'trail-04.webp' => array( 'Tres jóvenes vistos desde abajo con el cielo de fondo', 'Rastro del hero 04' ),
		'trail-05.webp' => array( 'Collage de personas con globos de diálogo de colores', 'Rastro del hero 05' ),
		'trail-06.webp' => array( 'Pareja de pie en una ventana recortada sobre una pared amarilla', 'Rastro del hero 06' ),
		'trail-07.webp' => array( 'Hombre encuadrando con las manos sobre un fondo amarillo', 'Rastro del hero 07' ),
		// Inicio.
		'inicio-foto.webp'           => array( 'Personas trabajando con notebook en cabinas de colores naranjo, magenta y azul', 'Personas trabajando en cabinas de colores' ),
		'inicio-equipo.webp'         => array( 'Equipo de trabajo reunido en torno a una mesa, visto desde lo alto de un edificio', 'Equipo de trabajo visto desde lo alto' ),
		'servicio-concepto.webp'     => array( 'Diseñador trabajando en su computador en una oficina luminosa', 'Concepto y dirección' ),
		'servicio-identidad.webp'    => array( 'Mujer con chaqueta rosada celebrando sobre fondo lila', 'Diseño con identidad' ),
		'servicio-experiencias.webp' => array( 'Grupo de amigos mostrando sus celulares, vista desde abajo', 'Experiencias que fluyen' ),
		'servicio-detalle.webp'      => array( 'Desarrollador revisando código en su pantalla con notas adhesivas', 'Cuidado en cada detalle' ),
		'servicio-renovacion.webp'   => array( 'Dos personas programando un sitio web en computadores de escritorio', 'Renovación de sitios web' ),
		'sector-industria.webp'      => array( 'Estructura de acero de una nave industrial al atardecer', 'Sitios web para la industria' ),
		'sector-distribucion.webp'   => array( 'Vista aérea de autopistas que se cruzan', 'Sitios web para empresas de distribución' ),
		'sector-servicios.webp'      => array( 'Equipo en reunión visto a través de un ventanal', 'Sitios web para empresas de servicios' ),
		'sector-comercio.webp'       => array( 'Diseñadora trabajando en su taller de costura', 'Tiendas online para comercio' ),
		'proceso-conversar.webp'     => array( 'Dos personas se dan la mano al iniciar un proyecto web', 'Proceso 01: Conversar' ),
		'proceso-definir.webp'       => array( 'Equipo ordenando ideas con notas adhesivas en un panel de vidrio', 'Proceso 02: Definir' ),
		'proceso-disenar.webp'       => array( 'Diseñadora concentrada trabajando en su notebook', 'Proceso 03: Diseñar' ),
		'proceso-desarrollar.webp'   => array( 'Programador escribiendo código en dos monitores', 'Proceso 04: Desarrollar' ),
		'proceso-publicar.webp'      => array( 'Código de un sitio web en una pantalla con luces de colores', 'Proceso 05: Publicar' ),
		'enfoque-empresa.webp'       => array( 'Hombre sonriente sentado con los pulgares arriba sobre fondo celeste', 'Enfoque: tu empresa' ),
		'enfoque-haces.webp'         => array( 'Hombre encuadrando con las manos sobre un fondo amarillo', 'Enfoque: lo que haces' ),
		'enfoque-ofreces.webp'       => array( 'Hombre revisando una tablet junto a una ventana', 'Enfoque: lo que ofreces' ),
		'enfoque-consulta.webp'      => array( 'Emprendedora hablando por teléfono en su taller con notebook', 'Enfoque: cada consulta' ),
		'cierre-poster.webp'         => array( 'Manos de un equipo creativo revisando bocetos de un sitio web', 'Conversemos sobre tu web' ),
		'cierre-conversemos.mp4'     => array( 'Manos de un equipo creativo revisando wireframes de un sitio web', 'Video: conversemos sobre tu web' ),
		// Nosotros.
		'nosotros-estudio.webp'      => array( 'Persona trabajando en un computador, vista desde arriba', 'Estudio NodoPixel' ),
	);
}

/** Texto por defecto de cada campo (mismo contenido del prototipo). */
function np_defaults() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}
	$d = array(
		/* ---------- Ajustes generales (se editan en la portada) ---------- */
		'gen_correo'        => '',
		'gen_telefono'      => '+56 9 7624 5772',
		'gen_whatsapp'      => '+56 9 7624 5772',
		'gen_footer_texto'  => 'Especialistas en **B2B**: diseñamos **sitios corporativos**, renovamos **sitios existentes** y creamos **tiendas online** para tu empresa. ¿Creamos o renovamos tu web?',
		'gen_footer_firma'  => 'Hecho en casa: idea, diseño y código.',
		'gen_footer_lema'   => 'Diseño y desarrollo web',
		'gen_menu_lema'     => 'Sitios web para empresas',

		/* ---------- Inicio: hero ---------- */
		'hero_titulo_1'     => 'NODOPIXEL',
		'hero_titulo_2'     => 'TECH',
		'hero_h1_sr'        => 'Diseño y desarrollo web B2B para empresas',
		'hero_bajada'       => 'PRIMERO LA IDEA. DESPUÉS, LE DAMOS FORMA',
		'hero_bajada_color' => 'EN PÍXELES.',
		'hero_btn1_texto'   => '¿Quieres saber más?',
		'hero_btn1_url'     => '#nosotros',
		'hero_btn2_texto'   => 'Hablemos de tu web',
		'hero_btn2_url'     => '/contacto/',
		'hero_barra_1'      => 'ESTUDIO DIGITAL',
		'hero_barra_2'      => 'Especialistas en sitios web B2B',
		'hero_barra_3'      => 'NODOPIXEL.CL',

		/* ---------- Inicio: intro ---------- */
		'intro_meta'        => '2027©',
		'intro_titulo'      => 'Diseñamos y desarrollamos sitios web que presentan tu empresa con claridad, explican tu propuesta y facilitan consultas.',
		'intro_texto'       => 'Nos especializamos en empresas B2B, las que venden a otras empresas. Partimos por entender la tuya y lo que necesitas comunicar. Creamos o renovamos tu web, ordenamos la información y definimos contigo las funciones que requiere.',
		'intro_link_texto'  => 'Conoce NodoPixel',
		'intro_link_url'    => '/nosotros/',
		'intro_link2_texto' => 'Cómo trabajamos',
		'intro_link2_url'   => '/proceso/',
		'foto_imagen'       => 'inicio-equipo.webp',

		/* ---------- Inicio: servicios ---------- */
		'serv_label'        => 'Nuestra forma de crear',
		'serv_btn_texto'    => 'Ver servicios',
		'serv_btn_url'      => '/servicios/',
		'serv_link_texto'   => 'Quiénes somos',
		'serv_link_url'     => '/nosotros/',

		/* ---------- Inicio: sectores ---------- */
		'sect_label'        => 'Sectores B2B',
		'sect_titulo'       => 'Sitios para empresas que venden a empresas.',

		/* ---------- Inicio: proceso ---------- */
		'proc_label'        => 'Proceso',
		'proc_titulo'       => 'Así damos forma a tu próximo sitio web.',
		'proc_link_texto'   => 'Ver el proceso completo',
		'proc_link_url'     => '/proceso/',

		/* ---------- Inicio: enfoque (texto que se rellena) ---------- */
		'enf_texto_1'       => 'Para tu',
		'enf_texto_2'       => 'empresa, cada página debe ayudar a entender lo que',
		'enf_texto_3'       => 'haces, mostrar lo que ofreces',
		'enf_texto_4'       => 'y facilitar cada nueva',
		'enf_texto_5'       => 'consulta.',
		'enf_img_1'         => 'enfoque-empresa.webp',
		'enf_img_2'         => 'enfoque-haces.webp',
		'enf_img_3'         => 'enfoque-ofreces.webp',
		'enf_img_4'         => 'enfoque-consulta.webp',

		/* ---------- Inicio: cierre (video) ---------- */
		'cierre_linea_1'    => 'Hablemos de tu web',
		'cierre_linea_2'    => 'y tus *planes.*',
		'cierre_texto'      => '',
		'cierre_btn_texto'  => 'Conversemos',
		'cierre_btn_url'    => '/contacto/',
		'cierre_video'      => 'cierre-conversemos.mp4',
		'cierre_poster'     => 'cierre-poster.webp',

		/* ---------- Nosotros ---------- */
		'nos_head_label'    => 'Nosotros',
		'nos_head_titulo_1' => 'Una idea que conecta',
		'nos_head_titulo_2' => 'diseño y *tecnología.*',
		'nos_head_bajada'   => "Primero la idea.\nDespués, le damos forma en píxeles.",
		'nos_idea_meta'     => 'La idea',
		'nos_idea_titulo'   => 'NodoPixel nace para ayudar a las empresas a presentar mejor lo que hacen.',
		'nos_idea_texto'    => 'Nos especializamos en B2B: empresas que venden a otras empresas. Unimos diseño y desarrollo para crear sitios con identidad, contenidos claros y una estructura pensada para mostrar productos, explicar servicios y facilitar nuevas consultas.',
		'nos_idea_link_texto' => 'Conoce cómo trabajamos',
		'nos_idea_link_url' => '/proceso/',
		'nos_foto'          => 'nosotros-estudio.webp',
		'nos_dir_label'     => 'Quién está detrás',
		'nos_dir_titulo'    => 'Un estudio pequeño, con trato directo.',
		'nos_dir_texto'     => 'Sin capas entre tu empresa y quienes construyen tu sitio.',
		'nos_dir_habitual'  => 'Lo habitual',
		'nos_dir_habitual_sub' => 'cada mensaje pasa por varias manos',
		'nos_dir_nodos'     => "Tu empresa\nEjecutivo de cuentas\nCoordinación\nDiseño\nDesarrollo\nTu sitio",
		'nos_dir_directo'   => 'Con NodoPixel',
		'nos_dir_directo_sub' => 'conversas con quienes hacen el trabajo',
		'nos_dir_inicio'    => 'Tu empresa',
		'nos_dir_fin'       => 'Tu sitio',
		'nos_adm_label'     => 'Después de publicar',
		'nos_adm_titulo'    => 'La experiencia continúa después de publicar.',
		'nos_adm_texto'     => 'La experiencia detrás de NodoPixel incluye tanto la creación de sitios como su gestión diaria. Sabemos lo que significa mantener un sitio vivo.',
		'nos_adm_tab_1'     => 'Actualizar contenidos',
		'nos_adm_tab_2'     => 'Sumar nuevas secciones',
		'nos_adm_tab_3'     => 'Preparar nuevas versiones',
		'nos_adm_tab_4'     => 'Mantener la información disponible',
		'nos_adm_img_portada'  => 'sector-industria.webp',
		'nos_adm_img_seccion_1' => 'sector-distribucion.webp',
		'nos_adm_img_seccion_2' => 'sector-servicios.webp',
		'nos_adm_img_seccion_3' => 'proceso-conversar.webp',
		'nos_adm_img_antes'    => 'sector-comercio.webp',
		'nos_adm_img_despues'  => 'sector-servicios.webp',
		'nos_adm_img_contacto' => 'nosotros-estudio.webp',
		'nos_adm_cierre'    => 'Por eso, pensamos cada proyecto considerando también a las personas que deberán administrarlo.',
		'nos_gap_label'     => 'Por qué existe NodoPixel',
		'nos_gap_lead'      => 'Muchas empresas hacen un gran trabajo, pero su sitio web no alcanza a mostrarlo.',
		'nos_gap_a'         => 'Lo que haces',
		'nos_gap_b'         => 'Lo que muestra tu web',
		'nos_gap_texto'     => 'NodoPixel busca acortar esa distancia: transformar su experiencia, sus capacidades y su propuesta en una presencia digital que las represente mejor.',
		'nos_cierre_linea_1' => 'Tu empresa tiene',
		'nos_cierre_linea_2' => 'mucho que *mostrar.*',
		'nos_cierre_texto'  => 'Conversemos sobre lo que haces y cómo darle forma en tu próximo sitio web.',
		'nos_cierre_btn_texto' => 'Conversemos',
		'nos_cierre_btn_url' => '/contacto/',

		/* ---------- Contacto ---------- */
		'con_label'         => 'Contacto',
		'con_titulo_1'      => 'Conversemos sobre',
		'con_titulo_2'      => 'tu próximo *sitio.*',
		'con_bajada'        => 'Cuéntanos qué hace tu empresa y qué necesitas. Te escribimos para conversar y preparar una propuesta a tu medida.',
		'con_directo'       => '¿Prefieres hablar directo?',

		/* ---------- Gracias ---------- */
		'gra_label'         => 'Mensaje enviado',
		'gra_titulo_1'      => 'Gracias por',
		'gra_titulo_2'      => '*escribirnos.*',
		'gra_texto'         => 'Recibimos tu mensaje. Lo revisamos y te respondemos pronto al correo que nos dejaste.',
		'gra_btn1_texto'    => 'Volver al inicio',
		'gra_btn1_url'      => '/',
		'gra_btn2_texto'    => 'Ver servicios',
		'gra_btn2_url'      => '/servicios/',
	);

	/* Servicios (4) */
	$serv = array(
		array( 'Concepto y dirección', "Cada proyecto comienza con\nuna idea clara: qué expresar,\na quién y con qué intención.", 'Intención, Contexto, Criterio', 'servicio-concepto.webp' ),
		array( 'Diseño con identidad', "Buscamos una expresión propia:\ncomposición, tipografía y color\nresponden a una misma idea.", 'Composición, Tipografía, Color', 'servicio-identidad.webp' ),
		array( 'Experiencias que fluyen', "Pensamos cómo se descubre,\nse recorre y se entiende todo,\npara que avanzar sea natural.", 'Recorridos, Interacción, Claridad', 'servicio-experiencias.webp' ),
		array( 'Cuidado en cada detalle', "Desde la tipografía hasta\nla respuesta de un botón:\ncuidamos cómo se siente todo.", 'Consistencia, Movimiento, Precisión', 'servicio-detalle.webp' ),
	);
	foreach ( $serv as $i => $s ) {
		$n = $i + 1;
		$d[ "serv_{$n}_titulo" ]      = $s[0];
		$d[ "serv_{$n}_descripcion" ] = $s[1];
		$d[ "serv_{$n}_etiquetas" ]   = $s[2];
		$d[ "serv_{$n}_imagen" ]      = $s[3];
	}

	/* Sectores (4) */
	$sect = array(
		array( 'Industria', 'Que la capacidad de tu planta se entienda antes de la primera reunión.', 'Capacidades, Fichas descargables', 'Renovación de sitios', 'sector-industria.webp' ),
		array( 'Distribución', 'Que cada consulta llegue con todo lo necesario para cotizar.', 'Fichas de producto, Cotización en línea', 'Sitios a medida', 'sector-distribucion.webp' ),
		array( 'Servicios', 'Una presencia digital a la altura del trabajo que entregas.', 'Identidad, Contenido claro', 'Sitios corporativos', 'sector-servicios.webp' ),
		array( 'Comercio', 'Tu tienda abierta todo el día, con pagos y despacho resueltos.', 'Tienda online, Pagos y despacho', 'Tiendas online', 'sector-comercio.webp' ),
	);
	foreach ( $sect as $i => $s ) {
		$n = $i + 1;
		$d[ "sect_{$n}_nombre" ]    = $s[0];
		$d[ "sect_{$n}_frase" ]     = $s[1];
		$d[ "sect_{$n}_etiquetas" ] = $s[2];
		$d[ "sect_{$n}_servicio" ]  = $s[3];
		$d[ "sect_{$n}_imagen" ]    = $s[4];
	}

	/* Proceso (5) */
	$proc = array(
		array( 'Conversar', 'Conocemos tu empresa, tus clientes y tus objetivos para dar dirección a tu proyecto web.', 'proceso-conversar.webp' ),
		array( 'Definir', 'Definimos contigo contenidos y funciones para que cada página tenga un propósito claro.', 'proceso-definir.webp' ),
		array( 'Diseñar', 'Diseñamos una web que refleje tu marca y ayude a tus visitantes a encontrar lo que buscan.', 'proceso-disenar.webp' ),
		array( 'Desarrollar', 'Desarrollamos las funciones acordadas y cuidamos la experiencia de uso en computador y celular.', 'proceso-desarrollar.webp' ),
		array( 'Publicar', 'Afinamos los detalles y coordinamos la publicación para poner tu nueva web en marcha.', 'proceso-publicar.webp' ),
	);
	foreach ( $proc as $i => $p ) {
		$n = $i + 1;
		$d[ "proc_{$n}_titulo" ] = $p[0];
		$d[ "proc_{$n}_texto" ]  = $p[1];
		$d[ "proc_{$n}_imagen" ] = $p[2];
	}

	/* ---------- Servicios (página) ---------- */
	$d += array(
		'ser_label'          => 'Servicios',
		'ser_titulo_1'       => 'Sitios que presentan',
		'ser_titulo_2'       => 'tu empresa | con *claridad.*',
		'ser_bajada'         => 'Creamos, renovamos y hacemos crecer el sitio web de empresas B2B. Elige por dónde empezar.',
		'ser_offer_label'    => 'Qué hacemos',
		'ser_offer_intro'    => 'Tres formas de trabajar con empresas B2B, según el punto en que está tu web hoy.',
		'ser_k1'             => 'Qué incluye',
		'ser_k2'             => 'Ideal si',
		'ser_forma_btn_texto' => 'Ver el proceso',
		'ser_forma_btn_url'  => '/proceso/',
		'ser_forma_link_texto' => 'Quiénes somos',
		'ser_forma_link_url' => '/nosotros/',
		'ser_base_label'     => 'En todos los sitios',
		'ser_base_titulo'    => 'Lo que no se ve, también se *diseña.*',
		'ser_cierre_linea_1' => '¿Cuál es el punto',
		'ser_cierre_linea_2' => 'de partida | de tu *web?*',
		'ser_cierre_texto'   => 'Cuéntanos dónde está hoy tu sitio y te proponemos el camino.',
		'ser_cierre_btn_texto' => 'Conversemos',
		'ser_cierre_btn_url' => '/contacto/',
	);
	$ofertas = array(
		array( 'Sitios corporativos', 'Para presentar tu empresa y recibir consultas.', 'Presentamos tu empresa con un diseño claro que facilite el primer contacto: qué haces, para quién y por qué elegirte.', "Estructura y contenidos ordenados contigo\nDiseño propio, sin plantillas\nFormulario de contacto que llega a tu correo\nAdministrador para editar sin depender de nadie", 'Tu empresa aún no tiene sitio, o el que tiene no refleja lo que hoy haces.', 'sector-servicios.webp' ),
		array( 'Renovación de sitios', 'Para el sitio que quedó atrás.', 'Revisamos tu sitio actual y renovamos su diseño para que responda a lo que hoy necesitas, sin perder lo que ya funciona.', "Revisión de lo que hoy tienes y lo que falta\nNuevo diseño y contenidos actualizados\nCuidado de las direcciones que ya conoce Google\nTraspaso ordenado al nuevo sitio", 'Tu sitio quedó atrás, es difícil de actualizar o no se ve bien en el celular.', 'servicio-renovacion.webp' ),
		array( 'Tiendas online', 'Para vender y recibir pedidos por la web.', 'Creamos tu tienda online para mostrar tus productos y recibir pedidos por la web, con pagos y despacho resueltos.', "Productos con fotos, precios y variantes\nPagos en línea con medios chilenos\nOpciones de despacho y retiro\nAvisos de cada pedido a tu correo", 'Quieres vender por internet o dejar de tomar pedidos solo por WhatsApp.', 'sector-comercio.webp' ),
	);
	foreach ( $ofertas as $i => $o ) {
		$n = $i + 1;
		$d[ "ser_{$n}_nombre" ]  = $o[0];
		$d[ "ser_{$n}_corto" ]   = $o[1];
		$d[ "ser_{$n}_lead" ]    = $o[2];
		$d[ "ser_{$n}_incluye" ] = $o[3];
		$d[ "ser_{$n}_ideal" ]   = $o[4];
		$d[ "ser_{$n}_imagen" ]  = $o[5];
	}
	$base = array(
		array( 'Administrable', 'Editas textos, fotos y secciones desde un panel simple, sin tocar código.' ),
		array( 'Computador y celular', 'Cada página se diseña y se revisa en las pantallas donde de verdad la ven.' ),
		array( 'Carga rápida', 'Imágenes optimizadas y código liviano para que nadie se vaya esperando.' ),
		array( 'Base para buscadores', 'Títulos, descripciones y textos alternativos ordenados desde el primer día.' ),
		array( 'Consultas que llegan', 'Formularios con protección contra spam y aviso directo a tu correo.' ),
		array( 'Trato directo', 'Hablas con quien diseña y desarrolla tu sitio, antes y después de publicar.' ),
	);
	foreach ( $base as $i => $b ) {
		$n = $i + 1;
		$d[ "ser_base_{$n}_titulo" ] = $b[0];
		$d[ "ser_base_{$n}_texto" ]  = $b[1];
	}

	/* ---------- Proceso (página) ---------- */
	$d += array(
		'pro_label'          => 'Proceso',
		'pro_titulo_1'       => 'Cinco pasos,',
		'pro_titulo_2'       => 'una misma | *conversación.*',
		'pro_bajada'         => 'Así damos forma a tu próximo sitio web, de la primera reunión a la publicación.',
		'pro_rail'           => 'Etapa',
		'pro_k1'             => 'Qué hacemos',
		'pro_k2'             => 'Qué necesitamos de ti',
		'pro_next_label'     => 'Y después',
		'pro_next_titulo'    => 'Publicar no es el final: tu sitio sigue *creciendo.*',
		'pro_next_texto'     => 'Actualizas contenidos, sumas secciones y preparas nuevas versiones con nosotros al lado.',
		'pro_next_link_texto' => 'Cómo te acompañamos',
		'pro_next_link_url'  => '/nosotros/#despues',
		'pro_cierre_linea_1' => 'El primer paso',
		'pro_cierre_linea_2' => 'es *conversar.*',
		'pro_cierre_texto'   => 'Cuéntanos de tu empresa y partimos por ahí.',
		'pro_cierre_btn_texto' => 'Conversemos',
		'pro_cierre_btn_url' => '/contacto/',
	);
	$pasos = array(
		array( "Escuchamos qué haces y a quién le vendes\nRevisamos tu sitio actual, si existe\nProponemos alcance, plazos y valor", "Una reunión de una hora\nEjemplos de sitios que te gusten" ),
		array( "Mapa de páginas y secciones\nOrden de los contenidos de cada página\nLista de funciones: formularios, tienda, idiomas", "Textos, fotos y logos que ya tengas\nTu visto bueno al mapa" ),
		array( "Propuesta visual de la portada\nDiseño del resto de las páginas\nVersión para computador y celular", "Comentarios sobre la propuesta\nAprobación antes de programar" ),
		array( "Programamos el diseño aprobado\nDejamos todo editable desde el administrador\nProbamos en distintos equipos y navegadores", "Revisar el sitio en un enlace de prueba\nTextos finales, si faltaba alguno" ),
		array( "Publicamos en tu dominio\nConectamos Google Search Console\nTe mostramos cómo editar tu sitio", "Acceso a tu dominio y hosting\nUna última revisión juntos" ),
	);
	foreach ( $pasos as $i => $pa ) {
		$n = $i + 1;
		$d[ "pro_{$n}_hacemos" ]     = $pa[0];
		$d[ "pro_{$n}_necesitamos" ] = $pa[1];
	}

	/* Rastro del hero (7) */
	for ( $n = 1; $n <= 7; $n++ ) {
		$d[ "hero_trail_{$n}" ] = sprintf( 'trail-%02d.webp', $n );
	}

	/* Nosotros: notas de la ruta directa (3) */
	$notas = array(
		array( 'Hablas con quienes hacen el trabajo', 'Sin intermediarios ni mensajes que pasan de mano en mano.' ),
		array( 'Diseño y desarrollo en un mismo lugar', 'La idea y la construcción no se separan: lo que se diseña es lo que se publica.' ),
		array( 'Un proceso que siempre sabes dónde va', 'Cada etapa tiene un objetivo claro y sabes qué viene después.' ),
	);
	foreach ( $notas as $i => $nt ) {
		$n = $i + 1;
		$d[ "nos_dir_nota_{$n}_titulo" ] = $nt[0];
		$d[ "nos_dir_nota_{$n}_texto" ]  = $nt[1];
	}

	return $d;
}

/** Título y descripción por plantilla (si la página no tiene los suyos en "SEO"). */
function np_seo_defaults() {
	return array(
		'inicio'    => array( 'NodoPixel · Diseño y desarrollo web B2B | Sitios corporativos y tiendas online', 'NodoPixel: diseñamos y renovamos sitios web para empresas B2B en Chile. Sitios corporativos, renovación de sitios y tiendas online.' ),
		'nosotros'  => array( 'Nosotros · Estudio de diseño web B2B | NodoPixel', 'NodoPixel une diseño y desarrollo para que las empresas B2B presenten mejor lo que hacen: sitios con identidad, contenidos claros y pensados para quien los administra.' ),
		'servicios' => array( 'Servicios · Sitios corporativos, renovación y tiendas online | NodoPixel', 'Sitios corporativos, renovación de sitios y tiendas online para empresas B2B: diseño propio, administrable y pensado para recibir consultas.' ),
		'proceso'   => array( 'Proceso · Tu sitio web en 5 pasos | NodoPixel', 'Cómo trabajamos tu sitio web en cinco pasos: conversar, definir, diseñar, desarrollar y publicar. Qué hacemos y qué necesitamos de ti en cada etapa.' ),
		'contacto'  => array( 'Contacto · Cotiza tu sitio web | NodoPixel', 'Cuéntanos de tu proyecto web: sitio corporativo, renovación o tienda online. Te enviamos una propuesta a tu medida.' ),
		'gracias'   => array( 'Gracias · Recibimos tu mensaje | NodoPixel', 'Recibimos tu mensaje. Te responderemos pronto.' ),
		'privacidad' => array( 'Política de privacidad | NodoPixel', 'Cómo NodoPixel recoge, usa y protege tus datos personales, incluido el uso de Cloudflare Turnstile en el formulario.' ),
		'cookies'   => array( 'Política de cookies | NodoPixel', 'Qué cookies y almacenamiento usa nodopixel.cl: solo lo necesario para funcionar y protegerse de bots.' ),
		'404'       => array( 'Error 404 · Página no encontrada | NodoPixel', 'La página que buscas no existe o cambió de dirección.' ),
	);
}
