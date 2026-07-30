<?php
/**
 * Ajustes de comportamento/apresentação do WordPress core.
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Breadcrumb simples usado no topo do post único e do histórico.
 */
function grupo_insights_breadcrumb() {
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Trilha', 'grupo-insights' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Insights', 'grupo-insights' ) . '</a>';

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			echo ' <span class="meta-dot"></span> <a href="' . esc_url( get_category_link( $cats[0]->term_id ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
		}
	} elseif ( is_category() ) {
		echo ' <span class="meta-dot"></span> ' . esc_html( single_cat_title( '', false ) );
	} elseif ( is_page() ) {
		echo ' <span class="meta-dot"></span> ' . esc_html( get_the_title() );
	}

	echo '</nav>';
}

/**
 * Callback customizado para wp_list_comments().
 */
function grupo_insights_comment( $comment, $args, $depth ) {
	$tag = 'div' === $args['style'] ? 'div' : 'li';
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ); ?>>
		<article class="comment-body">
			<?php echo get_avatar( $comment, 56 ); ?>
			<div class="comment-content-wrap">
				<span class="comment-author"><?php echo get_comment_author_link(); ?></span>
				<span class="comment-metadata">
					<a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
						<?php printf( '%1$s às %2$s', get_comment_date( '', $comment ), get_comment_time() ); ?>
					</a>
					<?php edit_comment_link( __( 'Editar', 'grupo-insights' ), ' · ' ); ?>
				</span>

				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="comment-awaiting-moderation"><?php esc_html_e( 'Seu comentário está aguardando moderação.', 'grupo-insights' ); ?></p>
				<?php endif; ?>

				<div class="comment-text"><?php comment_text(); ?></div>

				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'add_below' => 'div-comment',
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'before'    => '<div class="reply">',
							'after'     => '</div>',
						)
					)
				);
				?>
			</div>
		</article>
	<?php
}

/**
 * Título de arquivo mais amigável (sem prefixos "Categoria:", "Arquivo:" etc).
 */
function grupo_insights_archive_title( $title ) {
	if ( is_category() ) {
		$title = single_cat_title( '', false );
	} elseif ( is_tag() ) {
		$title = single_tag_title( '', false );
	} elseif ( is_author() ) {
		$title = get_the_author();
	} elseif ( is_search() ) {
		$title = sprintf( __( 'Resultados para: %s', 'grupo-insights' ), get_search_query() );
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'grupo_insights_archive_title' );

/**
 * Remove a barra de admin no front para visitantes deslogados (mantém para logados).
 */
function grupo_insights_admin_bar() {
	if ( ! is_admin() && ! is_user_logged_in() ) {
		show_admin_bar( false );
	}
}
add_action( 'after_setup_theme', 'grupo_insights_admin_bar' );
