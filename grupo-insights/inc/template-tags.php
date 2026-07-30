<?php
/**
 * Funções de apresentação usadas nos templates (template tags).
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Estima o tempo de leitura de um post em minutos.
 */
function grupo_insights_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	$minutes = (int) ceil( $words / 200 );

	return max( 1, $minutes );
}

/**
 * Data + tempo de leitura formatados, prontos para exibir.
 */
function grupo_insights_meta_line( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	printf(
		/* translators: 1: data de publicação, 2: tempo de leitura */
		'<time datetime="%1$s">%2$s</time><span class="meta-dot"></span>%3$s',
		esc_attr( get_the_date( 'c', $post_id ) ),
		esc_html( get_the_date( '', $post_id ) ),
		esc_html( sprintf( _n( '%d min de leitura', '%d min de leitura', grupo_insights_reading_time( $post_id ), 'grupo-insights' ), grupo_insights_reading_time( $post_id ) ) )
	);
}

/**
 * Avatar + nome do autor.
 */
function grupo_insights_author_chip( $post_id = null ) {
	$post_id   = $post_id ? $post_id : get_the_ID();
	$author_id = get_post_field( 'post_author', $post_id );

	printf(
		'<span class="author-chip">%1$s<span>%2$s</span></span>',
		get_avatar( $author_id, 26 ),
		esc_html( get_the_author_meta( 'display_name', $author_id ) )
	);
}

/**
 * Categoria principal do post como "pill".
 */
function grupo_insights_primary_cat_pill( $post_id = null, $echo = true ) {
	$post_id    = $post_id ? $post_id : get_the_ID();
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) ) {
		return '';
	}

	$cat  = $categories[0];
	$html = sprintf(
		'<a href="%1$s" class="cat-pill">%2$s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
		esc_html( $cat->name )
	);

	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	return $html;
}

/**
 * Botões de compartilhamento social para o post atual.
 */
function grupo_insights_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( get_the_title() );

	$networks = array(
		'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
		'whatsapp' => 'https://api.whatsapp.com/send?text=' . $title . '%20' . $url,
		'x'        => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
		'email'    => 'mailto:?subject=' . $title . '&body=' . $url,
	);

	$icons = array(
		'linkedin' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.03-1.85-3.03-1.85 0-2.14 1.45-2.14 2.94v5.66H9.36V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45z"/></svg>',
		'whatsapp' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.24-.46-2.36-1.46-.87-.78-1.46-1.74-1.63-2.04-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.87 1.22 3.07.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35zM12.02 2C6.5 2 2 6.48 2 12.02c0 1.94.55 3.75 1.5 5.29L2 22l4.86-1.47a9.94 9.94 0 0 0 5.16 1.44h.01c5.52 0 10-4.48 10-10.02C22 6.48 17.54 2 12.02 2z"/></svg>',
		'x'        => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M18.9 2H22l-7.19 8.21L23.3 22h-6.62l-5.18-6.78L5.5 22H2.38l7.7-8.79L1 2h6.79l4.68 6.2L18.9 2zm-1.16 18h1.73L7.35 3.9H5.5l12.24 16.1z"/></svg>',
		'email'    => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M2 5.5C2 4.67 2.67 4 3.5 4h17c.83 0 1.5.67 1.5 1.5v13c0 .83-.67 1.5-1.5 1.5h-17A1.5 1.5 0 0 1 2 18.5v-13zm2.2.5 7.8 6.1L19.8 6H4.2zM20 8.3l-7.4 5.8a1 1 0 0 1-1.2 0L4 8.3V18h16V8.3z"/></svg>',
	);

	echo '<div class="share-rail"><span>' . esc_html__( 'Compartilhar', 'grupo-insights' ) . '</span>';
	foreach ( $networks as $key => $link ) {
		printf(
			'<a href="%1$s" class="icon-btn" target="_blank" rel="noopener noreferrer" aria-label="%2$s">%3$s</a>',
			esc_url( $link ),
			esc_attr( ucfirst( $key ) ),
			$icons[ $key ] // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
	echo '</div>';
}

/**
 * Posts relacionados por categoria.
 */
function grupo_insights_related_posts( $post_id = null, $number = 3 ) {
	$post_id    = $post_id ? $post_id : get_the_ID();
	$categories = wp_get_post_categories( $post_id );

	if ( empty( $categories ) ) {
		return new WP_Query();
	}

	return new WP_Query(
		array(
			'category__in'        => $categories,
			'post__not_in'        => array( $post_id ),
			'posts_per_page'      => $number,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Paginação numérica consistente para arquivos e histórico.
 */
function grupo_insights_pagination( $query = null ) {
	$query = $query ? $query : $GLOBALS['wp_query'];

	$links = paginate_links(
		array(
			'total'     => $query->max_num_pages,
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'mid_size'  => 1,
			'prev_text' => __( '&larr; Anterior', 'grupo-insights' ),
			'next_text' => __( 'Próxima &rarr;', 'grupo-insights' ),
			'type'      => 'list',
			'add_args'  => false,
		)
	);

	if ( $links ) {
		echo '<nav class="pagination" aria-label="' . esc_attr__( 'Paginação', 'grupo-insights' ) . '">' . wp_kses_post( $links ) . '</nav>';
	}
}

/**
 * Seletor de idiomas para sites multilíngues com o plugin Polylang.
 * Não faz nada se o Polylang não estiver instalado/ativo ou só houver 1 idioma.
 */
function grupo_insights_language_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}

	$languages = pll_the_languages(
		array(
			'raw'           => 1,
			'hide_if_empty' => 0,
		)
	);

	if ( ! is_array( $languages ) || count( $languages ) < 2 ) {
		return;
	}

	$current_language = null;
	foreach ( $languages as $language ) {
		if ( ! empty( $language['current_lang'] ) ) {
			$current_language = $language;
			break;
		}
	}
	?>
	<div class="lang-switcher">
		<button
			type="button"
			class="lang-switcher__toggle"
			aria-expanded="false"
			aria-controls="lang-switcher-menu"
			aria-label="<?php esc_attr_e( 'Selecionar idioma', 'grupo-insights' ); ?>"
		>
			<span><?php echo esc_html( $current_language ? strtoupper( $current_language['slug'] ) : '' ); ?></span>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
		</button>
		<ul class="lang-switcher__menu" id="lang-switcher-menu">
			<?php foreach ( $languages as $language ) : ?>
				<li>
					<a
						href="<?php echo esc_url( $language['url'] ); ?>"
						hreflang="<?php echo esc_attr( $language['locale'] ); ?>"
						lang="<?php echo esc_attr( $language['locale'] ); ?>"
						class="<?php echo ! empty( $language['current_lang'] ) ? 'is-current' : ''; ?>"
					>
						<strong><?php echo esc_html( strtoupper( $language['slug'] ) ); ?></strong>
						<span><?php echo esc_html( $language['name'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}
