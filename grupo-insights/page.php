<?php
/**
 * Página padrão (genérica).
 *
 * @package Grupo_Insights
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'section' ); ?>>
		<div class="container container--narrow">
			<h1 style="font-size:clamp(28px,4vw,42px);margin-bottom:24px;"><?php the_title(); ?></h1>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="post-hero__figure" style="margin-bottom:36px;">
					<?php the_post_thumbnail( 'grupo-featured' ); ?>
				</figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="page-links">' . esc_html__( 'Páginas:', 'grupo-insights' ),
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<?php if ( comments_open() || get_comments_number() ) : ?>
				<?php comments_template(); ?>
			<?php endif; ?>
		</div>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>
