<?php
/**
 * Integração com o Polylang para conteúdo editável via Customizer.
 *
 * Menus, categorias, posts e páginas já são multilíngues nativamente pelo
 * Polylang. Os textos abaixo, porém, vêm de theme_mods (Aparência >
 * Personalizar) e são um valor único no banco — sem isso, o mesmo texto em
 * português apareceria em todos os idiomas. Aqui eles são registrados como
 * "strings traduzíveis" (Idiomas > Tradução de strings) para que cada
 * idioma tenha seu próprio texto.
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lista dos theme_mods traduzíveis: nome do campo => [ theme_mod, valor
 * padrão, multilinha? ].
 */
function grupo_insights_translatable_mods() {
	return array(
		'grupo_hero_eyebrow'  => array(
			__( 'Selo do hero', 'grupo-insights' ),
			__( 'Blog corporativo', 'grupo-insights' ),
			false,
		),
		'grupo_hero_title'    => array(
			__( 'Título do hero', 'grupo-insights' ),
			__( 'Insights que movem o Grupo End to End', 'grupo-insights' ),
			false,
		),
		'grupo_hero_subtitle' => array(
			__( 'Subtítulo do hero', 'grupo-insights' ),
			__( 'Análises, bastidores e novidades sobre tecnologia, operações e as pessoas que fazem o Grupo End to End acontecer.', 'grupo-insights' ),
			true,
		),
		'grupo_hero_cta_text' => array(
			__( 'Texto do botão de destaque (hero)', 'grupo-insights' ),
			__( 'Falar com a gente', 'grupo-insights' ),
			false,
		),
		'grupo_footer_about'  => array(
			__( 'Texto sobre a empresa (rodapé)', 'grupo-insights' ),
			__( 'O Grupo End to End conecta tecnologia, pessoas e processos para transformar operações de ponta a ponta.', 'grupo-insights' ),
			true,
		),
	);
}

/**
 * Registra cada theme_mod acima no Polylang (Idiomas > Tradução de strings).
 * Sem o Polylang ativo, esta função não faz nada.
 */
function grupo_insights_register_translatable_strings() {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}

	foreach ( grupo_insights_translatable_mods() as $mod_name => $config ) {
		list( $label, $default, $multiline ) = $config;
		$value                               = get_theme_mod( $mod_name, $default );

		if ( is_string( $value ) && '' !== $value ) {
			pll_register_string( $label, $value, 'Grupo Insights', $multiline );
		}
	}
}
add_action( 'init', 'grupo_insights_register_translatable_strings' );

/**
 * Busca um theme_mod já traduzido para o idioma atual (quando o Polylang
 * estiver ativo). Use esta função nos templates em vez de get_theme_mod()
 * direto para qualquer texto editável pelo Customizer.
 *
 * @param string $mod_name Nome do theme_mod.
 * @param string $default  Valor padrão (idealmente já envolvido em __()).
 */
function grupo_insights_theme_mod( $mod_name, $default = '' ) {
	$value = get_theme_mod( $mod_name, $default );

	if ( function_exists( 'pll__' ) && is_string( $value ) && '' !== $value ) {
		return pll__( $value );
	}

	return $value;
}
