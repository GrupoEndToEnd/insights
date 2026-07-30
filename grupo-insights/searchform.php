<?php
/**
 * Formulário de busca customizado.
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="search-field"><?php esc_html_e( 'Buscar por', 'grupo-insights' ); ?></label>
	<input type="search" id="search-field" name="s" placeholder="<?php esc_attr_e( 'Buscar posts, temas, categorias…', 'grupo-insights' ); ?>" value="<?php echo get_search_query(); ?>">
	<button type="submit" class="btn btn--primary">
		<?php esc_html_e( 'Buscar', 'grupo-insights' ); ?>
	</button>
</form>
