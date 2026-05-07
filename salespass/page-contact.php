<?php get_header() ;?>
    <section class="under-top">
      <div class="under-inner">
        <h1><?php the_title();?></h1>
        <p>お問い合わせ</p>
      </div>
    </section>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <section class="news-contact">
      <p>まずはお気軽にお問い合わせください。</p>
      <p>アプリからのお問い合わせも受付ております。</p>
      <?php the_content(); ?>
      <p>日程調整はこちら</p>
      <a
        href="https://b-book.run/@itaru-hatano-5b968387a0837396_a4c23e"
        class="cta appointment-cta"
        ><span class="text">appointment</span><span class="dot"></span
      ></a>
    </section>
    <?php endwhile; endif; ?>
<?php get_footer() ;?>
