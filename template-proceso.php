<?php
/**
 * Template Name: Proceso
 *
 * Cabecera clara con el recorrido de los 5 pasos, cada paso en detalle (riel fijo con la
 * etapa activa), "y después" con enlace a Nosotros y cierre con video.
 * Nombre, texto y foto de cada paso se editan en la portada (pestaña Proceso);
 * el detalle (qué hacemos / qué necesitamos de ti), en Páginas → Proceso.
 */
defined( 'ABSPATH' ) || exit;

get_header();

$np_front  = np_front_id();
$np_anchor = fn( $i ) => 'paso-' . ( sanitize_title( np_get( "proc_{$i}_titulo", $np_front ) ) ?: $i );
?>

	<!-- ================= CABECERA CLARA: el recorrido de los 5 pasos ================= -->
	<section class="np-phead">
		<div class="np-phead__bg" aria-hidden="true"><span class="np-phead__grid"></span></div>
		<div class="np-phead__inner">
			<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'pro_label' ); ?></p>
			<h1 class="np-phead__title">
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'pro_titulo_1' ) ); // phpcs:ignore ?></span></span>
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'pro_titulo_2' ) ); // phpcs:ignore ?></span></span>
			</h1>
			<p class="np-phead__text"><?php np_e( 'pro_bajada' ); ?></p>
			<ol class="np-phead__path" aria-label="<?php echo esc_attr( np_get( 'pro_label' ) ); ?>">
				<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
					<li style="--i:<?php echo (int) ( $i - 1 ); ?>"><a href="#<?php echo esc_attr( $np_anchor( $i ) ); ?>"><span class="np-phead__node" aria-hidden="true"></span><span class="np-phead__n"><?php printf( '%02d', $i ); ?></span><span class="np-phead__name"><?php np_e( "proc_{$i}_titulo", $np_front ); ?></span></a></li>
				<?php endfor; ?>
			</ol>
		</div>
	</section>

	<!-- ================= 1 · LOS CINCO PASOS ================= -->
	<section class="np-steps" aria-label="<?php echo esc_attr( np_get( 'pro_label' ) ); ?>">
		<div class="np-steps__inner">

			<aside class="np-steps__rail" aria-hidden="true">
				<p class="np-label"><span class="np-dot"></span> <?php np_e( 'pro_rail' ); ?></p>
				<div class="np-steps__count"><span class="np-steps__cur">01</span><span class="np-steps__tot">/ 05</span></div>
				<ol class="np-steps__map">
					<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
						<li<?php echo 1 === $i ? ' class="is-on"' : ''; ?>><?php np_e( "proc_{$i}_titulo", $np_front ); ?></li>
					<?php endfor; ?>
				</ol>
			</aside>

			<ol class="np-steps__list">
				<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
					<li class="np-step" data-step="<?php echo (int) ( $i - 1 ); ?>" id="<?php echo esc_attr( $np_anchor( $i ) ); ?>">
						<figure class="np-step__media"><?php echo np_img( "proc_{$i}_imagen", 'large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 767px) 100vw, 30vw' ), $np_front ); // phpcs:ignore ?></figure>
						<div class="np-step__body">
							<span class="np-step__n"><?php printf( '%02d', $i ); ?></span>
							<h2 class="np-step__title"><?php np_e( "proc_{$i}_titulo", $np_front ); ?></h2>
							<p class="np-step__lead"><?php np_e( "proc_{$i}_texto", $np_front ); ?></p>
							<div class="np-step__cols">
								<?php foreach ( array( 'hacemos' => 'pro_k1', 'necesitamos' => 'pro_k2' ) as $np_k => $np_lbl ) : ?>
									<div>
										<p class="np-step__k"><?php np_e( $np_lbl ); ?></p>
										<ul class="np-step__list">
											<?php foreach ( np_lines( np_get( "pro_{$i}_{$np_k}" ) ) as $line ) : ?>
												<li><?php echo esc_html( $line ); ?></li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</li>
				<?php endfor; ?>
			</ol>
		</div>
	</section>

	<!-- ================= 2 · Y DESPUÉS (enlace a Nosotros) ================= -->
	<section class="np-next" aria-label="<?php echo esc_attr( np_get( 'pro_next_label' ) ); ?>" data-header="dark">
		<div class="np-next__inner">
			<span class="np-next__n" aria-hidden="true">06</span>
			<div class="np-next__body">
				<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'pro_next_label' ); ?></p>
				<h2 class="np-next__title"><?php echo np_em( np_get( 'pro_next_titulo' ) ); // phpcs:ignore ?></h2>
				<p class="np-next__text"><?php np_e( 'pro_next_texto' ); ?></p>
				<?php if ( np_get( 'pro_next_link_texto' ) ) : ?>
					<a href="<?php echo esc_url( np_url( np_get( 'pro_next_link_url' ) ) ); ?>" class="np-link-dot">
						<?php np_e( 'pro_next_link_texto' ); ?> <span class="np-dot" aria-hidden="true"></span>
					</a>
				<?php endif; ?>
			</div>
			<span class="np-next__px" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span>
		</div>
	</section>

	<?php np_part( 'outro', array( 'p' => 'pro_cierre' ) ); ?>

<?php
get_footer();
