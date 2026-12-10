<?php
/**
 * Template Name: Nosotros
 * Textos e imágenes en Páginas → Nosotros (pestañas de ACF).
 */
defined( 'ABSPATH' ) || exit;

get_header();

$np_nodes = np_lines( np_get( 'nos_dir_nodos' ) );
/** Imagen decorativa del panel de ejemplo (alt vacío: el contenido lo explica el texto oculto). */
$np_scr = function ( $key, $class = '' ) {
	echo np_img( $key, 'large', array( 'class' => $class, 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 1024px) 100vw, 50vw' ) ); // phpcs:ignore
};
$np_site_nav = '<div class="np-site__nav%s"><span class="np-site__brand"><i></i>Tu empresa</span><span class="np-site__menu">Empresa<span>Servicios</span>%s<span>Contacto</span></span></div>';
?>

	<!-- ================= CABECERA ================= -->
	<section class="np-page-head" data-header="dark">
		<div class="np-hero__bg" aria-hidden="true">
			<span class="np-hero__glow np-hero__glow--a"></span>
			<span class="np-hero__glow np-hero__glow--b"></span>
			<span class="np-hero__glow np-hero__glow--c"></span>
			<span class="np-hero__grid"></span>
			<span class="np-hero__shine"></span>
			<span class="np-hero__grain"></span>
		</div>
		<canvas class="np-pixfield" aria-hidden="true"></canvas>
		<div class="np-page-head__content">
			<p class="np-label np-page-head__label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'nos_head_label' ); ?></p>
			<h1 class="np-page-head__title">
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'nos_head_titulo_1' ) ); // phpcs:ignore ?></span></span>
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'nos_head_titulo_2' ) ); // phpcs:ignore ?></span></span>
			</h1>
			<p class="np-page-head__text">
				<?php foreach ( np_lines( np_get( 'nos_head_bajada' ) ) as $line ) : ?>
					<span class="np-line"><span class="np-line__inner"><?php echo esc_html( $line ); ?></span></span>
				<?php endforeach; ?>
			</p>
		</div>
	</section>

	<!-- ================= LA IDEA ================= -->
	<section class="np-about" aria-label="<?php echo esc_attr( np_get( 'nos_idea_meta' ) ); ?>">
		<div class="np-about__inner">
			<span class="np-about__meta"><?php np_e( 'nos_idea_meta' ); ?></span>
			<div class="np-about__body">
				<span class="np-dot np-dot--lg" aria-hidden="true"></span>
				<h2 class="np-about__title" data-words><?php np_e( 'nos_idea_titulo' ); ?></h2>
				<span class="np-dot" aria-hidden="true"></span>
				<p class="np-about__text"><?php np_e( 'nos_idea_texto' ); ?></p>
				<a href="<?php echo esc_url( np_url( np_get( 'nos_idea_link_url' ) ) ); ?>" class="np-link-dot">
					<?php np_e( 'nos_idea_link_texto' ); ?> <span class="np-dot" aria-hidden="true"></span>
				</a>
			</div>
		</div>
	</section>

	<!-- ================= FOTO GRANDE ================= -->
	<section class="np-showcase" aria-label="<?php echo esc_attr( get_post_meta( np_media_id( 'nos_foto' ), '_wp_attachment_image_alt', true ) ); ?>" data-header="dark">
		<div class="np-showcase__media">
			<?php echo np_img( 'nos_foto', 'full', array( 'loading' => 'lazy', 'sizes' => '100vw' ) ); // phpcs:ignore ?>
		</div>
	</section>

	<!-- ================= QUIÉN ESTÁ DETRÁS: camino habitual vs. trato directo ================= -->
	<section class="np-direct" aria-label="<?php echo esc_attr( np_get( 'nos_dir_label' ) ); ?>" data-header="dark">
		<div class="np-direct__inner">
			<div class="np-direct__head">
				<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'nos_dir_label' ); ?></p>
				<h2 class="np-direct__title"><?php np_e( 'nos_dir_titulo' ); ?></h2>
				<p class="np-direct__text"><?php np_e( 'nos_dir_texto' ); ?></p>
			</div>

			<div class="np-direct__map" data-direct>
				<div class="np-route np-route--long">
					<p class="np-route__label"><?php np_e( 'nos_dir_habitual' ); ?> <span>· <?php np_e( 'nos_dir_habitual_sub' ); ?></span></p>
					<ol class="np-route__path">
						<?php foreach ( $np_nodes as $k => $node ) : ?>
							<?php if ( $k ) : ?><li class="np-link" aria-hidden="true"></li><?php endif; ?>
							<li class="np-node"><?php echo esc_html( $node ); ?></li>
						<?php endforeach; ?>
					</ol>
				</div>

				<div class="np-route np-route--direct">
					<p class="np-route__label"><?php np_e( 'nos_dir_directo' ); ?> <span>· <?php np_e( 'nos_dir_directo_sub' ); ?></span></p>
					<ol class="np-route__path">
						<li class="np-node"><?php np_e( 'nos_dir_inicio' ); ?></li>
						<li class="np-link" aria-hidden="true"></li>
						<li class="np-node np-node--logo"><img src="<?php echo esc_url( np_asset( 'img/logotipo-nodopixel-light.svg' ) ); ?>" alt="NodoPixel: diseño y desarrollo" width="380" height="121" loading="lazy"></li>
						<li class="np-link" aria-hidden="true"></li>
						<li class="np-node"><?php np_e( 'nos_dir_fin' ); ?></li>
					</ol>
					<ul class="np-route__notes">
						<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
							<li><h3><?php np_e( "nos_dir_nota_{$i}_titulo" ); ?></h3><p><?php np_e( "nos_dir_nota_{$i}_texto" ); ?></p></li>
						<?php endfor; ?>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- ================= DESPUÉS DE PUBLICAR: pestañas + navegador de ejemplo ================= -->
	<section class="np-admin" id="despues" aria-label="<?php echo esc_attr( np_get( 'nos_adm_titulo' ) ); ?>" data-admin>
		<div class="np-admin__inner">
			<div class="np-admin__head">
				<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'nos_adm_label' ); ?></p>
				<h2 class="np-admin__title"><?php np_e( 'nos_adm_titulo' ); ?></h2>
				<p class="np-admin__text"><?php np_e( 'nos_adm_texto' ); ?></p>
			</div>

			<div class="np-admin__body">
				<div class="np-admin__tabs" role="tablist" aria-label="<?php echo esc_attr( np_get( 'nos_adm_label' ) ); ?>">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<button class="np-admin__tab<?php echo 1 === $i ? ' is-active' : ''; ?>" type="button" role="tab" id="np-tab-<?php echo $i; ?>" aria-controls="np-scr-<?php echo $i; ?>" aria-selected="<?php echo 1 === $i ? 'true' : 'false'; ?>"<?php echo 1 === $i ? '' : ' tabindex="-1"'; ?>>
							<span class="np-admin__n"><?php printf( '%02d', $i ); ?></span><span class="np-admin__t"><?php np_e( "nos_adm_tab_{$i}" ); ?></span><span class="np-admin__bar" aria-hidden="true"><i></i></span>
						</button>
					<?php endfor; ?>
				</div>

				<div class="np-admin__window">
					<div class="np-admin__chrome" aria-hidden="true">
						<span class="np-admin__px"><i></i><i></i><i></i></span>
						<span class="np-admin__url">tuempresa.cl</span>
					</div>

					<div class="np-admin__screens">

						<div class="np-scr np-scr--content is-active" role="tabpanel" id="np-scr-1" aria-labelledby="np-tab-1">
							<div class="np-site np-site--hero" aria-hidden="true">
								<?php $np_scr( 'nos_adm_img_portada', 'np-site__bg' ); ?>
								<?php printf( $np_site_nav, '', '<span>Novedades</span>' ); // phpcs:ignore ?>
								<div class="np-site__copy">
									<span class="np-site__kicker">Desde 1998</span>
									<span class="np-edit"><span class="np-edit__tag">Editando</span><span class="np-type">Soluciones a la medida de tu industria</span></span>
									<span class="np-site__btn">Conócenos</span>
								</div>
								<span class="np-toast"><span class="np-dot"></span> Cambios publicados</span>
							</div>
							<p class="np-sr">Ejemplo: cambiar el título de la página de inicio y publicar el cambio.</p>
						</div>

						<div class="np-scr np-scr--section" role="tabpanel" id="np-scr-2" aria-labelledby="np-tab-2" hidden>
							<div class="np-site np-site--light np-site--grow" aria-hidden="true">
								<?php printf( $np_site_nav, ' np-site__nav--dark', '<span class="np-site__new">Proyectos</span>' ); // phpcs:ignore ?>
								<div class="np-grow__hero"><?php $np_scr( 'nos_adm_img_portada' ); ?><span>Soluciones a la medida de tu industria</span></div>
								<div class="np-grow__sec">
									<span class="np-grow__head"><span class="np-site__h">Proyectos</span><b class="np-news__tag">Nueva sección</b></span>
									<span class="np-grow__cards">
										<?php $np_scr( 'nos_adm_img_seccion_1' ); ?>
										<?php $np_scr( 'nos_adm_img_seccion_2' ); ?>
										<?php $np_scr( 'nos_adm_img_seccion_3' ); ?>
									</span>
								</div>
							</div>
							<p class="np-sr">Ejemplo: sumar una sección nueva al sitio y al menú a medida que la empresa crece.</p>
						</div>

						<div class="np-scr np-scr--version" role="tabpanel" id="np-scr-3" aria-labelledby="np-tab-3" hidden>
							<div class="np-site np-site--hero np-site--old" aria-hidden="true">
								<?php $np_scr( 'nos_adm_img_antes', 'np-site__bg' ); ?>
								<?php printf( $np_site_nav, '', '<span>Novedades</span>' ); // phpcs:ignore ?>
								<div class="np-site__copy np-site__copy--center">
									<span class="np-site__title">Bienvenidos a nuestro sitio web</span>
								</div>
								<span class="np-ver-tag">Versión actual</span>
							</div>
							<div class="np-site np-site--hero np-site--new" aria-hidden="true">
								<?php $np_scr( 'nos_adm_img_despues', 'np-site__bg' ); ?>
								<?php printf( $np_site_nav, '', '<span>Novedades</span>' ); // phpcs:ignore ?>
								<div class="np-site__copy">
									<span class="np-site__kicker">Nueva versión</span>
									<span class="np-site__title">Una presencia a la altura de tu trabajo</span>
									<span class="np-site__btn">Ver servicios</span>
								</div>
								<span class="np-ver-tag np-ver-tag--new">Nueva versión · vista previa</span>
							</div>
							<span class="np-wipe" aria-hidden="true"></span>
							<p class="np-sr">Ejemplo: preparar una nueva versión del sitio y revisarla antes de publicarla.</p>
						</div>

						<div class="np-scr np-scr--info" role="tabpanel" id="np-scr-4" aria-labelledby="np-tab-4" hidden>
							<div class="np-site np-site--light np-site--split" aria-hidden="true">
								<?php $np_scr( 'nos_adm_img_contacto', 'np-site__side' ); ?>
								<div class="np-info">
									<span class="np-site__h">Contacto</span>
									<span class="np-info__row np-info__row--upd"><small>Horario</small><span class="np-info__val"><s>Lun a vie · 9:00 a 17:00</s><b>Lun a sáb · 9:00 a 18:00</b></span><i class="np-info__ok">Actualizado</i></span>
									<span class="np-info__row"><small>Teléfono</small><span class="np-info__val"><b>+56 2 2345 6789</b></span><i class="np-info__ok">Al día</i></span>
									<span class="np-info__row"><small>Dirección</small><span class="np-info__val"><b>Av. Ejemplo 1234, Santiago</b></span><i class="np-info__ok">Al día</i></span>
								</div>
							</div>
							<p class="np-sr">Ejemplo: actualizar el horario y revisar que los datos de contacto estén al día.</p>
						</div>

					</div>
				</div>
			</div>

			<p class="np-admin__close">
				<span class="np-dot" aria-hidden="true"></span>
				<?php np_e( 'nos_adm_cierre' ); ?>
			</p>
		</div>
	</section>

	<!-- ================= POR QUÉ EXISTE: la distancia se acorta ================= -->
	<section class="np-gap" aria-label="<?php echo esc_attr( np_get( 'nos_gap_label' ) ); ?>">
		<div class="np-gap__stage">
			<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'nos_gap_label' ); ?></p>
			<p class="np-gap__lead"><?php np_e( 'nos_gap_lead' ); ?></p>
			<span class="np-gap__glow" aria-hidden="true"></span>
			<div class="np-gap__track" aria-hidden="true">
				<span class="np-gap__burst"></span>
				<span class="np-gap__word np-gap__word--a"><?php np_e( 'nos_gap_a' ); ?></span>
				<span class="np-gap__line"><span class="np-gap__dist">la distancia</span><i></i><img class="np-gap__logo" src="<?php echo esc_url( np_asset( 'img/isologo-nodopixel.svg' ) ); ?>" alt="" width="140" height="121" loading="lazy"></span>
				<span class="np-gap__word np-gap__word--b"><?php np_e( 'nos_gap_b' ); ?></span>
			</div>
			<p class="np-gap__text"><?php np_e( 'nos_gap_texto' ); ?></p>
		</div>
	</section>

	<?php np_part( 'outro', array( 'p' => 'nos_cierre' ) ); ?>

<?php
get_footer();
