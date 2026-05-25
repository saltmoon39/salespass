<?php get_header() ;?>
    <section class="under-top">
      <div class="under-inner">
        <h1><?php the_title();?></h1>
        <p>取引先企業</p>
      </div>
    </section>
    <section class="partners">
      <div class="partners-inner">
        <ul>
          <?php
          $args = array(
              'post_type' => 'partners', 
              'posts_per_page' => -1,    
              'orderby' => 'menu_order', 
              'order' => 'ASC'           
          );
          $query = new WP_Query($args);
          ?>

          <?php if ($query->have_posts()) : ?>
            <?php while ($query->have_posts()) : $query->the_post(); ?>
              <li>
                <?php if (has_post_thumbnail()) : ?>
                  <?php 
                    the_post_thumbnail('medium'); 
                  ?>
                <?php else : ?>
                  <span><?php the_title(); ?></span>
                <?php endif; ?>
              </li>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          <?php else : ?>
            <p>取引先はまだ登録されていません。</p>
          <?php endif; ?>
        </ul>
      </div>
    </section>
<?php get_template_part('parts/contact-section'); ?>
<?php get_footer() ;?>
