<?php
/**
 * Arquivo de categoria.
 *
 * @package Grupo_Insights
 */

get_header();
?>
<section class="section">
	<div class="container">
		<?php grupo_insights_breadcrumb(); ?>
		<span class="u-eyebrow"><?php esc_html_e( 'Categoria', 'grupo-insights' ); ?></span>
		<h1 style="font-size:clamp(28px,4vw,42px);margin:10px 0 8px;"><?php single_cat_title(); ?></h1>
		<?php if ( category_description() ) : ?>
			<div class="archive-description" style="color:var(--color-ink-soft);max-width:65ch;margin-bottom:30px;">
				<?php echo wp_kses_post( category_description() ); ?>
			</div>
		<?php endif; ?>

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
