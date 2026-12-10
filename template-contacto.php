<?php
/**
 * Template Name: Contacto
 * Una sola columna, sin distracciones: título, una frase y el formulario (Contact Form 7).
 */
defined( 'ABSPATH' ) || exit;

get_header();

$np_correo = np_get( 'gen_correo' );
$np_wsp    = preg_replace( '/\D+/', '', (string) np_get( 'gen_whatsapp' ) );
?>

	<section class="np-contact np-contact--solo" id="formulario" aria-labelledby="np-contact-title">
		<div class="np-contact__bg" aria-hidden="true">
			<span class="np-contact__grid"></span>
			<span class="np-contact__px" style="--x:86%;--y:18%;--s:14px;--c:var(--np-amber);--d:6s"></span>
			<span class="np-contact__px" style="--x:92%;--y:26%;--s:8px;--c:var(--np-coral);--d:5s"></span>
			<span class="np-contact__px" style="--x:88%;--y:34%;--s:20px;--c:var(--np-magenta);--d:7s"></span>
			<span class="np-contact__px" style="--x:95%;--y:20%;--s:6px;--c:var(--np-violet);--d:4.5s"></span>
			<span class="np-contact__px" style="--x:93%;--y:38%;--s:10px;--c:var(--np-violet);--d:6.5s"></span>
			<span class="np-contact__px" style="--x:89%;--y:46%;--s:6px;--c:var(--np-magenta);--d:5.5s"></span>
		</div>

		<div class="np-contact__solo">
			<p class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'con_label' ); ?></p>
			<h1 class="np-contact__title" id="np-contact-title">
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'con_titulo_1' ) ); // phpcs:ignore ?></span></span>
				<span class="np-line"><span class="np-line__inner"><?php echo np_em( np_get( 'con_titulo_2' ) ); // phpcs:ignore ?></span></span>
			</h1>
			<p class="np-contact__lead"><?php np_e( 'con_bajada' ); ?></p>

			<?php np_contact_form(); ?>

			<?php
			$np_tel   = trim( (string) np_get( 'gen_telefono' ) );
			$np_canal = array();
			if ( $np_tel ) {
				$np_canal[] = '<a href="' . esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $np_tel ) ) . '">' . esc_html( $np_tel ) . '</a>';
			}
			if ( $np_correo ) {
				$np_canal[] = '<a href="' . esc_url( 'mailto:' . antispambot( $np_correo ) ) . '">' . esc_html( antispambot( $np_correo ) ) . '</a>';
			}
			if ( $np_wsp ) {
				$np_canal[] = '<a href="' . esc_url( 'https://wa.me/' . $np_wsp ) . '" target="_blank" rel="noopener">WhatsApp</a>';
			}
			?>
			<?php if ( $np_canal ) : ?>
				<p class="np-contact__alt"><?php np_e( 'con_directo' ); ?> <?php echo implode( ' · ', $np_canal ); // phpcs:ignore -- escapado arriba ?></p>
			<?php endif; ?>
		</div>
	</section>

<?php
get_footer();
