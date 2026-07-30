<?php
/**
 * Cabeçalho do tema Grupo Insights.
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
		/* Aplica o tema salvo antes do CSS carregar, evitando flash claro/escuro. */
		(function(){
			try{
				var saved = localStorage.getItem('grupo-insights-theme');
				if(saved){ document.documentElement.setAttribute('data-theme', saved); }
			}catch(e){}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="reading-progress" id="reading-progress"></div>
<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Ir para o conteúdo', 'grupo-insights' ); ?></a>

<header id="masthead" class="site-header">
	<div class="container site-header__inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<div class="site-branding__text">
					<p class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php bloginfo( 'name' ); ?><span class="badge-insights"><?php esc_html_e( 'Insights', 'grupo-insights' ); ?></span>
						</a>
					</p>
					<?php $description = get_bloginfo( 'description', 'display' ); ?>
					<?php if ( $description ) : ?>
						<p class="site-description"><?php echo $description; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<nav id="site-navigation" class="primary-nav" aria-label="<?php esc_attr_e( 'Menu principal', 'grupo-insights' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'grupo_insights_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<button type="button" class="icon-btn search-toggle" aria-expanded="false" aria-controls="header-search" aria-label="<?php esc_attr_e( 'Abrir busca', 'grupo-insights' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
			</button>
			<?php grupo_insights_language_switcher(); ?>
			<button type="button" class="icon-btn theme-toggle" aria-label="<?php esc_attr_e( 'Alternar modo claro/escuro', 'grupo-insights' ); ?>">
				<svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
				<svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/></svg>
			</button>
			<button type="button" class="icon-btn menu-toggle" aria-expanded="false" aria-controls="site-navigation" aria-label="<?php esc_attr_e( 'Abrir menu', 'grupo-insights' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
			</button>
		</div>
	</div>

	<div class="search-panel" id="header-search">
		<div class="container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<main id="main-content" class="site-main">
