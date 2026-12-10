<?php
/**
 * Template Name: Gracias
 * Página a la que llega el formulario después de enviarse (noindex).
 */
defined( 'ABSPATH' ) || exit;

get_header();

$np_front  = np_front_id();
$np_video  = np_media_id( 'cierre_video', $np_front );
$np_poster = np_img_url( 'cierre_poster', 'full', $np_front );
?>

	<section class="np-thanks" data-header="dark">
		<?php if ( $np_video ) : ?>
			<video class="np-thanks__video" muted loop playsinline autoplay preload="metadata"<?php echo $np_poster ? ' poster="' . esc_url( $np_poster ) . '"' : ''; ?> aria-hidden="true" tabindex="-1">
				<source src="<?php echo esc_url( wp_get_attachment_url( $np_video ) ); ?>" type="<?php echo esc_attr( get_post_mime_type( $np_video ) ?: 'video/mp4' ); ?>">
			</video>
		<?php endif; ?>
		<span class="np-thanks__shade" aria-hidden="true"></span>

		<div class="np-thanks__content">
			<p class="np-label np-thanks__label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'gra_label' ); ?></p>
			<h1 class="np-thanks__title">
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'gra_titulo_1' ) ); // phpcs:ignore ?></span></span>
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'gra_titulo_2' ) ); // phpcs:ignore ?></span></span>
			</h1>
			<p class="np-thanks__text"><?php np_e( 'gra_texto' ); ?></p>
			<div class="np-thanks__cta">
				<a href="<?php echo esc_url( np_url( np_get( 'gra_btn1_url' ) ) ); ?>" class="np-btn-light">
					<span class="np-btn-solid__text"><span data-text="<?php echo esc_attr( np_get( 'gra_btn1_texto' ) ); ?>"><?php np_e( 'gra_btn1_texto' ); ?></span></span>
					<span class="np-dot" aria-hidden="true"></span>
				</a>
				<a href="<?php echo esc_url( np_url( np_get( 'gra_btn2_url' ) ) ); ?>" class="np-hero__link"><?php np_e( 'gra_btn2_texto' ); ?></a>
			</div>
		</div>
	</section>

<?php
get_footer();
