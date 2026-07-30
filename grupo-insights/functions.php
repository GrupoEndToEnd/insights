<?php
/**
 * Grupo Insights - funções principais do tema
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GRUPO_INSIGHTS_VERSION', '1.0.0' );
define( 'GRUPO_INSIGHTS_DIR', get_template_directory() );
define( 'GRUPO_INSIGHTS_URI', get_template_directory_uri() );

/**
 * Theme setup: suporte a recursos do core e registro de menus.
 */
function grupo_insights_setup() {
	load_theme_textdomain( 'grupo-insights', GRUPO_INSIGHTS_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 183,
		'width'       => 372,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'ffffff',
		)
	);

	set_post_thumbnail_size( 960, 600, true );
	add_image_size( 'grupo-card', 800, 500, true );
	add_image_size( 'grupo-featured', 1400, 900, true );
	add_image_size( 'grupo-thumb-sm', 240, 180, true );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Principal', 'grupo-insights' ),
			'footer'  => __( 'Menu do Rodapé', 'grupo-insights' ),
		)
	);
}
add_action( 'after_setup_theme', 'grupo_insights_setup' );

/**
 * Larguras de conteúdo (usado por embeds/imagens).
 */
function grupo_insights_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'grupo_insights_content_width', 720 );
}
add_action( 'after_setup_theme', 'grupo_insights_content_width', 0 );

/**
 * Áreas de widget (rodapé).
 */
function grupo_insights_widgets_init() {
	$columns = array(
		'footer-1' => __( 'Rodapé - Coluna 1', 'grupo-insights' ),
		'footer-2' => __( 'Rodapé - Coluna 2', 'grupo-insights' ),
		'footer-3' => __( 'Rodapé - Coluna 3', 'grupo-insights' ),
	);

	foreach ( $columns as $id => $name ) {
		register_sidebar(
			array(
				'name'          => $name,
				'id'            => $id,
				'before_widget' => '<div class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4>',
				'after_title'   => '</h4>',
			)
		);
	}
}
add_action( 'widgets_init', 'grupo_insights_widgets_init' );

/**
 * Scripts e estilos.
 */
function grupo_insights_scripts() {
	wp_enqueue_style( 'grupo-insights-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Archivo+Black&display=swap', array(), null );

	wp_enqueue_style( 'grupo-insights-style', get_stylesheet_uri(), array(), GRUPO_INSIGHTS_VERSION );
	wp_enqueue_style( 'grupo-insights-main', GRUPO_INSIGHTS_URI . '/assets/css/main.css', array(), GRUPO_INSIGHTS_VERSION );

	wp_enqueue_script( 'grupo-insights-main', GRUPO_INSIGHTS_URI . '/assets/js/main.js', array(), GRUPO_INSIGHTS_VERSION, true );
	wp_localize_script(
		'grupo-insights-main',
		'grupoInsights',
		array(
			'isSingle' => is_single(),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'grupo_insights_scripts' );

/**
 * Cor primária customizável aplicada como CSS var inline.
 */
function grupo_insights_dynamic_css() {
	$primary = get_theme_mod( 'grupo_primary_color', '#ff4500' );
	$accent  = get_theme_mod( 'grupo_accent_color', '#2c2c2a' );

	if ( '#ff4500' === $primary && '#2c2c2a' === $accent ) {
		return;
	}

	printf(
		'<style id="grupo-insights-theme-mods">:root{--color-primary:%1$s;--color-accent:%2$s;}</style>',
		esc_html( $primary ),
		esc_html( $accent )
	);
}
add_action( 'wp_head', 'grupo_insights_dynamic_css' );

/**
 * Define a logo oficial do Grupo End to End como logo do site automaticamente
 * na ativação do tema, caso nenhuma logo já tenha sido definida no Customizer.
 */
function grupo_insights_set_default_logo() {
	if ( get_theme_mod( 'custom_logo' ) ) {
		return;
	}

	$logo_path = GRUPO_INSIGHTS_DIR . '/assets/images/logo.png';
	if ( ! file_exists( $logo_path ) ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return;
	}

	$filename = wp_unique_filename( $upload_dir['path'], 'grupo-end-to-end-logo.png' );
	$new_path = trailingslashit( $upload_dir['path'] ) . $filename;

	if ( ! copy( $logo_path, $new_path ) ) {
		return;
	}

	$filetype   = wp_check_filetype( $filename, null );
	$attachment = array(
		'guid'           => trailingslashit( $upload_dir['url'] ) . $filename,
		'post_mime_type' => $filetype['type'],
		'post_title'     => 'Grupo End to End',
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attach_id = wp_insert_attachment( $attachment, $new_path );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return;
	}

	$attach_data = wp_generate_attachment_metadata( $attach_id, $new_path );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	set_theme_mod( 'custom_logo', $attach_id );
}
add_action( 'after_switch_theme', 'grupo_insights_set_default_logo' );

/** Requires */
require GRUPO_INSIGHTS_DIR . '/inc/template-tags.php';
require GRUPO_INSIGHTS_DIR . '/inc/template-functions.php';
require GRUPO_INSIGHTS_DIR . '/inc/customizer.php';
require GRUPO_INSIGHTS_DIR . '/inc/polylang.php';

/**
 * Resumo (excerpt) customizado.
 */
function grupo_insights_excerpt_length( $length ) {
	return 32;
}
add_filter( 'excerpt_length', 'grupo_insights_excerpt_length' );

function grupo_insights_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'grupo_insights_excerpt_more' );

/**
 * Fallback de menu quando nenhum menu está definido no Customizer.
 */
function grupo_insights_menu_fallback() {
	echo '<ul id="primary-menu" class="menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Início', 'grupo-insights' ) . '</a></li>';
	if ( get_page_by_path( 'historico' ) ) {
		echo '<li><a href="' . esc_url( home_url( '/historico/' ) ) . '">' . esc_html__( 'Histórico', 'grupo-insights' ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Classes extras no <body>.
 */
function grupo_insights_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'has-grid';
	}
	return $classes;
}
add_filter( 'body_class', 'grupo_insights_body_classes' );
