<?php
/**
 * Página genérica: mismo diseño de lectura que las páginas legales.
 */
defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="np-legal" aria-labelledby="np-page-title">
		<div class="np-legal__inner">
			<h1 class="np-legal__title" id="np-page-title">
				<span class="np-line"><span class="np-line__inner"><?php the_title(); ?></span></span>
			</h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="np-legal__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="np-legal__body">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
