<?php
/**
 * Página inicial: hero + post em destaque + últimos posts.
 *
 * @package Grupo_Insights
 */

get_header();

$paged        = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
$posts_per_row = 9;

$latest = new WP_Query(
	array(
		'posts_per_page' => $posts_per_row,
		'paged'          => $paged,
		'post_status'    => 'publish',
	)
);

$featured = null;
if ( $latest->have_posts() && 1 === $paged ) {
	$featured = $latest->posts[0];
}
?>

<section class="hero">
	<div class="container hero__grid">
		<div>
			<span class="u-eyebrow"><?php echo esc_html( grupo_insights_theme_mod( 'grupo_hero_eyebrow', __( 'Blog corporativo', 'grupo-insights' ) ) ); ?></span>
			<h1><?php echo wp_kses_post( grupo_insights_theme_mod( 'grupo_hero_title', __( 'Insights que movem o Grupo End to End', 'grupo-insights' ) ) ); ?></h1>
			<p class="lede"><?php echo esc_html( grupo_insights_theme_mod( 'grupo_hero_subtitle', __( 'Análises, bastidores e novidades sobre tecnologia, operações e as pessoas que fazem o Grupo End to End acontecer.', 'grupo-insights' ) ) ); ?></p>
			<div class="hero__actions">
				<a href="#latest-posts" class="btn btn--primary"><?php esc_html_e( 'Ver últimos posts', 'grupo-insights' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/historico/' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'Explorar histórico', 'grupo-insights' ); ?></a>
			</div>
			<div class="hero__stats">
				<div><strong><?php echo esc_html( wp_count_posts()->publish ); ?></strong><span><?php esc_html_e( 'artigos publicados', 'grupo-insights' ); ?></span></div>
				<div><strong><?php echo esc_html( count( get_categories() ) ); ?></strong><span><?php esc_html_e( 'temas cobertos', 'grupo-insights' ); ?></span></div>
				<div><strong><?php esc_html_e( 'Toda semana', 'grupo-insights' ); ?></strong><span><?php esc_html_e( 'novo conteúdo', 'grupo-insights' ); ?></span></div>
			</div>
		</div>

		<?php if ( $featured ) : setup_postdata( $featured ); ?>
			<div class="hero__featured">
				<a href="<?php echo esc_url( get_permalink( $featured ) ); ?>">
					<div class="thumb">
						<?php echo has_post_thumbnail( $featured ) ? get_the_post_thumbnail( $featured, 'grupo-featured' ) : ''; ?>
					</div>
					<div class="body">
						<?php grupo_insights_primary_cat_pill( $featured->ID ); ?>
						<h3><?php echo esc_html( get_the_title( $featured ) ); ?></h3>
						<p class="excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $featured ), 20 ) ); ?></p>
						<div class="post-card__meta"><?php grupo_insights_meta_line( $featured->ID ); ?></div>
					</div>
				</a>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</div>

	<div class="container">
		<div class="category-rail">
			<?php
			$cats = get_categories( array( 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
			foreach ( $cats as $cat ) :
				?>
				<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="cat-pill"><?php echo esc_html( $cat->name ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section" id="latest-posts">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="u-eyebrow"><?php esc_html_e( 'Recém-publicados', 'grupo-insights' ); ?></span>
				<h2><?php esc_html_e( 'Últimos posts', 'grupo-insights' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/historico/' ) ); ?>" class="link-arrow">
				<?php esc_html_e( 'Ver todo o histórico', 'grupo-insights' ); ?>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
			</a>
		</div>

		<?php if ( $latest->have_posts() ) : ?>
			<div class="post-grid">
				<?php
				$i = 0;
				while ( $latest->have_posts() ) :
					$latest->the_post();
					$i++;
					if ( 1 === $i && 1 === $paged ) {
						continue; // já exibido no hero
					}
					get_template_part( 'template-parts/card' );
				endwhile;
				?>
			</div>
			<?php grupo_insights_pagination( $latest ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>

<section class="section" style="padding-top:0;">
	<div class="container">
		<div class="cta-band">
			<div>
				<h2><?php esc_html_e( 'Quer conversar sobre o seu próximo projeto?', 'grupo-insights' ); ?></h2>
				<p><?php esc_html_e( 'Nosso time está pronto para entender o seu desafio e desenhar a melhor solução de ponta a ponta.', 'grupo-insights' ); ?></p>
			</div>
			<a href="<?php echo esc_url( get_theme_mod( 'grupo_hero_cta_url', 'https://grupoendtoend.com.br/' ) ); ?>" class="btn btn--primary" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html( grupo_insights_theme_mod( 'grupo_hero_cta_text', __( 'Falar com a gente', 'grupo-insights' ) ) ); ?>
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
