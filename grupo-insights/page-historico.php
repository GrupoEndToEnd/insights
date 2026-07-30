<?php
/**
 * Template Name: Histórico de Posts
 * Template Post Type: page
 *
 * Página de histórico completo: linha do tempo por ano, com filtro por
 * categoria e busca por palavra-chave.
 *
 * @package Grupo_Insights
 */

get_header();

$selected_cat = isset( $_GET['categoria'] ) ? sanitize_title( wp_unslash( $_GET['categoria'] ) ) : '';
$search_term  = isset( $_GET['busca'] ) ? sanitize_text_field( wp_unslash( $_GET['busca'] ) ) : '';
$page_number  = isset( $_GET['pg'] ) ? absint( $_GET['pg'] ) : 1;
$page_number  = max( 1, $page_number );

$query_args = array(
	'posts_per_page' => 12,
	'paged'          => $page_number,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
);

if ( $selected_cat ) {
	$query_args['category_name'] = $selected_cat;
}
if ( $search_term ) {
	$query_args['s'] = $search_term;
}

$history = new WP_Query( $query_args );
$current_url = get_permalink();
?>

<section class="section" style="padding-bottom:24px;">
	<div class="container">
		<?php grupo_insights_breadcrumb(); ?>
		<span class="u-eyebrow"><?php esc_html_e( 'Linha do tempo', 'grupo-insights' ); ?></span>
		<h1 style="font-size:clamp(28px,4vw,42px);margin:10px 0 8px;"><?php the_title(); ?></h1>
		<p style="color:var(--color-ink-soft);max-width:65ch;font-size:17px;">
			<?php esc_html_e( 'Todo o acervo de artigos publicados pelo Grupo End to End, organizado por ano. Use os filtros para encontrar o conteúdo certo.', 'grupo-insights' ); ?>
		</p>

		<form class="archive-toolbar" method="get" action="<?php echo esc_url( $current_url ); ?>">
			<input type="search" name="busca" value="<?php echo esc_attr( $search_term ); ?>" placeholder="<?php esc_attr_e( 'Buscar por palavra-chave…', 'grupo-insights' ); ?>">

			<select name="categoria" onchange="this.form.submit()">
				<option value=""><?php esc_html_e( 'Todas as categorias', 'grupo-insights' ); ?></option>
				<?php foreach ( get_categories( array( 'hide_empty' => true ) ) as $cat ) : ?>
					<option value="<?php echo esc_attr( $cat->slug ); ?>" <?php selected( $selected_cat, $cat->slug ); ?>>
						<?php echo esc_html( $cat->name ); ?>
					</option>
				<?php endforeach; ?>
			</select>

			<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Filtrar', 'grupo-insights' ); ?></button>

			<?php if ( $selected_cat || $search_term ) : ?>
				<a href="<?php echo esc_url( $current_url ); ?>" class="btn btn--outline"><?php esc_html_e( 'Limpar filtros', 'grupo-insights' ); ?></a>
			<?php endif; ?>

			<span class="archive-toolbar__count">
				<?php
				printf(
					/* translators: %d: número de posts encontrados */
					esc_html( _n( '%d post encontrado', '%d posts encontrados', $history->found_posts, 'grupo-insights' ) ),
					(int) $history->found_posts
				);
				?>
			</span>
		</form>
	</div>
</section>

<section class="section" style="padding-top:0;">
	<div class="container">
		<?php if ( $history->have_posts() ) : ?>
			<div class="timeline">
				<?php
				$current_year = '';
				while ( $history->have_posts() ) :
					$history->the_post();
					$post_year = get_the_date( 'Y' );

					if ( $post_year !== $current_year ) :
						if ( '' !== $current_year ) :
							echo '</div></div>'; // fecha timeline-year__posts + timeline-year anterior
						endif;
						$current_year = $post_year;
						?>
						<div class="timeline-year">
							<span class="timeline-year__label"><?php echo esc_html( $current_year ); ?></span>
							<div class="timeline-year__posts">
					<?php endif; ?>

					<article <?php post_class( 'timeline-item' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="timeline-item__thumb">
								<?php the_post_thumbnail( 'grupo-thumb-sm' ); ?>
							</a>
						<?php endif; ?>
						<div class="timeline-item__body">
							<?php grupo_insights_primary_cat_pill(); ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="timeline-item__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<div class="post-card__meta" style="margin-top:8px;"><?php grupo_insights_meta_line(); ?></div>
						</div>
					</article>

				<?php endwhile; ?>
				</div></div><!-- fecha o último ano -->
			</div>

			<?php
			$base_args = array_filter(
				array(
					'categoria' => $selected_cat,
					'busca'     => $search_term,
				)
			);
			$total_pages = (int) $history->max_num_pages;
			if ( $total_pages > 1 ) :
				?>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Paginação do histórico', 'grupo-insights' ); ?>">
					<?php if ( $page_number > 1 ) : ?>
						<a href="<?php echo esc_url( add_query_arg( array_merge( $base_args, array( 'pg' => $page_number - 1 ) ), $current_url ) ); ?>">&larr; <?php esc_html_e( 'Anterior', 'grupo-insights' ); ?></a>
					<?php endif; ?>

					<?php for ( $p = 1; $p <= $total_pages; $p++ ) : ?>
						<?php if ( $p === $page_number ) : ?>
							<span class="current"><?php echo esc_html( $p ); ?></span>
						<?php else : ?>
							<a href="<?php echo esc_url( add_query_arg( array_merge( $base_args, array( 'pg' => $p ) ), $current_url ) ); ?>"><?php echo esc_html( $p ); ?></a>
						<?php endif; ?>
					<?php endfor; ?>

					<?php if ( $page_number < $total_pages ) : ?>
						<a href="<?php echo esc_url( add_query_arg( array_merge( $base_args, array( 'pg' => $page_number + 1 ) ), $current_url ) ); ?>"><?php esc_html_e( 'Próxima', 'grupo-insights' ); ?> &rarr;</a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>

		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>

<?php get_footer(); ?>
