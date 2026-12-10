<?php
/**
 * Portada (Inicio).
 * Todos los textos e imágenes se editan en Páginas → Inicio (pestañas de ACF).
 */
defined( 'ABSPATH' ) || exit;

get_header();

$np_trail = array();
for ( $i = 1; $i <= 7; $i++ ) {
	$u = np_img_url( "hero_trail_{$i}", 'medium_large' );
	if ( $u ) {
		$np_trail[] = $u;
	}
}
$np_slots = array( 'industria', 'distribucion', 'servicios', 'comercio' ); // encuadre de cada tarjeta (CSS)
?>

	<!-- ================= HERO ================= -->
	<section class="np-hero" id="inicio" data-header="dark">

		<div class="np-hero__bg" aria-hidden="true">
			<span class="np-hero__glow np-hero__glow--a"></span>
			<span class="np-hero__glow np-hero__glow--b"></span>
			<span class="np-hero__glow np-hero__glow--c"></span>
			<span class="np-hero__grid"></span>
			<span class="np-hero__shine"></span>
			<span class="np-hero__grain"></span>
		</div>

		<div class="np-trail" aria-hidden="true" data-images="<?php echo esc_attr( implode( ',', $np_trail ) ); ?>"></div>

		<div class="np-hero__content">
			<h1 class="np-hero__title">
				<span class="np-line"><span class="np-line__inner"><?php np_e( 'hero_titulo_1' ); ?></span></span>
				<?php if ( np_get( 'hero_titulo_2' ) ) : ?>
					<span class="np-line"><span class="np-line__inner"><em>.</em><?php np_e( 'hero_titulo_2' ); ?></span></span>
				<?php endif; ?>
				<span class="np-sr"> — <?php np_e( 'hero_h1_sr' ); ?></span>
			</h1>
			<p class="np-hero__tagline">
				<span class="np-line"><span class="np-line__inner"><?php np_e( 'hero_bajada' ); ?> <span class="np-gradient-text"><?php np_e( 'hero_bajada_color' ); ?></span></span></span>
			</p>

			<div class="np-hero__cta">
				<a href="<?php echo esc_url( np_url( np_get( 'hero_btn1_url' ) ) ); ?>" class="np-btn-light">
					<span class="np-btn-solid__text"><span data-text="<?php echo esc_attr( np_get( 'hero_btn1_texto' ) ); ?>"><?php np_e( 'hero_btn1_texto' ); ?></span></span>
					<span class="np-dot" aria-hidden="true"></span>
				</a>
				<a href="<?php echo esc_url( np_url( np_get( 'hero_btn2_url' ) ) ); ?>" class="np-hero__link"><?php np_e( 'hero_btn2_texto' ); ?></a>
			</div>
		</div>

		<div class="np-hero__bottom">
			<span class="np-hero__location"><?php np_e( 'hero_barra_1' ); ?></span>
			<span class="np-hero__descriptor"><?php np_e( 'hero_barra_2' ); ?></span>
			<span class="np-hero__services"><?php np_e( 'hero_barra_3' ); ?></span>
		</div>

	</section>

	<!-- ================= INTRO ================= -->
	<section class="np-about" id="nosotros">
		<div class="np-about__inner">
			<span class="np-about__meta"><?php np_e( 'intro_meta' ); ?></span>
			<div class="np-about__body">
				<span class="np-dot np-dot--lg" aria-hidden="true"></span>
				<h2 class="np-about__title" data-words><?php np_e( 'intro_titulo' ); ?></h2>
				<span class="np-dot" aria-hidden="true"></span>
				<p class="np-about__text"><?php np_e( 'intro_texto' ); ?></p>
				<div class="np-about__links">
					<?php foreach ( array( 'intro_link', 'intro_link2' ) as $np_l ) : ?>
						<?php if ( np_get( $np_l . '_texto' ) ) : ?>
							<a href="<?php echo esc_url( np_url( np_get( $np_l . '_url' ) ) ); ?>" class="np-link-dot">
								<?php np_e( $np_l . '_texto' ); ?> <span class="np-dot" aria-hidden="true"></span>
							</a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- ================= FOTO GRANDE ================= -->
	<section class="np-showcase" aria-label="<?php echo esc_attr( get_post_meta( np_media_id( 'foto_imagen' ), '_wp_attachment_image_alt', true ) ); ?>" data-header="dark">
		<div class="np-showcase__media">
			<?php echo np_img( 'foto_imagen', 'full', array( 'loading' => 'lazy', 'sizes' => '100vw' ) ); // phpcs:ignore ?>
		</div>
	</section>

	<!-- ================= SERVICIOS (nuestra forma de crear) ================= -->
	<?php
	np_part( 'forma-de-crear', array(
		'btn'  => array( np_get( 'serv_btn_texto' ), np_get( 'serv_btn_url' ) ),
		'link' => array( np_get( 'serv_link_texto' ), np_get( 'serv_link_url' ) ),
		'id'   => 'servicios',
	) );
	?>

	<!-- ================= SECTORES (tarjetas apiladas) ================= -->
	<section class="np-works" id="proyectos">
		<div class="np-works__head">
			<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'sect_label' ); ?></p>
			<h2 class="np-works__title"><?php np_e( 'sect_titulo' ); ?></h2>
		</div>

		<div class="np-works__list">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<article class="np-work np-work--<?php echo esc_attr( $np_slots[ $i - 1 ] ); ?>">
					<div class="np-work__card" role="group" aria-label="<?php echo esc_attr( np_get( "sect_{$i}_nombre" ) . ': ' . np_get( "sect_{$i}_frase" ) ); ?>">
						<div class="np-work__media">
							<?php echo np_img( "sect_{$i}_imagen", 'full', array( 'loading' => 'lazy', 'sizes' => '100vw' ) ); // phpcs:ignore ?>
						</div>
						<div class="np-work__tags">
							<?php foreach ( np_list( np_get( "sect_{$i}_etiquetas" ) ) as $tag ) : ?>
								<span><?php echo esc_html( $tag ); ?></span>
							<?php endforeach; ?>
						</div>
						<span class="np-work__year"><?php np_e( "sect_{$i}_servicio" ); ?></span>
						<div class="np-work__foot">
							<h3 class="np-work__title"><?php np_e( "sect_{$i}_nombre" ); ?></h3>
							<p class="np-work__desc"><?php np_e( "sect_{$i}_frase" ); ?></p>
						</div>
					</div>
				</article>
			<?php endfor; ?>
		</div>
	</section>

	<!-- ================= PROCESO ================= -->
	<section class="np-process" id="proceso">
		<div class="np-process__head">
			<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'proc_label' ); ?></p>
			<h2 class="np-process__title"><?php np_e( 'proc_titulo' ); ?></h2>
			<?php if ( np_get( 'proc_link_texto' ) ) : ?>
				<a href="<?php echo esc_url( np_url( np_get( 'proc_link_url' ) ) ); ?>" class="np-link-dot np-process__more">
					<?php np_e( 'proc_link_texto' ); ?> <span class="np-dot" aria-hidden="true"></span>
				</a>
			<?php endif; ?>
		</div>

		<div class="np-pstrip" role="tablist" aria-label="Etapas del proceso">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<button class="np-ppanel<?php echo 1 === $i ? ' is-active' : ''; ?>" type="button" data-index="<?php echo $i - 1; ?>" aria-label="<?php echo esc_attr( sprintf( 'Paso %02d: %s', $i, np_get( "proc_{$i}_titulo" ) ) ); ?>">
					<?php echo np_img( "proc_{$i}_imagen", 'large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 767px) 100vw, 50vw' ) ); // phpcs:ignore ?>
					<span class="np-ppanel__n"><?php printf( '%02d', $i ); ?></span>
					<span class="np-ppanel__bar"><i></i></span>
				</button>
			<?php endfor; ?>
		</div>

		<div class="np-pcaps" aria-live="polite">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<div class="np-pcap<?php echo 1 === $i ? ' is-active' : ''; ?>" data-index="<?php echo $i - 1; ?>">
					<span class="np-pcap__n"><span class="np-ln"><span><?php printf( '%02d / 05', $i ); ?></span></span></span>
					<h3 class="np-pcap__t"><span class="np-ln"><span><?php np_e( "proc_{$i}_titulo" ); ?></span></span></h3>
					<p class="np-pcap__d"><span class="np-ln"><span><?php np_e( "proc_{$i}_texto" ); ?></span></span></p>
				</div>
			<?php endfor; ?>
		</div>
	</section>

	<!-- ================= ENFOQUE: texto que se rellena + imágenes en línea ================= -->
	<section class="np-statement" aria-label="Nuestro enfoque">
		<h2 class="np-statement__title" data-inline-images>
			<?php
			for ( $i = 1; $i <= 5; $i++ ) {
				echo esc_html( np_get( "enf_texto_{$i}" ) ) . "\n";
				if ( $i <= 4 ) {
					$src = np_img_url( "enf_img_{$i}", 'medium_large' );
					if ( $src ) {
						printf( '<span class="np-inimg" data-src="%s"></span>' . "\n", esc_url( $src ) );
					}
				}
			}
			?>
		</h2>
	</section>

	<?php np_part( 'outro', array( 'p' => 'cierre' ) ); ?>

<?php
get_footer();
