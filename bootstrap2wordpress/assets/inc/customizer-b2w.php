<?php
/**
 * Theme Customizer Settings
 */

function b2w_customize_register( $wp_customize ) {

	/**
	 * B2W Theme Options Panel
	 */
	$wp_customize->add_panel(
		'b2w_theme_options',
		array(
			'title'       => __( 'B2W Theme Options', 'bootstrap2wordpress' ),
			'description' => __( 'Customize theme settings and homepage sections.', 'bootstrap2wordpress' ),
			'priority'    => 10,
		)
	);

	/**
	 * Subscribe Bar Section
	 */
	$wp_customize->add_section(
		'b2w_subscribe_section',
		array(
			'title'    => __( 'Subscribe Bar', 'bootstrap2wordpress' ),
			'description' => __( 'This is the subscribe bar', 'bootstrap2wordpress'),
			'priority' => 40,
			'panel'    => 'b2w_theme_options',
		)
	);

	/**
	 * Subscribe Text Setting
	 */
	$wp_customize->add_setting(
		'b2w_subscribe_text',
		array(
			'default'           => '<p><strong>Want to save 20% on the course?</strong> Enter your email and we\'ll send you the discount code!</p>',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'refresh',
		)
	);

	/**
	 * Subscribe Text Control (Textarea)
	 */
	$wp_customize->add_control(
		'b2w_subscribe_text',
		array(
			'label'   => __( 'Subscribe Bar Text', 'bootstrap2wordpress' ),
			'section' => 'b2w_subscribe_section',
			'type'    => 'textarea',
		)
	);

}

add_action( 'customize_register', 'b2w_customize_register' );