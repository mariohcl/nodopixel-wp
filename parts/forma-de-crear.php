<?php
/**
 * "Nuestra forma de crear": lista con panel (Inicio y Servicios).
 * Los 4 elementos se editan en la portada (pestaña Servicios).
 * $args['btn']  = [texto, enlace] del botón · $args['link'] = [texto, enlace] del enlace secundario
 * $args['id']   = id de la sección.
 */
defined( 'ABSPATH' ) || exit;

$front = np_front_id();
$btn   = $args['btn'] ?? array( '', '' );
$link  = $args['link'] ?? array( '', '' );
?>
<section class="np-services" id="<?php echo esc_attr( $args['id'] ?? 'servicios' ); ?>">
	<div class="np-services__inner">

		<aside class="np-services__aside">
			<span class="np-dot" aria-hidden="true"></span>
			<div class="np-services__panel" aria-live="polite">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<div class="np-services__content<?php echo 1 === $i ? ' is-active' : ''; ?>" data-service="<?php echo $i - 1; ?>">
						<?php echo np_img( "serv_{$i}_imagen", 'medium_large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 1024px) 40vw, 280px' ), $front ); // phpcs:ignore ?>
						<p class="np-services__name"><span class="np-ln"><span><?php np_e( "serv_{$i}_titulo", $front ); ?></span></span></p>
						<p class="np-services__desc">
							<?php foreach ( np_lines( np_get( "serv_{$i}_descripcion", $front ) ) as $line ) : ?>
								<span class="np-ln"><span><?php echo esc_html( $line ); ?></span></span>
							<?php endforeach; ?>
						</p>
						<ul class="np-services__tags">
							<?php foreach ( np_list( np_get( "serv_{$i}_etiquetas", $front ) ) as $tag ) : ?>
								<li class="np-ln"><span><?php echo esc_html( $tag ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endfor; ?>
			</div>
		</aside>

		<div class="np-services__main">
			<h2 class="np-label"><span class="np-dot" aria-hidden="true"></span> <?php np_e( 'serv_label', $front ); ?></h2>
			<ul class="np-services__list">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<li class="np-services__item<?php echo 1 === $i ? ' is-active' : ''; ?>" data-service="<?php echo $i - 1; ?>" tabindex="0">
						<h3><?php np_e( "serv_{$i}_titulo", $front ); ?></h3><span class="np-services__pix" aria-hidden="true"></span>
					</li>
				<?php endfor; ?>
			</ul>
			<?php if ( $btn[0] || $link[0] ) : ?>
				<div class="np-services__actions">
					<?php if ( $btn[0] ) : ?>
						<a href="<?php echo esc_url( np_url( $btn[1] ) ); ?>" class="np-btn-solid">
							<span class="np-btn-solid__text"><span data-text="<?php echo esc_attr( $btn[0] ); ?>"><?php echo esc_html( $btn[0] ); ?></span></span>
							<span class="np-dot" aria-hidden="true"></span>
						</a>
					<?php endif; ?>
					<?php if ( $link[0] ) : ?>
						<a href="<?php echo esc_url( np_url( $link[1] ) ); ?>" class="np-link-dot">
							<?php echo esc_html( $link[0] ); ?> <span class="np-dot" aria-hidden="true"></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

	</div>
</section>
