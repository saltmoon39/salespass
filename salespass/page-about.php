<?php get_header() ;?>
    <section class="under-top">
      <div class="under-inner">
        <h1><?php the_title();?></h1>
        <p>会社について</p>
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
              <img src="<?php echo get_template_directory_uri()?>/images/watano_sama.webp" alt="波田野達" />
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
          <div class="leadership-item leadership-item2">
            <div
              class="leadership-text outsidedirector-text"
              data-aos="fade-up"
            >
              <p>
                2017年にギグセールス株式会社（後のDORIRU株式会社）を創業し、代表取締役を歴任。
                累計300社以上の営業支援を手がけるとともに、総額6億円超の資金調達を実現。
                2022年にはDORIRU株式会社の株式を上場企業へ譲渡（EXIT）。
                2026年より株式会社SalesPassの社外取締役に就任し、営業・事業・経営におけるガバナンスおよびリスクマネジメントなど、「守り」の領域を中心に事業推進に携わる。
              </p>
            </div>
            <div
              class="leadership-image outsidedirector-image"
              data-aos="fade-up"
            >
              <img src="<?php echo get_template_directory_uri()?>/images/kobayashi_sama.webp" alt="小林竜大" />
            </div>
            <div class="leadership-name outsidedirector-name">
              <p class="leadership-title"><span>社外取締役</span></p>
              <p class="leadername"><span>小林竜大</span></p>
            </div>
          </div>
          <div class="leadership-item">
            <div class="leadership-name">
              <p class="leadership-title"><span>営業部長</span></p>
              <p class="leadername leadername3"><span>中辻瑛太郎</span></p>
            </div>
            <div class="leadership-image" data-aos="fade-up">
              <img src="<?php echo get_template_directory_uri()?>/images/nakatsujisama.webp" alt="中辻瑛太郎" />
            </div>
            <div class="leadership-text" data-aos="fade-up">
              <p>
                光通信系企業にて10年にわたり、新規開拓営業に従事。大阪拠点責任者として30名規模の営業組織を統括。現場管理から数値改善、人材育成まで営業部門全体を掌握する。その後独立し、株式会社SalesPassへフリーランスとして参画。成長を求め大阪から単身で上京し、正社員として参画。泥臭い営業力を武器に実績を積み重ね、成果が評価され営業部長へ昇格。現在は、新規開拓から既存顧客の売上最大化まで、「攻め」の営業戦略・実行領域を統括している。
              </p>
            </div>
          </div> 
        </div>
      </div>
    </section>
    <section class="company-image">
      <div class="inner company-image-inner" data-aos="fade-up">
        <img src="<?php echo get_template_directory_uri()?>/images/DSC09331.webp" alt="salespassimage" />
        <span></span>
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
    <section class="company">
      <div class="inner company-inner">
        <div class="title-common title-center">
          <p class="anim-text">
            <span>C</span><span>o</span><span>m</span><span>p</span
            ><span>a</span><span>n</span><span>y</span>
          </p>
          <h2 class="anim-text">
            <span>会</span><span>社</span><span>案</span><span>内</span>
          </h2>
        </div>
        <ul data-aos="fade-up">
          <?php if ( get_field('company_employees') ) : ?>
          <li class="company-content">
            <span class="company-title">会社名</span>
            <span class="company-detail"><?php the_field('company_name'); ?></span>
          </li>
          <li class="company-content">
            <span class="company-title">所在地</span>
            <span class="company-detail"
              ><?php the_field('company_address'); ?></span
            >
          </li>
          <li class="company-content">
            <span class="company-title">代表取締役</span>
            <span class="company-detail"><?php the_field('company_ceo'); ?></span>
          </li>
          <li class="company-content">
            <span class="company-title">電話番号</span>
            <span class="company-detail"><?php the_field('company_tel'); ?></span>
          </li>
          <li class="company-content">
            <span class="company-title">事業内容</span>
            <span class="company-detail"
              ><?php the_field('company_business'); ?></span
            >
          </li>
          <li class="company-content">
            <span class="company-title">従業員数</span>
            <span class="company-detail"
              ><?php the_field('company_employees'); ?></span
            >
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </section>
    <section class="servise">
      <div class="inner servise-inner">
        <div class="title-common title-center">
          <p class="anim-text">
            <span>S</span><span>e</span><span>r</span><span>v</span
            ><span>i</span><span>c</span><span>e</span>
          </p>
          <h2 class="anim-text">
            <span>事</span><span>業</span><span>紹</span><span>介</span>
          </h2>
        </div>
        <div class="servise-item anim-img" data-aos="fade-up">
          <div class="servise-image anim-img-inner">
            <img src="<?php echo get_template_directory_uri()?>/images/salespass_1.webp" alt="salespassservise" />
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
<?php get_template_part('parts/contact-section'); ?>
<?php get_footer() ;?>