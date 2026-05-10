    <footer>
      <div class="footer-calltoaction text-center">
        <div class="container">
          <div class="row">
            <div class="col-md-8 offset-md-2 overflow-hidden">
              <p class="sub-title"><?php echo esc_html( get_theme_mod( 'b2w_cta_pre_heading', 'Join the course' ) ); ?></p>
              <h2><?php echo esc_html( get_theme_mod( 'b2w_cta_heading', 'Bootstrap to WordPress 2.0' ) ); ?></h2>
              <p>
                <?php echo wp_kses_post( get_theme_mod( 'b2w_cta_text', 'Learn how to design and build custom, beautiful &amp; responsive
                WordPress websites and themes for beginners in 2023 and beyond!' ) ); ?>
                
              </p>
              <a href="#" class="btn btn-primary"><?php echo esc_html( get_theme_mod( 'b2w_cta_button_text', 'Join Now' ) ); ?>  -&gt;</a>
            </div>
          </div>
        </div>
      </div>

      <div class="copyright text-center">
        <p>&copy; <?php echo wp_kses_post( get_theme_mod( 'b2w_footer_text', 'Copyright Ronan Corr Web Agency' ) ); ?></p>
      </div>
    </footer>

    <?php wp_footer(); ?>
  </body>
</html>
