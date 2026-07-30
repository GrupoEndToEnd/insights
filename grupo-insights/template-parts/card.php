<?php
/**
 * Card de post reutilizado nos grids (home, arquivo, busca, relacionados).
 *
 * @package Grupo_Insights
 *
 * $args['layout'] aceita 'grid' (padrão) ou 'row'.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout     = isset( $args['layout'] ) ? $args['layout'] : 'grid';
$card_class = 'row' === $layout ? 'post-card post-card--row' : 'post-card';
?>
<article <?php post_class( $card_class ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="post-card__thumb" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'grupo-card' ); ?>
			<?php grupo_insights_primary_cat_pill(); ?>
		</a>
	<?php endif; ?>
	<div class="post-card__body">
		<?php if ( ! has_post_thumbnail() ) : ?>
			<?php grupo_insights_primary_cat_pill(); ?>
		<?php endif; ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<div class="post-card__meta">
			<?php grupo_insights_author_chip(); ?>
			<span class="meta-dot"></span>
			<?php grupo_insights_meta_line(); ?>
		</div>
	</div>
</article>
