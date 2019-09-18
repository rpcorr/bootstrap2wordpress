<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Bootstrap_to_WordPress
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="profile" href="https://gmpg.org/xfn/11">


        <!-- Bootstrap Core CSS -->
        <link href="<?php bloginfo( 'stylesheet_directory' ); ?>/assets/css/bootstrap.min.css" rel="stylesheet">

        <!-- FontAwesome Icons-->
        <link href="<?php bloginfo( 'stylesheet_directory' ); ?>/assets/css/font-awesome/css/font-awesome.min.css"
            rel="stylesheet">

        <!-- Google Fonts-->
        <link href="https://fonts.googleapis.com/css?family=Raleway:400,700&display=swap" rel="stylesheet">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        <?php wp_head(); ?>

        <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
      	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    	<![endif]-->
    </head>

    <body <?php body_class(); ?>>
        <div id=" page" class="site">
            <a class="skip-link screen-reader-text"
                href="#content"><?php esc_html_e( 'Skip to content', 'bootstrap2wordpress' ); ?></a>

            <!-- HEADER
        	========================================== -->
            <header class="site-header" role="banner">

                <!-- NAV BAR
				========================================== -->
                <div class="navbar-wrapper">

                    <div class="navbar navbar-inverse navbar-fixed-top" role="navigation">

                        <div class="container">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle" data-toggle="collapse"
                                    data-target=".navbar-collapse">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                                <!-- navbar-toggle makes the menu responsive -->
                                <a href="<?php echo home_url(); ?>" class="navbar-brand"><img
                                        src="<?php bloginfo( 'stylesheet_directory' ); ?>/assets/img/logo.png"
                                        alt="Bootstrap to WordPress"></a>
                            </div><!-- navbar-header -->

                            <?php
				wp_nav_menu( array (
				
				'theme_location' 	=> 'menu-1',
				'container' 		=> 'nav',
				'container_class' 	=> 'navbar-collapse collapse',
				'menu_class' 		=> 'nav navbar-nav navbar-right'
				
			 )); 
			?>
                        </div><!-- container -->
                    </div><!-- navbar -->

                </div><!-- navbar-wrapper -->

            </header>


            <div id="content" class="site-content">