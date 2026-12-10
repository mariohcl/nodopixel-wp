<?php
/**
 * Cierre con video que crece + llamado a conversar (Inicio y Nosotros).
 * $args['p'] = prefijo de los campos de texto ('cierre' en Inicio, 'nos_cierre' en Nosotros).
 * El video y su imagen de espera se editan en la portada (Cierre).
 */
defined( 'ABSPATH' ) || exit;

$p      = $args['p'] ?? 'cierre';
$front  = np_front_id();
$video  = np_media_id( 'cierre_video', $front );
$poster = np_img_url( 'cierre_poster', 'full', $front );
$texto  = np_get( $p . '_texto' );
?>
<section class="np-outro" aria-label="<?php echo esc_attr( np_get( $p . '_btn_texto' ) ); ?>" data-header="dark">
	<div class="np-outro__stage">
		<div class="np-outro__card">
			<?php if ( $video ) : ?>
				<video class="np-outro__video" muted loop playsinline preload="none"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?> aria-hidden="true" tabindex="-1">
					<source src="<?php echo esc_url( wp_get_attachment_url( $video ) ); ?>" type="<?php echo esc_attr( get_post_mime_type( $video ) ?: 'video/mp4' ); ?>">
				</video>
			<?php elseif ( $poster ) : ?>
				<img class="np-outro__video" src="<?php echo esc_url( $poster ); ?>" alt="" aria-hidden="true">
			<?php endif; ?>
			<span class="np-outro__shade" aria-hidden="true"></span>

			<div class="np-outro__cta">
				<h2 class="np-outro__title">
					<span class="np-ln"><span><?php echo np_em( np_get( $p . '_linea_1' ) ); // phpcs:ignore ?></span></span>
					<span class="np-ln"><span><?php echo np_em( np_get( $p . '_linea_2' ) ); // phpcs:ignore ?></span></span>
				</h2>
				<?php if ( $texto ) : ?>
					<p class="np-outro__text"><?php echo esc_html( $texto ); ?></p>
				<?php endif; ?>
				<a href="<?php echo esc_url( np_url( np_get( $p . '_btn_url' ) ) ); ?>" class="np-btn-light">
					<span class="np-btn-solid__text"><span data-text="<?php echo esc_attr( np_get( $p . '_btn_texto' ) ); ?>"><?php np_e( $p . '_btn_texto' ); ?></span></span>
					<span class="np-dot" aria-hidden="true"></span>
				</a>
			</div>
		</div>
	</div>
</section>
