<?php
/**
 * Post único.
 *
 * @package Grupo_Insights
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<article <?php post_class(); ?>>
		<header class="post-hero">
			<div class="container container--narrow">
				<?php grupo_insights_breadcrumb(); ?>
				<?php grupo_insights_primary_cat_pill(); ?>
				<h1><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="post-hero__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="post-hero__author">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 48 ); ?>
					<div>
						<strong><?php the_author(); ?></strong>
						<span><?php grupo_insights_meta_line(); ?></span>
					</div>
				</div>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container">
					<figure class="post-hero__figure">
						<?php the_post_thumbnail( 'grupo-featured' ); ?>
					</figure>
				</div>
			<?php endif; ?>
		</header>

		<div class="container">
			<div class="post-layout">
				<?php grupo_insights_share_links(); ?>

				<div>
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

					<?php
					$tags = get_the_tags();
					if ( $tags ) :
						?>
						<div class="tags-list">
							<?php foreach ( $tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag">#<?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="author-box">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 64 ); ?>
						<div>
							<h4><?php the_author(); ?></h4>
							<p>
								<?php
								$bio = get_the_author_meta( 'description' );
								echo $bio ? esc_html( $bio ) : esc_html__( 'Time de conteúdo do Grupo End to End, conectando tecnologia, pessoas e processos.', 'grupo-insights' );
								?>
							</p>
						</div>
					</div>

					<?php
					$prev_post = get_previous_post();
					$next_post = get_next_post();
					if ( $prev_post || $next_post ) :
						?>
						<nav class="post-nav">
							<?php if ( $prev_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="post-nav--prev">
									<span><?php esc_html_e( '← Anterior', 'grupo-insights' ); ?></span>
									<strong><?php echo esc_html( get_the_title( $prev_post ) ); ?></strong>
								</a>
							<?php else : ?>
								<span></span>
							<?php endif; ?>

							<?php if ( $next_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="post-nav--next">
									<span><?php esc_html_e( 'Próximo →', 'grupo-insights' ); ?></span>
									<strong><?php echo esc_html( get_the_title( $next_post ) ); ?></strong>
								</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<?php
		$related = grupo_insights_related_posts( get_the_ID(), 3 );
		if ( $related->have_posts() ) :
			?>
			<section class="related-posts">
				<div class="container">
					<div class="section-head">
						<div>
							<span class="u-eyebrow"><?php esc_html_e( 'Continue lendo', 'grupo-insights' ); ?></span>
							<h2><?php esc_html_e( 'Posts relacionados', 'grupo-insights' ); ?></h2>
						</div>
					</div>
					<div class="post-grid post-grid--2" style="grid-template-columns:repeat(3,1fr);">
						<?php
						while ( $related->have_posts() ) :
							$related->the_post();
							get_template_part( 'template-parts/card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php comments_template(); ?>
		<?php endif; ?>
	</article>

<?php endwhile; ?>

<?php get_footer(); ?>
