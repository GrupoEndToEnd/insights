<?php
/**
 * Estado vazio (nenhum post encontrado).
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="empty-state">
	<svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto;">
		<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
	</svg>
	<h2><?php esc_html_e( 'Nenhum post encontrado', 'grupo-insights' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p><?php printf( esc_html__( 'Não encontramos resultados para "%s". Tente outros termos.', 'grupo-insights' ), esc_html( get_search_query() ) ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Ainda não há posts publicados por aqui. Volte em breve!', 'grupo-insights' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'Voltar para a home', 'grupo-insights' ); ?></a>
	<?php endif; ?>
</div>
