<?php
/**
 * Rodapé do tema Grupo Insights.
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main><!-- #main-content -->

<footer id="colophon" class="site-footer">
	<div class="container footer-top">
		<div class="footer-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php
				$custom_logo_id = get_theme_mod( 'custom_logo' );
				$logo           = wp_get_attachment_image_src( $custom_logo_id, 'medium' );
				?>
				<?php if ( $logo ) : ?>
					<img src="<?php echo esc_url( $logo[0] ); ?>" alt="<?php bloginfo( 'name' ); ?>" style="filter:brightness(0) invert(1);">
				<?php endif; ?>
			<?php else : ?>
				<p class="site-title" style="color:#fff;font-size:20px;"><?php bloginfo( 'name' ); ?></p>
			<?php endif; ?>
			<p><?php echo esc_html( grupo_insights_theme_mod( 'grupo_footer_about', __( 'O Grupo End to End conecta tecnologia, pessoas e processos para transformar operações de ponta a ponta.', 'grupo-insights' ) ) ); ?></p>

			<?php
			$socials = array(
				'linkedin'  => array( 'label' => 'LinkedIn', 'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.03-1.85-3.03-1.85 0-2.14 1.45-2.14 2.94v5.66H9.36V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45z"/></svg>' ),
				'instagram' => array( 'label' => 'Instagram', 'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 2.2c3.2 0 3.6 0 4.85.07 1.17.05 2.02.25 2.5.42a5 5 0 0 1 1.8 1.17 5 5 0 0 1 1.17 1.8c.17.48.37 1.33.42 2.5.06 1.25.07 1.65.07 4.84 0 3.2 0 3.58-.07 4.83-.05 1.17-.25 2.02-.42 2.5a5.34 5.34 0 0 1-2.97 2.97c-.48.17-1.33.37-2.5.42-1.24.06-1.63.07-4.83.07-3.2 0-3.58 0-4.83-.07-1.17-.05-2.02-.25-2.5-.42a5 5 0 0 1-1.8-1.17 5 5 0 0 1-1.17-1.8c-.17-.48-.37-1.33-.42-2.5C2.2 15.58 2.2 15.2 2.2 12c0-3.2 0-3.58.07-4.83.05-1.17.25-2.02.42-2.5a5 5 0 0 1 1.17-1.8 5 5 0 0 1 1.8-1.17c.48-.17 1.33-.37 2.5-.42C8.4 2.2 8.8 2.2 12 2.2zm0 5.5a4.3 4.3 0 1 0 0 8.6 4.3 4.3 0 0 0 0-8.6zm0 7.1a2.8 2.8 0 1 1 0-5.6 2.8 2.8 0 0 1 0 5.6zm5.5-7.3a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/></svg>' ),
				'facebook'  => array( 'label' => 'Facebook', 'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M13.5 21v-7.9h2.66l.4-3.09h-3.06V8.1c0-.9.25-1.5 1.55-1.5h1.65V3.83A22 22 0 0 0 14.3 3.7c-2.4 0-4.04 1.46-4.04 4.15v2.16H7.6v3.1h2.66V21h3.24z"/></svg>' ),
				'youtube'   => array( 'label' => 'YouTube', 'icon' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M22 12s0-3.1-.4-4.6a2.8 2.8 0 0 0-2-2C17.9 5 12 5 12 5s-5.9 0-7.6.4a2.8 2.8 0 0 0-2 2C2 8.9 2 12 2 12s0 3.1.4 4.6a2.8 2.8 0 0 0 2 2C6.1 19 12 19 12 19s5.9 0 7.6-.4a2.8 2.8 0 0 0 2-2C22 15.1 22 12 22 12zM10 15.5v-7l6 3.5-6 3.5z"/></svg>' ),
			);
			?>
			<div class="footer-social">
				<?php foreach ( $socials as $key => $data ) :
					$url = get_theme_mod( "grupo_social_{$key}" );
					if ( ! $url ) {
						continue;
					}
					?>
					<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $data['label'] ); ?>"><?php echo $data['icon']; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="footer-col">
			<h4><?php esc_html_e( 'Navegação', 'grupo-insights' ); ?></h4>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'items_wrap'     => '<ul>%3$s</ul>',
					'fallback_cb'    => 'grupo_insights_menu_fallback',
				)
			);
			?>
		</div>

		<div class="footer-col">
			<h4><?php esc_html_e( 'Categorias', 'grupo-insights' ); ?></h4>
			<ul>
				<?php
				$cats = get_categories( array( 'number' => 5, 'orderby' => 'count', 'order' => 'DESC' ) );
				foreach ( $cats as $cat ) :
					?>
					<li><a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
			<div class="footer-col">
				<?php dynamic_sidebar( 'footer-3' ); ?>
			</div>
		<?php else : ?>
			<div class="footer-col">
				<h4><?php esc_html_e( 'Grupo End to End', 'grupo-insights' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( get_theme_mod( 'grupo_footer_site_url', 'https://grupoendtoend.com.br/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Site institucional', 'grupo-insights' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/historico/' ) ); ?>"><?php esc_html_e( 'Histórico de posts', 'grupo-insights' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'Feed RSS', 'grupo-insights' ); ?></a></li>
				</ul>
			</div>
		<?php endif; ?>
	</div>

	<div class="container footer-bottom">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <a href="<?php echo esc_url( get_theme_mod( 'grupo_footer_site_url', 'https://grupoendtoend.com.br/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php bloginfo( 'name' ); ?></a>. <?php esc_html_e( 'Todos os direitos reservados.', 'grupo-insights' ); ?></span>
		<span><?php esc_html_e( 'Feito com o tema Grupo Insights.', 'grupo-insights' ); ?></span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
