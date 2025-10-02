<!DOCTYPE <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
     <?php wp_body_open(); ?>
<!-- BEGIN wrapper -->
<div id="wrapper">
  <!-- BEGIN header -->
  <div id="header">
    <div class="buffer">
      <div class="buffer">
        <!-- WordPress Menu -->
            <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary_menu',
                    'container'      => 'ul',
                    'menu_class'     => 'main-menu',
                ) );
            ?>

        <!-- WordPress Search Form -->
            <?php get_search_form(); ?>
      </div>
    </div>
  </div>
  <!-- END header -->