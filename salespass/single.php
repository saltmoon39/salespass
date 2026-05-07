<?php get_header();?>
<article>
    <div class="inner article-inner">
         <h1 class="article-title"><?php the_title();?></h1>
    <time class="article-date"><?php echo get_the_date('Y.n.j') ;?></time>
    <div class="article-thumbnail">
        <?php if (has_post_thumbnail()) : ?>
          <?php the_post_thumbnail('large'); ?>
        <?php endif; ?>
      </div>
    <div class="article-content"><?php the_content(); ?></div>
    <div class="pager">

  <div class="prev">
    <?php if (get_previous_post()) : ?>
    <?php previous_post_link('%link', '← 前の記事'); ?>
    <?php endif; ?>
  </div>

  <div class="next">
    <?php if (get_next_post()) : ?>
    <?php next_post_link('%link', '次の記事 →'); ?>
    <?php endif; ?>
  </div>

</div>
     <a href="<?php echo esc_url(home_url('/news/')); ?>" class="cta news-cta"
        ><span class="text">back</span><span class="dot"></span
      ></a>
       </div>
</article>


<?php get_footer();?>