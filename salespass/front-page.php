<?php get_header() ;?>
    <section class="top">
      <div class="wave-wrap">
        <svg
          class="svg-animate"
          viewBox="0 0 1440 400"
          xmlns="http://www.w3.org/2000/svg"
        >
          <defs>
            <linearGradient
              id="lineGradientBig"
              x1="0%"
              y1="0%"
              x2="100%"
              y2="0%"
            >
              <stop offset="0%" stop-color="#020617" />
              <stop offset="35%" stop-color="#60a5fa" />
              <stop offset="65%" stop-color="#1e3a8a" />
              <stop offset="100%" stop-color="#020617" />
            </linearGradient>
            <mask id="reveal1" maskUnits="userSpaceOnUse">
              <rect class="maskRect" width="0" height="400" fill="white" />
            </mask>
          </defs>
          <g mask="url(#reveal1)">
            <path
              d="M0,200 
         C300,0 600,400 900,200 
         C1200,0 1440,200 1440,200"
              fill="none"
              stroke="url(#lineGradientBig)"
              stroke-width="140"
              stroke-linecap="round"
            />
          </g>
        </svg>
      </div>
      <h1 class="fv-text" data-aos="fade-up">
        <span>赤字はクビ、</span><span>黒字は継続</span><br />
        <span>最終利益に直結する</span><span>営業支援を。</span>
      </h1>
      <span class="top-bg" data-aos="fade-up"
        ><span class="top-text" data-aos="fade-up">
          Sales support that directly drives final profit—termination if in the
          red, continuation if in the black.
        </span></span
      >
    </section>
    <section class="top-under">
      <div class="bg-text-slider">
        <ul>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
        </ul>
        <ul>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
          <li>Sales Pass</li>
        </ul>
      </div>
    </section>
    <section class="servise">
      <div class="inner servise-inner">
        <div class="title-common title-center">
          <p class="text anim-text">
            <span>S</span><span>e</span><span>r</span><span>v</span
            ><span>i</span><span>c</span><span>e</span>
          </p>
          <h2 class="anim-text">
            <span>事</span><span>業</span><span>紹</span><span>介</span>
          </h2>
        </div>
        <div class="servise-item anim-img" data-aos="fade-up">
          <div class="servise-image anim-img-inner">
            <img src="<?php echo get_template_directory_uri()?>/images/salespass_1.webp" alt="salespass servise" />
            <div class="mask"></div>
          </div>
          <div class="servise-content">
            <div class="servise-content-inner">
              <span class="servise-title-jp">営業代行事業</span>
              <h3 class="servise-title-en">Sales Pass</h3>
              <p>
                【賢い事から泥臭い事まで】<br />戦略立案（コンサル）だけで終わらず、仮説を自社で実行まで行います。現場の泥臭さと賢いコンサルを両軸で実証してから、貴社、正社員へ内製化支援致します。
              </p>
              <a href="<?php echo esc_url(home_url('/service/')); ?>" class="cta servise-cta"
                ><span class="text">View More</span><span class="dot"></span
              ></a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="ribbon">
      <svg
        class="svg-animate reverse"
        width="100%"
        height="auto"
        viewBox="0 0 1000 260"
        preserveAspectRatio="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <defs>
          <linearGradient id="metalHero" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#020617" />
            <stop offset="25%" stop-color="#1e40af" />
            <stop offset="50%" stop-color="#93c5fd" />
            <stop offset="75%" stop-color="#1e40af" />
            <stop offset="100%" stop-color="#020617" />
          </linearGradient>

          <mask id="reveal2">
            <rect class="maskRect" width="0" height="260" fill="white" />
          </mask>
        </defs>

        <g mask="url(#reveal2)">
          <path
            d="
        M0 150
        C300 20, 700 240, 1000 150
        L1000 90
        C700 180, 300 -10, 0 90
        Z
      "
            fill="url(#metalHero)"
          />
        </g>
      </svg>
    </section>
    <section class="partners">
      <div class="title-common title-center">
        <p class="anim-text">
          <span>P</span><span>a</span><span>r</span><span>t</span><span>n</span
          ><span>e</span><span>r</span><span>s</span>
        </p>
        <h2 class="anim-text">
          <span>取</span><span>引</span><span>先</span><span>企</span
          ><span>業</span>
        </h2>
      </div>
      <div class="partners-bg-text-slider">
        <ul>
          <li>
            <a href="https://zeku.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/zeku_logo.webp" alt="zeku"
            /></a>
          </li>
          <li>
            <a href="https://robotstart.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/robotstart_logo.webp" alt="robotstart"
            /></a>
          </li>
          <li>
            <a href="https://optage.co.jp/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/optage_logo.webp" alt="optage"
            /></a>
          </li>
          <li>
            <a href="https://cas.softbank.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/sbcands_logo.webp" alt="cas"
            /></a>
          </li>
          <li>
            <a href="https://pasona-jobhub.co.jp/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/pasonajobhub_logo.webp" alt="pasona"
            /></a>
          </li>
          <li>
            <a href="https://www.acejimki.co.jp/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/acejimki_logo.webp" alt="acejimki"
            /></a>
          </li>
          <li>
            <a href="https://www.takasui.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/takasui_logo.webp" alt="takusui"
            /></a>
          </li>
          <li>
            <a href="https://willows.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/willows_logo.webp" alt="willows"
            /></a>
          </li>
          <li>
            <a href="https://connecto-data.com/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/connectodata_logo.webp" alt="connecto"
            /></a>
          </li>
          <li>
            <a href="https://www.cybernet.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/cybernet_logo.webp" alt="cybernet"
            /></a>
          </li>
          <li>
            <a href="https://www.informetis.com/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/informetis_logo.webp" alt="informetis"
            /></a>
          </li>
          <li>
            <a href="https://reabroad.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/reabroad_logo.webp" alt="readroad"
            /></a>
          </li>
          <li>
            <a href="https://buzzsp.net/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/bs_logo.webp" alt="buzzsp"
            /></a>
          </li>
          <li>
            <a href="https://neo-work.net/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/nw_logo.webp" alt="neowork"
            /></a>
          </li>
        </ul>
        <ul>
          <li>
            <a href="https://zeku.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/zeku_logo.webp" alt="zeku"
            /></a>
          </li>
          <li>
            <a href="https://robotstart.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/robotstart_logo.webp" alt="robotstart"
            /></a>
          </li>
          <li>
            <a href="https://optage.co.jp/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/optage_logo.webp" alt="optage"
            /></a>
          </li>
          <li>
            <a href="https://cas.softbank.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/sbcands_logo.webp" alt="cas"
            /></a>
          </li>
          <li>
            <a href="https://pasona-jobhub.co.jp/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/pasonajobhub_logo.webp" alt="pasona"
            /></a>
          </li>
          <li>
            <a href="https://www.acejimki.co.jp/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/acejimki_logo.webp" alt="acejimki"
            /></a>
          </li>
          <li>
            <a href="https://www.takasui.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/takasui_logo.webp" alt="takasui"
            /></a>
          </li>
          <li>
            <a href="https://willows.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/willows_logo.webp" alt="willows"
            /></a>
          </li>
          <li>
            <a href="https://connecto-data.com/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/connectodata_logo.webp" alt="connecto"
            /></a>
          </li>
          <li> 
            <a href="https://www.cybernet.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/cybernet_logo.webp" alt="cybernet"
            /></a>
          </li>
          <li>
            <a href="https://www.informetis.com/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/informetis_logo.webp" alt="informetis"
            /></a>
          </li>
          <li>
            <a href="https://reabroad.co.jp" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/reabroad_logo.webp" alt="reabroad"
            /></a>
          </li>
          <li>
            <a href="https://buzzsp.net/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/bs_logo.webp" alt="buzzsp"
            /></a>
          </li>
          <li>
            <a href="https://neo-work.net/" target="_blank" rel="noopener noreferrer"
              ><img src="<?php echo get_template_directory_uri()?>/images/nw_logo.webp" alt="neowork"
            /></a>
          </li>
        </ul>
      </div>
      <a href="<?php echo esc_url(home_url('/partners/')); ?>" class="cta partner-cta"
        ><span class="text">View More</span><span class="dot"></span
      ></a>
    </section>
    <section class="policy">
      <div class="inner">
        <div class="title-local title-center">
          <p class="anim-text">
            <span>A</span><span>b</span><span>o</span><span>u</span
            ><span>t</span>
          </p>
          <h2 class="anim-text">
            <span>会</span><span>社</span><span>概</span><span>要</span>
          </h2>
        </div>
        <p class="policy-text">
          <span>「月収50万円以上利益を上げられる人材を増やす」</span
          ><span>弊社は、事業を通じて、働く会社や場所にとらわれず、</span
          ><span
            >地方で稼げる人材の育成を推進することを理念に掲げております。</span
          ><span
            >月収50万円は、一般的に家庭を築くために必要な水準であると定義しています。</span
          ><span>弊社は、メンバーの月収を50万円以上に引き上げ、</span>
          <span>その人材が地方で生活できる状態を実現することを目指します。</span
          ><span
            >同時に、弊社の人材を通じて、クライアントに対しても月50万円以上の利益を創出できる体制を構築します。</span
          ><span
            >この理念のもと事業を拡大していくことで、地方の法人および個人の経済的自立を促進し、</span
          ><span>ひいては日本全体の国力向上につながると考えております。</span
          ><span
            >また、地方にこだわる理由は、明確な介在価値があるためです。</span
          ><span
            >地方には魅力を感じているものの、「仕事がない」「年収が下がる」といった理由で</span
          >
          <span>移住や定住を断念するケースが多く存在します。</span>
          <span
            >これらの課題に対し、弊社の事業を通じて解決できると考えております。</span
          >
        </p>
      </div>
    </section>
    <section class="leadership">
      <div class="inner leadership-inner2">
        <div class="leadership-inner">
          <div class="leadership-item">
            <div class="leadership-name">
              <p class="leadership-title"><span>代表取締役</span></p>
              <p class="leadername"><span>波田野達</span></p>
            </div>
            <div class="leadership-image" data-aos="fade-up">
              <img src="<?php echo get_template_directory_uri()?>/images/watano_sama.webp" alt="watano" />
            </div>
            <div class="leadership-text" data-aos="fade-up">
              <p>
                東証プライム上場企業にて営業領域の実務を体系的に掌握後、営業代行事業を立ち上げる。
                「赤字なら解約、黒字なら継続」というシンプルな原則のもと、クライアントの利益創出に直結する営業支援を提供。
                その結果、事業は連続年商300％成長を継続達成。
                【賢さと泥臭さ】【感情と合理】の双方をバランスを保つ営業理論に基づき、再現性のある営業組織の構築を強みとする。
              </p>
            </div>
          </div>
          <a href="<?php echo esc_url(home_url('/about/')); ?>" class="cta policy-cta"
            ><span class="text">View More</span><span class="dot"></span
          ></a>
        </div>
      </div>
    </section>
    <section>
      <svg
        class="svg-animate"
        width="100%"
        height="auto"
        viewBox="0 0 1000 220"
        preserveAspectRatio="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <defs>
          <linearGradient id="metalBase" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#020617" />
            <stop offset="25%" stop-color="#1e40af" />
            <stop offset="50%" stop-color="#93c5fd" />
            <stop offset="75%" stop-color="#1e40af" />
            <stop offset="100%" stop-color="#020617" />
          </linearGradient>
          <mask id="reveal3">
            <rect class="maskRect" width="0" height="220" fill="white" />
          </mask>
        </defs>

        <!-- メイン -->
        <g mask="url(#reveal3)">
          <path
            d="
    M0 110
    C300 240, 700 20, 1000 110
    L1000 170
    C700 80, 300 270, 0 170
    Z
  "
            fill="url(#metalBase)"
          />
        </g>
      </svg>
    </section>
    <article class="news">
      <div class="inner news-inner">
        <div class="title-common title-left">
          <p class="anim-text">
            <span>N</span><span>e</span><span>w</span><span>s</span>
          </p>
          <h2 class="anim-text">
            <span>ニ</span><span>ュ</span><span>ー</span><span>ス</span>
          </h2>
        </div>
        <ul class="news-ul" data-aos="fade-up">
          <?php $args = array(
            'post_type' => 'post',
            'category_name' => 'news',
            'post_per_page' => '3',
          );?>
          <?php $posts = get_posts($args);?>
          <?php foreach ($posts as $post) :?>
            <?php setup_postdata($post);?>
          <li class="news-content">
            <a href="<?php the_permalink();?>">
              <span class="news-date"><?php echo get_the_date('Y.n.j') ;?></span>
              <span class="news-title"><?php the_title();?></span>
              <span class="arrow"><span class="arrow-inner">→</span></span>
            </a>
          </li>
          <?php endforeach;?>
          <?php wp_reset_postdata();?>
        </ul>
      </div>
      <a href="<?php echo esc_url(home_url('/news/')); ?>" class="cta news-cta"
        ><span class="text">View More</span><span class="dot"></span
      ></a>
    </article>
 <?php get_template_part('parts/contact-section'); ?>
<?php get_footer() ;?>
