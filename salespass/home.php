<?php get_header() ;?>
    <section class="under-top">
      <div class="under-inner">
        <h1>News</h1>
        <p>お知らせ</p>
      </div>
    </section>
    <article class="news news-under">
      <div class="inner news-inner">
        <ul class="news-ul">
           <?php if(have_posts()) :?>
          <?php while(have_posts()) : the_post() ;?>
          <li class="news-content">
            <a href="<?php the_permalink();?>">
              <span class="news-date"><?php echo get_the_date('Y.n.j') ;?></span>
              <span class="news-title"><?php the_title() ;?></span>
              <span class="arrow"><span class="arrow-inner">→</span></span>
            </a>
          </li>
          <?php endwhile;?>
          <?php endif;?>
        </ul>
      </div>
      <?php
the_posts_pagination(array(
  'mid_size' => 2,
  'prev_text' => '←',
  'next_text' => '→',
));
?>
    </article>
<?php get_template_part('parts/contact-section'); ?>
 <?php get_footer() ;?>
