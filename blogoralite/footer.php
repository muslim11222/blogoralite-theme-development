<footer id="footer">  
    <div class="footer-inner">
        <p>
            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved
            | Theme by: <?php
                // Translation-ready, safe license link
                printf(
                    /* translators: 1: License URL */
                    esc_html__( 'Licensed under %s', 'blogoralite' ),
                    '<a href="' . esc_url( 'https://www.gnu.org/licenses/gpl-2.0.html' ) . '">GPL v2 or later</a>'
                );
            ?>
        </p>
    </div>
</footer>
