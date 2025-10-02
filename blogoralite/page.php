<?php get_header(); ?>
  <!-- BEGIN body -->
  <div id="body">
    <!-- BEGIN content -->
    <div id="content">
      <div class="buffer">

        <?php 
          while(have_posts()) : the_post();

          
        ?>
        <!-- begin post -->
        <div class="post2">
          <h1><?php the_title(); ?></h1>
          <p><?php the_content(); ?></p>

          <?php
          wp_link_pages( array(
               'before' => '<div class="page-links">' . __( 'Pages:', 'blogoralite' ),
               'after'  => '</div>',
          ) );
          ?>
        </div>
        <!-- end post -->
        <?php 
         
        endwhile;?>
      </div>
    </div>
    <!-- END content -->
  </div>
  <!-- END body -->
  <!-- BEGIN footer -->
  <?php get_footer(); ?>
  <!-- END footer -->
</div>
<!-- END wrapper -->

<?php wp_footer(); ?>
</body>
</html>
