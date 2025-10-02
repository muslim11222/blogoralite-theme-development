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
        <div class="post">
          <h2><a href="#"><?php the_category('  '); ?></a></h2>
          <p class="date"><a href="#"><?php the_author(); ?></a> on <?php the_time('d F, Y') ?> | <a href="#"><?php comments_number(); ?></a></p>
          <div class="thumb">
            <a href="#">
              <img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id($post->ID)); ?>"/>
            </a>
          </div>
          <p><?php echo wp_trim_words(get_the_content(), 20,'.....') ?></p>
          <a class="readmore" href="<?php the_permalink(); ?>">Read More</a> 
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

