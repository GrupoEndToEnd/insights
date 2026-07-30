<?php
/**
 * Template padrão (fallback): usado para a página de posts quando ela é
 * diferente da página inicial, e como fallback geral de listagem.
 *
 * @package Grupo_Insights
 */

get_header();
?>
<section class="section">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="u-eyebrow"><?php esc_html_e( 'Insights', 'grupo-insights' ); ?></span>
				<h2>
					<?php
					$page_for_posts = get_option( 'page_for_posts' );
					echo $page_for_posts ? esc_html( get_the_title( $page_for_posts ) ) : esc_html__( 'Últimos posts', 'grupo-insights' );
					?>
				</h2>
			</div>
		</div>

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
<?php
get_footer();
