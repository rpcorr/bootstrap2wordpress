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
			'default'           => '<strong>Want to save 20% on the course?</strong> Enter your email and we\'ll send you the discount code!',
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

	$wp_customize->selective_refresh->add_partial(
		'b2w_subscribe_text',
		array(
			'selector'        => '.subscribe-bar .col-sm-6:first-child',
			'render_callback' => function () {
				return wp_kses_post( get_theme_mod( 'b2w_subscribe_text' ) );
			},
		)
	);

	$wp_customize->add_setting(
		'subscribe_form',
		array(
			'default'           => '<form class="" action="index.html" method="post"><div class="row"><div class="col-lg-8"><input type="text" name="email" value="" /></div><div class="col-lg-4"><button type="button" class="btn btn-invert m-0">Subscribe</button></div></div></form>',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'subscribe_form',
		array(
			'label'       => __( 'Subscribe Form HTML', 'bootstrap2wordpress' ),
			'description' => __( 'Please enter HTML code here for your opt-in form.', 'bootstrap2wordpress' ),
			'section'     => 'b2w_subscribe_section',
			'language'	  => 'html'
		)
	);

	$wp_customize->selective_refresh->add_partial(
		'subscribe_form',
		array(
			'selector'        => '.subscribe-bar .col-sm-6:last-child',
			'render_callback' => function () {
				return wp_kses_post( get_theme_mod( 'subscribe_form' ) );
			},
		)
	);

	/**
	 * Footer Section
	 */
	$wp_customize->add_section(
		'b2w_footer_section',
		array(
			'title'    => __( 'Footer', 'bootstrap2wordpress' ),
			'description' => __( 'This is the footer section', 'bootstrap2wordpress'),
			'priority' => 50,
			'panel'    => 'b2w_theme_options',
		)
	);

	$wp_customize->add_setting(
		'b2w_footer_text',
		array(
			'default'           => 'Copyright Ronan Corr Web Agency',
			'sanitize_callback' => 'wp_kses_post',
			'transport'			=> 'postMessage'
		)
	);

	$wp_customize->add_control(
		'b2w_footer_text',
		array(
			'label'   => esc_html__( 'Footer Copyright Text', 'bootstrap2wordpress' ),
			'section' => 'b2w_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->selective_refresh->add_partial(
		'b2w_footer_text',
		array(
			'selector'        => '.copyright',
			'render_callback' => function () {
				return get_theme_mod( 'b2w_footer_text' );
			},
		)
	);
}

add_action( 'customize_register', 'b2w_customize_register' );