   <footer>
      <div class="inner">
        <ul class="footer-main">
          <li class="footer-img">
            <img src="<?php echo get_template_directory_uri()?>/images/white_logo.webp" alt="salespass" />
          </li>
          <li>
            <ul class="footer-sitemap">
              <li class="sitemap-title">SITE MAP</li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
              <li><a href="<?php echo esc_url(home_url('/service/')); ?>">Service</a></li>
              <li><a href="<?php echo esc_url(home_url('/partners/')); ?>">Partners</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
              <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
            </ul>
          </li>
          <li>
            <ul class="footer-address">
              <li class="sitemap-title">ADDRESS</li>
              <li>〒142-0041</li>
              <li>東京都品川区戸越５丁目４−３ アズ品川ビル4F</li>
              <li><a href="tel:080-7359-9407">080-7359-9407</a></li>
              <li>
                <a href="mailto:itaru-hatano@syamaru.com"
                  >itaru-hatano@syamaru.com</a
                >
              </li>
            </ul>
          </li>
        </ul>
        <p class="footer-copy">&copy;SalesPass 2023</p>
      </div>
    </footer>
    <?php wp_footer() ;?>
  </body>
</html>