    <section class="contact">
      <svg
        class="svg-animate reverse bg-svg"
        id="ribbon"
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

          <mask id="reveal4">
            <rect class="maskRect" width="0" height="260" fill="white" />
          </mask>
        </defs>

        <g mask="url(#reveal4)">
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
      <div class="inner">
        <div class="contact-item" data-aos="fade-up">
          <div class="contact-about">
            <div class="title-common title-contact">
              <p class="anim-text">
                <span>C</span><span>o</span><span>n</span><span>t</span
                ><span>a</span><span>c</span><span>t</span>
              </p>
              <h2 class="anim-text">
                <span>お</span><span>問</span><span>い</span><span>合</span
                ><span>わ</span><span>せ</span>
              </h2>
            </div>
            <p class="contact-text">
              まずはお気軽にお問い合わせください。<br />
              回答フォーム、またはアプリから希望日時ご確認ください。
            </p>
          </div>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cta contact-cta"
            ><span class="text">Contact form</span><span class="dot"></span
          ></a>
        </div>
      </div>
    </section>