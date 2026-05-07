<?php get_header() ;?>
    <section class="under-top">
      <div class="under-inner">
        <h1><?php the_title();?></h1>
        <p>事業内容</p>
      </div>
    </section>
    <section class="servisepage inner">
      <h3 data-aos="fade-up">
        赤字はクビ、黒字は継続<br />最終利益に直結する営業支援を。
      </h3>
      <p data-aos="fade-up">
        外注先の営業代行会社は、「居ても居なくても良い、居てくれたら最高」という関係がベストと考えております。<br />その為「営業代行は、成功して売上上がっても危険」と考えております。<br />SalesPassは、「最終内製化支援を前提として営業代行」「ブラックボックスを防ぐ開けた環境」で、売上向上に向けて支援致します。
      </p>
      <h3 class="servisepage-message" data-aos="fade-up">
        売れる商品、優秀な営業、ニーズのあるリストがあれば<br />売り上げが上がる
      </h3>
      <div class="servisepage-image">
        <div class="servisepage-image-item" data-aos="fade-up">
          <img src="<?php echo get_template_directory_uri()?>/images/servisepage-servise.webp" alt="serviseimage" />
          <h4>サービス</h4>
          <p>売り上げが上がる</p>
        </div>
        <div class="servisepage-image-item" data-aos="fade-up">
          <img src="<?php echo get_template_directory_uri()?>/images/servisepage-hito.webp" alt="hitoimage" />
          <h4>ヒト</h4>
          <p>優秀な営業</p>
        </div>
        <div class="servisepage-image-item" data-aos="fade-up">
          <img src="<?php echo get_template_directory_uri()?>/images/servisepage-list.webp" alt="listimage" />
          <h4>リスト</h4>
          <p>ニーズのあるリスト</p>
        </div>
      </div>
    </section>
    <section class="servisepage-explain inner">
      <div class="servisepage-item" data-aos="fade-up">
        <h4>売り上げ最大化</h4>
        <span> 売上の変数＝「サービス・ヒト・リスト」 </span>
        <p>
          営業支援においては、「ヒト ×
          リスト」の期待値を最大化すると、売上が最大化される
        </p>
      </div>
      <div class="servisepage-item" data-aos="fade-up">
        <h4>ヒトの期待値最大化</h4>
        <span> 上位2割の人材が売上の8割をつくる </span>
        <p>
          * 初期は上位2割の営業人材を投入 <br />*
          勝ちパターン確立後にコスト最適化<br />
          * 採用・育成済みの即戦力を外部提供<br />
          → 自社で採用・教育困難な「営業リソース」を即活用
        </p>
      </div>
      <div class="servisepage-item" data-aos="fade-up">
        <h4>リストの期待値最大化</h4>
        <span> 営業の質に依存せず再現性あるリスト作成 </span>
        <p>
          * 開示情報×AI分析で200社単位で絞り、訴求を具体化<br />
          * AI×データ分析で「今買う企業」を特定 <br />*
          勝ちパターンを作成して、優秀層でなくとも、売上が上がる仕組みを構築<br />
          → CV（アポ率×案件化率×成約率）で分析、最終利益に紐づくリスト作成を実行
        </p>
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
    <?php get_template_part('parts/contact-section'); ?>
<?php get_footer() ;?>
