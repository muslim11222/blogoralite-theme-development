<div id="comments" class="comments-area">

    <?php if ( have_comments() ) : ?>
        <h3 class="comments-title">
            <?php
                $comments_number = get_comments_number();
                if ( 1 === $comments_number ) {
                    echo 'One Comment';
                } else {
                    echo $comments_number . ' Comments';
                }
            ?>
        </h3>

        <ol class="comment-list">
            <?php
                wp_list_comments( array(
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 30,
                ) );
            ?>
        </ol>

        <?php
            // Comment pagination
            the_comments_navigation();
        ?>

    <?php endif; ?>

    <?php
        // Comment form
        comment_form();
    ?>

</div>
