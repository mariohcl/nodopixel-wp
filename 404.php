<?php
/**
 * Página no encontrada: el "404" en grande y un mini juego, "atrapa los píxeles"
 * (20 segundos, los grandes valen triple; el récord queda guardado en el navegador).
 */
defined( 'ABSPATH' ) || exit;

get_header();
?>
	<section class="np-404" data-header="dark">
		<div class="np-hero__bg" aria-hidden="true">
			<span class="np-hero__glow np-hero__glow--a"></span>
			<span class="np-hero__glow np-hero__glow--b"></span>
			<span class="np-hero__glow np-hero__glow--c"></span>
			<span class="np-hero__grid"></span>
			<span class="np-hero__grain"></span>
		</div>

		<div class="np-404__inner">
			<div class="np-404__copy">
				<p class="np-label"><span class="np-dot" aria-hidden="true"></span> Error</p>
				<p class="np-404__code" aria-hidden="true">404<span class="np-404__bits"><i></i><i></i><i></i><i></i></span></p>
				<h1 class="np-404__title"><span class="np-sr">Error 404. </span>
					<span class="np-line"><span class="np-line__inner">Esta página se perdió</span></span>
					<span class="np-line"><span class="np-line__inner">entre <em>píxeles.</em></span></span>
				</h1>
				<p class="np-404__text">Mientras la buscamos, atrapa todos los que puedas en 20 segundos. Los grandes valen triple.</p>
				<div class="np-404__actions">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="np-btn-light">
						<span class="np-btn-solid__text"><span data-text="Volver al inicio">Volver al inicio</span></span>
						<span class="np-dot" aria-hidden="true"></span>
					</a>
					<a href="<?php echo esc_url( np_page_url( 'contacto' ) ); ?>" class="np-hero__link">Ir a contacto</a>
				</div>
			</div>

			<div class="np-404__game" data-game>
				<div class="np-404__hud" aria-live="polite">
					<span>Píxeles <b data-score>0</b></span>
					<span>Tiempo <b data-time>20</b></span>
					<span>Récord <b data-best>0</b></span>
				</div>
				<div class="np-404__board">
					<canvas class="np-404__canvas" aria-label="Juego: toca los píxeles que se encienden"></canvas>
					<div class="np-404__overlay" data-overlay>
						<p class="np-404__msg" data-msg>¿Cuántos alcanzas a atrapar?</p>
						<button class="np-btn-pill np-404__play" type="button" data-play>Jugar</button>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php
get_footer();
