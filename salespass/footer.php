   <footer>
      <div class="inner">
        <ul class="footer-main">
          <li class="footer-img">
            <img src="<?php echo get_template_directory_uri()?>/images/white_logo.webp" alt="株式会社SalesPass（セールスパス）" />
          </li>
          <li>
            <ul class="footer-sitemap">
              <li class="sitemap-title">SITE MAP</li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
              <li><a href="<?php echo esc_url(home_url('/service/')); ?>">Service</a></li>
              <!-- <li><a href="<?php echo esc_url(home_url('/partners/')); ?>">Partners</a></li> -->
              <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
              <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
            </ul>
          </li>
          <li>
            <ul class="footer-address">
              <li class="sitemap-title">ADDRESS</li>
              <?php 
                 $about_id = 15; 
                 $address = get_field('company_address', $about_id);
                 $tel     = get_field('company_tel', $about_id);
               ?>
              <li><?php echo $address; ?></li>
              <li><a href="tel:<?php echo str_replace('-', '', $tel); ?>"><?php echo $tel; ?></a></li>
              <li>
                <a href="mailto:itaru-hatano@salespass.co.jp">itaru-hatano@salespass.co.jp</a>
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