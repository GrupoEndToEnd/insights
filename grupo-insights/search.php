<?php
/**
 * Resultados de busca.
 *
 * @package Grupo_Insights
 */

get_header();
?>
<section class="section">
	<div class="container">
		<span class="u-eyebrow"><?php esc_html_e( 'Busca', 'grupo-insights' ); ?></span>
		<h1 style="font-size:clamp(28px,4vw,42px);margin:10px 0 30px;">
			<?php printf( esc_html__( 'Resultados para: %s', 'grupo-insights' ), '<em style="color:var(--color-primary);font-style:normal;">' . esc_html( get_search_query() ) . '</em>' ); ?>
		</h1>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card' );
				endwhile;
				?>
			</div>
			<?php grupo_insights_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
