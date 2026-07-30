<?php
/**
 * Página 404.
 *
 * @package Grupo_Insights
 */

get_header();
?>
<section class="section">
	<div class="container">
		<div class="empty-state">
			<span class="u-eyebrow" style="justify-content:center;"><?php esc_html_e( 'Erro 404', 'grupo-insights' ); ?></span>
			<h1 style="font-size:clamp(40px,6vw,84px);margin:14px 0;color:var(--color-primary);">404</h1>
			<h2><?php esc_html_e( 'Essa página saiu de rota', 'grupo-insights' ); ?></h2>
			<p><?php esc_html_e( 'O conteúdo que você procura não existe ou foi movido. Que tal voltar para os insights mais recentes?', 'grupo-insights' ); ?></p>
			<div style="max-width:420px;margin:20px auto 0;">
				<?php get_search_form(); ?>
			</div>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary" style="margin-top:24px;"><?php esc_html_e( 'Voltar para a home', 'grupo-insights' ); ?></a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
