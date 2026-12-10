<?php
/**
 * Template Name: Legal (privacidad, cookies)
 * El texto se edita en el editor de bloques. El índice se arma solo con los títulos (H2).
 * Para marcar un dato pendiente en amarillo: resaltarlo con la clase "np-pending".
 */
defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	// Título: la última palabra con el degradado de la marca ("Política de *privacidad.*")
	$np_words = preg_split( '/\s+/u', trim( get_the_title() ) );
	$np_last  = array_pop( $np_words );
	$np_first = implode( ' ', $np_words );

	// Índice a partir de los H2 del contenido (se les agrega un id si no lo tienen)
	$np_content = apply_filters( 'the_content', get_the_content() );
	$np_toc     = array();
	$np_content = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$np_toc ) {
			$text = wp_strip_all_tags( $m[2] );
			if ( preg_match( '/id="([^"]+)"/', $m[1], $id ) ) {
				$slug = $id[1];
				$attr = $m[1];
			} else {
				$slug = sanitize_title( preg_replace( '/^\d+\.\s*/', '', $text ) );
				$attr = $m[1] . ' id="' . esc_attr( $slug ) . '"';
			}
			$np_toc[] = array( $slug, preg_replace( '/^\d+\.\s*/', '', $text ) );
			return '<h2' . $attr . '>' . $m[2] . '</h2>';
		},
		$np_content
	);
	?>
	<article class="np-legal" aria-labelledby="np-legal-title">
		<div class="np-legal__inner">
			<p class="np-label"><span class="np-dot" aria-hidden="true"></span> Legal</p>
			<h1 class="np-legal__title" id="np-legal-title">
				<?php if ( $np_first ) : ?>
					<span class="np-line"><span class="np-line__inner"><?php echo esc_html( $np_first ); ?></span></span>
				<?php endif; ?>
				<span class="np-line"><span class="np-line__inner"><em><?php echo esc_html( $np_last ); ?>.</em></span></span>
			</h1>
			<p class="np-legal__meta">Última actualización: <?php echo esc_html( np_fecha( get_post_modified_time( 'U', true ) ) ); ?></p>

			<?php if ( has_excerpt() ) : ?>
				<p class="np-legal__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>

			<?php if ( count( $np_toc ) > 3 ) : ?>
				<nav class="np-legal__toc" aria-label="Contenido">
					<ol>
						<?php foreach ( $np_toc as $t ) : ?>
							<li><a href="#<?php echo esc_attr( $t[0] ); ?>"><?php echo esc_html( $t[1] ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>

			<div class="np-legal__body">
				<?php echo $np_content; // phpcs:ignore WordPress.Security.EscapeOutput -- contenido del editor ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
