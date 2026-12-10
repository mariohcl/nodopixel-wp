<?php
/**
 * Template Name: Servicios
 *
 * Cabecera con los tres servicios como accesos, detalle de cada uno, "Nuestra forma de crear"
 * (los mismos 4 elementos de la portada), lo que va en todos los sitios y cierre con video.
 * Se edita en Páginas → Servicios.
 */
defined( 'ABSPATH' ) || exit;

get_header();

$np_anchor = fn( $i ) => sanitize_title( np_get( "ser_{$i}_nombre" ) ) ?: 'servicio-' . $i;
?>

	<!-- ================= CABECERA: índice de los tres servicios ================= -->
	<section class="np-shead" data-header="dark">
		<div class="np-shead__bg" aria-hidden="true">
			<span class="np-hero__glow np-hero__glow--a"></span>
			<span class="np-hero__glow np-hero__glow--c"></span>
			<span class="np-hero__grain"></span>
		</div>
		<div class="np-shead__inner">
			<div class="np-shead__top">
				<p class="np-label np-page-head__label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'ser_label' ); ?></p>
				<h1 class="np-shead__title">
					<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'ser_titulo_1' ) ); // phpcs:ignore ?></span></span>
					<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'ser_titulo_2' ) ); // phpcs:ignore ?></span></span>
				</h1>
				<p class="np-shead__text"><?php np_e( 'ser_bajada' ); ?></p>
			</div>
			<ol class="np-shead__list">
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
					<li><a class="np-shead__item" href="#<?php echo esc_attr( $np_anchor( $i ) ); ?>">
						<span class="np-shead__media" aria-hidden="true"><?php echo np_img( "ser_{$i}_imagen", 'large', array( 'alt' => '', 'loading' => 'eager', 'sizes' => '(max-width: 1024px) 100vw, 33vw' ) ); // phpcs:ignore ?></span>
						<span class="np-shead__n"><?php printf( '%02d', $i ); ?></span>
						<span class="np-shead__name"><?php np_e( "ser_{$i}_nombre" ); ?></span>
						<span class="np-shead__desc"><?php np_e( "ser_{$i}_corto" ); ?></span>
						<span class="np-shead__go" aria-hidden="true"><span class="np-dot"></span></span>
					</a></li>
				<?php endfor; ?>
			</ol>
		</div>
	</section>

	<!-- ================= 1 · LOS TRES SERVICIOS ================= -->
	<section class="np-offer" aria-label="<?php echo esc_attr( np_get( 'ser_offer_label' ) ); ?>">
		<div class="np-offer__head">
			<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'ser_offer_label' ); ?></p>
			<p class="np-offer__intro"><?php np_e( 'ser_offer_intro' ); ?></p>
		</div>

		<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
			<article class="np-offer__item<?php echo 2 === $i ? ' np-offer__item--flip' : ''; ?>" id="<?php echo esc_attr( $np_anchor( $i ) ); ?>">
				<figure class="np-offer__media">
					<?php echo np_img( "ser_{$i}_imagen", 'large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 1024px) 100vw, 50vw' ) ); // phpcs:ignore ?>
					<span class="np-offer__px" aria-hidden="true"><i></i><i></i><i></i></span>
				</figure>
				<div class="np-offer__body">
					<span class="np-offer__n"><?php printf( '%02d / 03', $i ); ?></span>
					<h2 class="np-offer__title"><?php np_e( "ser_{$i}_nombre" ); ?></h2>
					<p class="np-offer__lead"><?php np_e( "ser_{$i}_lead" ); ?></p>
					<div class="np-offer__cols">
						<div>
							<p class="np-offer__k"><?php np_e( 'ser_k1' ); ?></p>
							<ul class="np-offer__list">
								<?php foreach ( np_lines( np_get( "ser_{$i}_incluye" ) ) as $line ) : ?>
									<li><?php echo esc_html( $line ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div>
							<p class="np-offer__k"><?php np_e( 'ser_k2' ); ?></p>
							<p class="np-offer__fit"><?php np_e( "ser_{$i}_ideal" ); ?></p>
						</div>
					</div>
				</div>
			</article>
		<?php endfor; ?>
	</section>

	<!-- ================= 2 · NUESTRA FORMA DE CREAR (mismo bloque de la portada) ================= -->
	<?php
	np_part( 'forma-de-crear', array(
		'btn'  => array( np_get( 'ser_forma_btn_texto' ), np_get( 'ser_forma_btn_url' ) ),
		'link' => array( np_get( 'ser_forma_link_texto' ), np_get( 'ser_forma_link_url' ) ),
		'id'   => 'forma-de-crear',
	) );
	?>

	<!-- ================= 3 · EN TODOS LOS SITIOS ================= -->
	<section class="np-base" aria-label="<?php echo esc_attr( np_get( 'ser_base_label' ) ); ?>" data-header="dark">
		<div class="np-base__inner">
			<div class="np-base__head">
				<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'ser_base_label' ); ?></p>
				<h2 class="np-base__title"><?php echo np_em( np_get( 'ser_base_titulo' ) ); // phpcs:ignore ?></h2>
			</div>
			<ol class="np-base__list">
				<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
					<?php if ( np_get( "ser_base_{$i}_titulo" ) ) : ?>
						<li class="np-base__row"><span class="np-base__n"><?php printf( '%02d', $i ); ?></span><h3><?php np_e( "ser_base_{$i}_titulo" ); ?></h3><p><?php np_e( "ser_base_{$i}_texto" ); ?></p></li>
					<?php endif; ?>
				<?php endfor; ?>
			</ol>
		</div>
	</section>

	<?php np_part( 'outro', array( 'p' => 'ser_cierre' ) ); ?>

<?php
get_footer();
