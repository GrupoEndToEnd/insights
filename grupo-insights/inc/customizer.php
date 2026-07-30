<?php
/**
 * Personalizador (Customizer) do tema Grupo Insights.
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function grupo_insights_customize_register( $wp_customize ) {

	/* Cores da marca ------------------------------------------------- */
	$wp_customize->add_section(
		'grupo_colors',
		array(
			'title'    => __( 'Cores da marca', 'grupo-insights' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'grupo_primary_color',
		array(
			'default'           => '#ff4500',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'grupo_primary_color',
			array(
				'label'       => __( 'Cor primária', 'grupo-insights' ),
				'description' => __( 'Usada em botões, links, tags e destaques.', 'grupo-insights' ),
				'section'     => 'grupo_colors',
			)
		)
	);

	$wp_customize->add_setting(
		'grupo_accent_color',
		array(
			'default'           => '#2c2c2a',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'grupo_accent_color',
			array(
				'label'       => __( 'Cor de contraste', 'grupo-insights' ),
				'description' => __( 'Usada em detalhes, traços e sombras gráficas (recomendado: um tom escuro).', 'grupo-insights' ),
				'section'     => 'grupo_colors',
			)
		)
	);

	/* Hero da home ----------------------------------------------------- */
	$wp_customize->add_section(
		'grupo_hero',
		array(
			'title'    => __( 'Hero da página inicial', 'grupo-insights' ),
			'priority' => 31,
		)
	);

	$wp_customize->add_setting(
		'grupo_hero_eyebrow',
		array(
			'default'           => __( 'Blog corporativo', 'grupo-insights' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'grupo_hero_eyebrow',
		array(
			'label'   => __( 'Selo pequeno acima do título', 'grupo-insights' ),
			'section' => 'grupo_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'grupo_hero_title',
		array(
			'default'           => __( 'Insights que movem o Grupo End to End', 'grupo-insights' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'grupo_hero_title',
		array(
			'label'   => __( 'Título principal', 'grupo-insights' ),
			'section' => 'grupo_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'grupo_hero_subtitle',
		array(
			'default'           => __( 'Análises, bastidores e novidades sobre tecnologia, operações e as pessoas que fazem o Grupo End to End acontecer.', 'grupo-insights' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'grupo_hero_subtitle',
		array(
			'label'   => __( 'Subtítulo', 'grupo-insights' ),
			'section' => 'grupo_hero',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'grupo_hero_cta_text',
		array(
			'default'           => __( 'Falar com a gente', 'grupo-insights' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'grupo_hero_cta_text',
		array(
			'label'   => __( 'Texto do botão de destaque', 'grupo-insights' ),
			'section' => 'grupo_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'grupo_hero_cta_url',
		array(
			'default'           => 'https://grupoendtoend.com.br/',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'grupo_hero_cta_url',
		array(
			'label'   => __( 'Link do botão de destaque', 'grupo-insights' ),
			'section' => 'grupo_hero',
			'type'    => 'url',
		)
	);

	/* Redes sociais ------------------------------------------------------ */
	$wp_customize->add_section(
		'grupo_social',
		array(
			'title'    => __( 'Redes sociais', 'grupo-insights' ),
			'priority' => 32,
		)
	);

	$networks = array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
	);

	foreach ( $networks as $key => $label ) {
		$wp_customize->add_setting(
			"grupo_social_{$key}",
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			"grupo_social_{$key}",
			array(
				'label'   => sprintf( __( 'URL do %s', 'grupo-insights' ), $label ),
				'section' => 'grupo_social',
				'type'    => 'url',
			)
		);
	}

	/* Rodapé --------------------------------------------------------- */
	$wp_customize->add_section(
		'grupo_footer',
		array(
			'title'    => __( 'Rodapé', 'grupo-insights' ),
			'priority' => 33,
		)
	);

	$wp_customize->add_setting(
		'grupo_footer_about',
		array(
			'default'           => __( 'O Grupo End to End conecta tecnologia, pessoas e processos para transformar operações de ponta a ponta.', 'grupo-insights' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'grupo_footer_about',
		array(
			'label'   => __( 'Texto sobre a empresa', 'grupo-insights' ),
			'section' => 'grupo_footer',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'grupo_footer_site_url',
		array(
			'default'           => 'https://grupoendtoend.com.br/',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'grupo_footer_site_url',
		array(
			'label'   => __( 'URL do site institucional', 'grupo-insights' ),
			'section' => 'grupo_footer',
			'type'    => 'url',
		)
	);
}
add_action( 'customize_register', 'grupo_insights_customize_register' );
