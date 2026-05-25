<!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <?php wp_head() ;?>
  </head>
<body>
  <div class="cursor"></div>
  <div class="cursor-follower"></div>

  <?php if (is_front_page()) : ?>
    <div id="opening">
      <div class="opening-inner">
        <h1 class="opening-logo">
          <img src="<?php echo get_template_directory_uri(); ?>/images/white_logo.webp" alt="株式会社SalesPass（セールスパス）" />
        </h1>
      </div>
    </div>
  <?php endif; ?>
    <header class="header" data-aos="fade-down">
      <div class="header-inner">
        <div class="logo">
          <a href="<?php echo esc_url(home_url('/')); ?>"
            ><img src="<?php echo get_template_directory_uri()?>/images/logo.webp" alt="株式会社SalesPass（セールスパス）"
          /></a>
        </div>
        <nav class="nav">
          <ul>
            <li><a href="<?php echo esc_url(home_url('/service/')); ?>">Service</a></li>
            <!-- <li><a href="<?php echo esc_url(home_url('/partners/')); ?>">Partners</a></li> -->
            <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
            <li><a href="<?php echo esc_url(home_url('/news/')); ?>">News</a></li>
            <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
          </ul>
        </nav>
        <!-- ハンバーガー -->
        <div class="hamburger" id="hamburger">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>

      <!-- SPメニュー -->
      <div class="sp-menu" id="spMenu">
        <ul>
          <li><a href="<?php echo esc_url(home_url('/service/')); ?>">Service</a></li>
          <!-- <li><a href="<?php echo esc_url(home_url('/partners/')); ?>">Partners</a></li> -->
          <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
          <li><a href="<?php echo esc_url(home_url('/news/')); ?>">News</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        </ul>
      </div>
    </header>