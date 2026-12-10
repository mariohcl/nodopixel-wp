<?php
/**
 * Respaldo general (WordPress lo exige). El sitio usa plantillas propias para cada página.
 */
defined( 'ABSPATH' ) || exit;

get_header();
?>
	<article class="np-legal">
		<div class="np-legal__inner">
			<h1 class="np-legal__title">
				<span class="np-line"><span class="np-line__inner"><?php echo esc_html( is_search() ? 'Resultados' : get_the_archive_title() ); ?></span></span>
			</h1>
			<div class="np-legal__body">
				<?php if ( have_posts() ) : ?>
					<ul>
						<?php while ( have_posts() ) : the_post(); ?>
							<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
						<?php endwhile; ?>
					</ul>
				<?php else : ?>
					<p>No hay contenido para mostrar.</p>
				<?php endif; ?>
			</div>
		</div>
	</article>
<?php
get_footer();
