<?php
/**
 * Footer: texto, menú, año, enlaces legales y el nombre gigante.
 */
defined( 'ABSPATH' ) || exit;

$np_correo = np_get( 'gen_correo' );
// **texto** → <strong>
$np_about = preg_replace( '/\*\*(.+?)\*\*/u', '<strong>$1</strong>', esc_html( np_get( 'gen_footer_texto' ) ) );
?>
	</main>

	<footer class="np-footer"<?php echo is_front_page() ? ' id="contacto"' : ''; ?>>
		<div class="np-footer__inner">

			<div class="np-footer__top">
				<p class="np-footer__about">
					<?php echo $np_about; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba ?>
					<?php if ( $np_correo ) : ?>
						Escríbenos a <a href="<?php echo esc_url( 'mailto:' . antispambot( $np_correo ) ); ?>"><?php echo esc_html( antispambot( $np_correo ) ); ?></a>.
					<?php else : ?>
						<a href="<?php echo esc_url( np_page_url( 'contacto' ) ); ?>">Escríbenos</a>.
					<?php endif; ?>
				</p>

				<nav class="np-footer__nav" aria-label="Secciones del sitio">
					<ul class="np-footer__social">
						<?php np_menu_items( 'footer' ); ?>
					</ul>
				</nav>

				<p class="np-footer__sign">
					<span class="np-footer__year">(<?php echo esc_html( np_year() ); ?>©)</span>
					<?php if ( np_get( 'gen_footer_firma' ) ) : ?>
						<span class="np-footer__credit"><?php np_e( 'gen_footer_firma' ); ?></span>
					<?php endif; ?>
				</p>
			</div>

			<div class="np-footer__bottom">
				<span><?php np_e( 'gen_footer_lema' ); ?></span>
				<span class="np-footer__legal"><?php np_legal_links(); ?></span>
				<span><?php echo esc_html( np_year() ); ?> © <?php bloginfo( 'name' ); ?>. Todos los derechos reservados.</span>
			</div>

			<div class="np-footer__brand" aria-hidden="true">
				<span class="np-footer__brand-inner"><b>Nodo</b>Pixel</span>
			</div>

		</div>
	</footer>

	</div><!-- /#smooth-content -->
	</div><!-- /#smooth-wrapper -->

<?php wp_footer(); ?>
</body>
</html>
